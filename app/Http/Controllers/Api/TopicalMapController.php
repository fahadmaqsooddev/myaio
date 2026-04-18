<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Folder;
use App\Models\TopicalMap;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\TopicalMapGeneratorService;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\JsonResponse;
use App\Models\TopicalMapStructure;
use App\Models\TopicalMapIdea;
use App\Models\TopicalMapIdeaArticle;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TopicalMapExport;

class TopicalMapController extends Controller
{
    protected $topicalMapGeneratorService;

    public function __construct(TopicalMapGeneratorService $topicalMapGeneratorService)
    {
        $this->topicalMapGeneratorService = $topicalMapGeneratorService;
    }

    public function index()
    {
        $topicalMaps = TopicalMap::with('folder')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        // Pre-calculate all required data for each topical map
        foreach ($topicalMaps as $topicalMap) {
            // Get actual selected ideas count
            $ideasCount = TopicalMapIdea::where('topical_map_id', $topicalMap->id)->count();
            $contentCount = TopicalMapIdeaArticle::where('topical_map_id', $topicalMap->id)->count();
            $topicalMap->ideas_count = $ideasCount;
            $topicalMap->content_count = $contentCount;
            
            // Load structure data and calculate total topics count
            $structureModel = TopicalMapStructure::where('topical_map_id', $topicalMap->id)->first();
            if ($structureModel) {
                $generatedStructure = json_decode($structureModel->structure, true);
                $topicalMap->total_topics_count = $this->calculateTotalTopicsFromStructure($generatedStructure);
            } else {
                // If no structure exists, try to generate it
                try {
                    $generatedStructure = $this->topicalMapGeneratorService->generateTopicalMapStructure($topicalMap);
                    
                    // Save structure to DB for future use
                    TopicalMapStructure::create([
                        'topical_map_id' => $topicalMap->id,
                        'structure' => json_encode($generatedStructure),
                    ]);
                    
                    $topicalMap->total_topics_count = $this->calculateTotalTopicsFromStructure($generatedStructure);
                } catch (\Exception $e) {
                    \Log::error('Failed to generate structure for topical map in index', [
                        'topical_map_id' => $topicalMap->id,
                        'error' => $e->getMessage()
                    ]);
                    $topicalMap->total_topics_count = 0;
                }
            }
        }

        return response()->json([
            'success' => true,
            'data' => $topicalMaps
        ]);
    }

    public function store(Request $request)
    {
       
        $request->validate([
            'folder' => 'required',
            'pillar_page_url' => 'nullable|url',
            'target_keyword' => 'required|string|max:255',
            'language' => 'required|string|max:32',
            'cluster_count' => 'required|integer|min:1',
            'long_tail_count' => 'required|integer|min:1',
            'title_count' => 'required|integer|min:1'
        ]);

        
        // Handle folder - create if it doesn't exist
        $folder = $request->input('folder');
        
       
        $folder = Folder::firstOrCreate([
            'folder_name' => $folder['folder_name'],
            'user_id' => Auth::id()
        ]);
        $request->merge(['folder_id' => $folder->id]);
       

        $topicalMap = TopicalMap::create([
            'folder_id' => $request->folder_id,
            'pillar_page_url' => $request->pillar_page_url,
            'target_keyword' => $request->target_keyword,
            'language' => $request->language,
            'cluster_count' => $request->cluster_count,
            'long_tail_count' => $request->long_tail_count,
            'title_count' => $request->title_count,
            'ai_settings' => $request->ai_settings ?? [],
            'user_id' => Auth::id()
        ]);

        // Automatically generate diagram data and save to DB
        try {
            $generatedStructure = $this->topicalMapGeneratorService->generateTopicalMapStructure($topicalMap);
            
            // Save structure to DB
            TopicalMapStructure::create([
                'topical_map_id' => $topicalMap->id,
                'structure' => json_encode($generatedStructure),
            ]);
            
            
            
        } catch (\Exception $e) {
            \Log::error('Failed to generate structure for new topical map', [
                'topical_map_id' => $topicalMap->id,
                'error' => $e->getMessage()
            ]);
            // Continue with creation even if structure generation fails
        }

        return response()->json([
            'success' => true,
            'message' => 'Topical map created successfully!',
            'data' => $topicalMap->load('folder')
        ], 201);
    }

    /**
     * Calculate average long tail count from generated structure
     */
    private function calculateAverageLongTails(array $structure): int
    {
        $totalLongTails = 0;
        $clusterCount = 0;
        
        if (isset($structure['clusters'])) {
            foreach ($structure['clusters'] as $cluster) {
                if (isset($cluster['long_tails'])) {
                    $totalLongTails += count($cluster['long_tails']);
                    $clusterCount++;
                }
            }
        }
        
        // Add questions if they exist
        if (isset($structure['questions']['long_tails'])) {
            $totalLongTails += count($structure['questions']['long_tails']);
            $clusterCount++;
        }
        
        return $clusterCount > 0 ? round($totalLongTails / $clusterCount) : 0;
    }

    /**
     * Calculate average title count from generated structure
     */
    private function calculateAverageTitles(array $structure): int
    {
        $totalTitles = 0;
        $longTailCount = 0;
        
        if (isset($structure['clusters'])) {
            foreach ($structure['clusters'] as $cluster) {
                if (isset($cluster['long_tails'])) {
                    foreach ($cluster['long_tails'] as $longTail) {
                        if (isset($longTail['titles'])) {
                            $totalTitles += count($longTail['titles']);
                            $longTailCount++;
                        }
                    }
                }
            }
        }
        
        // Add questions if they exist
        if (isset($structure['questions']['long_tails'])) {
            foreach ($structure['questions']['long_tails'] as $question) {
                if (isset($question['titles'])) {
                    $totalTitles += count($question['titles']);
                    $longTailCount++;
                }
            }
        }
        
        return $longTailCount > 0 ? round($totalTitles / $longTailCount) : 0;
    }

    public function show($id)
    {
        $topicalMap = TopicalMap::with('folder')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $topicalMap
        ]);
    }

    public function destroy($id)
    {
        $topicalMap = TopicalMap::where('user_id', Auth::id())->findOrFail($id);
        $topicalMap->delete();

        return response()->json([
            'success' => true,
            'message' => 'Topical map deleted successfully!'
        ]);
    }

    public function getFolders()
    {
        $folders = Folder::where('user_id', Auth::id())
            ->orderBy('folder_name')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $folders
        ]);
    }

    public function createFolder(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        $folder = Folder::create([
            'folder_name' => $request->name,
            'user_id' => Auth::id()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Folder created successfully!',
            'data' => $folder
        ], 201);
    }

    private function generateContentWithAI($keyword, $clusterCount, $longTailCount)
    {
        // This is a placeholder for AI content generation
        // You can integrate with OpenAI API here using the API key from .env
        $openaiApiKey = env('OPENAI_API_KEY');
        
        // Example implementation (you can expand this)
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $openaiApiKey,
                'Content-Type' => 'application/json'
            ])->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-3.5-turbo',
                'messages' => [
                    [
                        'role' => 'user',
                        'content' => "Generate a topical map for the keyword '{$keyword}' with {$clusterCount} clusters and {$longTailCount} long-tail keywords per cluster."
                    ]
                ],
                'max_tokens' => 1000
            ]);

            return $response->json();
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Generate topical map diagram data
     */
    public function generateDiagram(Request $request, $id): JsonResponse
    {
        try {
            $topicalMap = TopicalMap::where('user_id', Auth::id())
                ->findOrFail($id);

            // Try to load structure from DB first
            $structureModel = TopicalMapStructure::where('topical_map_id', $id)->first();
            if ($structureModel) {
                $generatedStructure = json_decode($structureModel->structure, true);
            } else {
                // Use the TopicalMapGeneratorService to generate structure
                $generatedStructure = $this->topicalMapGeneratorService->generateTopicalMapStructure($topicalMap);
                // Save to DB
                TopicalMapStructure::create([
                    'topical_map_id' => $id,
                    'structure' => json_encode($generatedStructure),
                ]);
            }

            // Transform the data for diagram visualization
            $diagramData = $this->transformForDiagram($topicalMap, $generatedStructure);

            return response()->json([
                'success' => true,
                'data' => $diagramData
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed to generate diagram', [
                'topical_map_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to generate diagram: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Transform generated structure for diagram visualization
     */
    private function transformForDiagram(TopicalMap $topicalMap, array $generatedStructure): array
    {
        $clusters = $generatedStructure['clusters'] ?? [];
        $questions = $generatedStructure['questions'] ?? null;

        // Ensure we have at least some data
        if (empty($clusters)) {
            // Create fallback data if no clusters are generated
            $clusters = [
                [
                    'name' => 'Main Category',
                    'long_tails' => [
                        [
                            'keyword' => 'basic ' . strtolower($topicalMap->target_keyword),
                            'titles' => [
                                'Introduction to ' . $topicalMap->target_keyword,
                                'Understanding ' . $topicalMap->target_keyword . ' Basics'
                            ]
                        ]
                    ]
                ]
            ];
        }

        // Add Questions as a separate cluster if it exists
        if ($questions && !empty($questions['long_tails'])) {
            $clusters[] = [
                'name' => 'Questions',
                'long_tails' => $questions['long_tails']
            ];
        }

        // Calculate totals
        $totalClusters = count($clusters);
        $totalIdeas = 0;

        foreach ($clusters as $cluster) {
            foreach ($cluster['long_tails'] ?? [] as $longTail) {
                $totalIdeas += count($longTail['titles'] ?? []);
            }
        }

        return [
            'seed_keyword' => $topicalMap->target_keyword,
            'total_clusters' => $totalClusters,
            'clusters' => $clusters,
            'metadata' => [
                'cluster_count' => $topicalMap->cluster_count,
                'long_tail_count' => $topicalMap->long_tail_count,
                'title_count' => $topicalMap->title_count,
                'total_ideas' => $totalIdeas,
                'questions_included' => $questions !== null && !empty($questions['long_tails'])
            ],
            'visualization_data' => $this->generateTreeData($topicalMap, $clusters)
        ];
    }

    /**
     * Generate hierarchical data for D3.js tree visualization
     */
    private function generateTreeData(TopicalMap $topicalMap, array $clusters): array
    {
        $tree = [
            'name' => $topicalMap->target_keyword,
            'type' => 'root',
            'children' => []
        ];

        foreach ($clusters as $cluster) {
            $clusterNode = [
                'name' => $cluster['name'],
                'type' => $cluster['name'] === 'Questions' ? 'questions' : 'cluster',
                'children' => []
            ];

            foreach ($cluster['long_tails'] ?? [] as $longTail) {
                $longTailNode = [
                    'name' => $longTail['keyword'],
                    'type' => 'longtail',
                    'titles' => $longTail['titles'] ?? [],
                    'children' => []
                ];

                // Add title nodes as children
                foreach ($longTail['titles'] ?? [] as $title) {
                    $longTailNode['children'][] = [
                        'name' => $title,
                        'type' => 'title'
                    ];
                }
                
                $clusterNode['children'][] = $longTailNode;
            }
            
            $tree['children'][] = $clusterNode;
        }

        return $tree;
    }


    /**
     * Fetch selected ideas for a topical map
     */
    public function getSelectedIdeas(Request $request, $topicalMapId)
    {
        
        $userId = Auth::id();
       
        $ideas = TopicalMapIdea::where('user_id', $userId)
            ->where('topical_map_id', $topicalMapId)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $ideas
        ]);
    }

    /**
     * Save a single idea to the database
     */
    public function saveIdea(Request $request)
    {
        $request->validate([
            'topical_map_id' => 'required|exists:topical_maps,id',
            'category' => 'required|string|max:255',
            'keyword' => 'required|string|max:255',
            'title' => 'required|string|max:500'
        ]);

        $userId = Auth::id();

        // Check if idea already exists
        $existingIdea = TopicalMapIdea::where('user_id', $userId)
            ->where('topical_map_id', $request->topical_map_id)
            ->where('category', $request->category)
            ->where('keyword', $request->keyword)
            ->where('title', $request->title)
            ->first();

        if ($existingIdea) {
            return response()->json([
                'success' => true,
                'message' => 'Idea already exists',
                'data' => $existingIdea
            ]);
        }

        $idea = TopicalMapIdea::create([
            'user_id' => $userId,
            'topical_map_id' => $request->topical_map_id,
            'category' => $request->category,
            'keyword' => $request->keyword,
            'title' => $request->title
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Idea saved successfully',
            'data' => $idea
        ], 201);
    }

    /**
     * Remove a single idea from the database
     */
    public function removeIdea(Request $request)
    {
        $request->validate([
            'topical_map_id' => 'required|exists:topical_maps,id',
            'category' => 'required|string',
            'keyword' => 'required|string',
            'title' => 'required|string'
        ]);

        $userId = Auth::id();

        $deleted = TopicalMapIdea::where('user_id', $userId)
            ->where('topical_map_id', $request->topical_map_id)
            ->where('category', $request->category)
            ->where('keyword', $request->keyword)
            ->where('title', $request->title)
            ->delete();

        return response()->json([
            'success' => true,
            'message' => $deleted ? 'Idea removed successfully' : 'Idea not found'
        ]);
    }

    /**
     * Clear all selected ideas for a topical map
     */
    public function clearIdeas(Request $request, $topicalMapId)
    {
        $userId = Auth::id();

        // Verify the topical map belongs to the user
        $topicalMap = TopicalMap::where('user_id', $userId)
            ->findOrFail($topicalMapId);

        $deletedCount = TopicalMapIdea::where('user_id', $userId)
            ->where('topical_map_id', $topicalMapId)
            ->delete();

        return response()->json([
            'success' => true,
            'message' => "Cleared {$deletedCount} ideas successfully"
        ]);
    }

    /**
     * Save multiple selected ideas (legacy function)
     */
    public function saveSelectedIdeas(Request $request)
    {
        $request->validate([
            'topical_map_id' => 'required|exists:topical_maps,id',
            'ideas' => 'required|array',
            'ideas.*.category' => 'required|string|max:255',
            'ideas.*.keyword' => 'required|string|max:255',
            'ideas.*.title' => 'required|string|max:500'
        ]);

        $userId = Auth::id();

        // Clear existing ideas for this topical map
        TopicalMapIdea::where('user_id', $userId)
            ->where('topical_map_id', $request->topical_map_id)
            ->delete();

        // Save new ideas
        $ideas = [];
        foreach ($request->ideas as $ideaData) {
            $ideas[] = TopicalMapIdea::create([
                'user_id' => $userId,
                'topical_map_id' => $request->topical_map_id,
                'category' => $ideaData['category'],
                'keyword' => $ideaData['keyword'],
                'title' => $ideaData['title']
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Selected ideas saved successfully',
            'data' => $ideas
        ], 201);
    }

    /**
     * Export topical map data to Excel
     */
    public function exportTopicalMap(Request $request, $id)
    {
        try {
            $topicalMap = TopicalMap::where('user_id', Auth::id())
                ->findOrFail($id);

            // Get the structure data
            $structureModel = TopicalMapStructure::where('topical_map_id', $id)->first();
            
            if (!$structureModel) {
                return response()->json([
                    'success' => false,
                    'message' => 'No topical map structure found'
                ], 404);
            }

            $generatedStructure = json_decode($structureModel->structure, true);
            
            // Prepare data for export
            $exportData = $this->prepareExportData($topicalMap, $generatedStructure);
            
            $fileName = 'Topical_Authority_Map_' . str_replace(' ', '_', $topicalMap->target_keyword) . '_' . date('Y-m-d') . '.xlsx';
            
            return Excel::download(new TopicalMapExport($exportData, $topicalMap), $fileName);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to export topical map: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Prepare data for Excel export
     */
    private function prepareExportData(TopicalMap $topicalMap, array $generatedStructure): array
    {
        $exportData = [];
        $clusters = $generatedStructure['clusters'] ?? [];
        
        foreach ($clusters as $cluster) {
            $clusterName = $cluster['name'];
            
            foreach ($cluster['long_tails'] ?? [] as $longTail) {
                $keyword = $longTail['keyword'];
                $searchIntent = $clusterName === 'Questions' ? 'Informational' : 'Commercial';
                
                foreach ($longTail['titles'] ?? [] as $title) {
                    $exportData[] = [
                        'cluster' => $clusterName,
                        'long_tail_keyword' => $keyword,
                        'search_intent' => $searchIntent,
                        'title' => $title
                    ];
                }
            }
        }
        
        // Add questions section
        if (isset($generatedStructure['questions']['long_tails'])) {
            foreach ($generatedStructure['questions']['long_tails'] as $question) {
                $keyword = $question['keyword'];
                
                foreach ($question['titles'] ?? [] as $title) {
                    $exportData[] = [
                        'cluster' => 'Questions',
                        'long_tail_keyword' => $keyword,
                        'search_intent' => 'Informational',
                        'title' => $title
                    ];
                }
            }
        }
        
        return $exportData;
    }

    /**
     * Calculate total topics count from structure (all title nodes)
     */
    private function calculateTotalTopicsFromStructure(array $structure): int
    {
        $topicCount = 0;
        
        // Count titles from all clusters
        if (isset($structure['clusters'])) {
            foreach ($structure['clusters'] as $cluster) {
                if (isset($cluster['long_tails'])) {
                    foreach ($cluster['long_tails'] as $longTail) {
                        $topicCount += count($longTail['titles'] ?? []);
                    }
                }
            }
        }
        
        // Add questions if they exist
        if (isset($structure['questions']['long_tails'])) {
            foreach ($structure['questions']['long_tails'] as $question) {
                $topicCount += count($question['titles'] ?? []);
            }
        }
        
        return $topicCount;
    }

    /**
     * Save content creation for an idea
     */
    public function saveIdeaContent(Request $request)
    {
        \Log::info('SaveIdeaContent called with data:', $request->all());

        $request->validate([
            'topical_map_id' => 'required|exists:topical_maps,id',
            'category' => 'required|string|max:255',
            'keyword' => 'required|string|max:255',
            'title' => 'required|string|max:500',
            'article_id' => 'required|exists:content_genius_articles,id',
            'keyword_data' => 'nullable|string' // JSON string of keyword data
        ]);

        $userId = Auth::id();
        \Log::info('User ID:', ['user_id' => $userId]);

        // Check if content already exists for this idea
        $existingContent = TopicalMapIdeaArticle::where('user_id', $userId)
            ->where('topical_map_id', $request->topical_map_id)
            ->where('category', $request->category)
            ->where('keyword', $request->keyword)
            ->where('title', $request->title)
            ->first();

        if ($existingContent) {
            \Log::info('Content already exists for this idea');
            return response()->json([
                'success' => true,
                'message' => 'Content already exists for this idea',
                'data' => $existingContent
            ]);
        }

        try {
            $ideaContent = TopicalMapIdeaArticle::create([
                'user_id' => $userId,
                'topical_map_id' => $request->topical_map_id,
                'category' => $request->category,
                'keyword' => $request->keyword,
                'title' => $request->title,
                'article_id' => $request->article_id,
                'keyword_data' => $request->keyword_data
            ]);

            \Log::info('Content saved successfully:', ['id' => $ideaContent->id]);

            return response()->json([
                'success' => true,
                'message' => 'Content saved successfully',
                'data' => $ideaContent
            ], 201);
        } catch (\Exception $e) {
            \Log::error('Error saving content:', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Error saving content: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get content creation status for ideas in a topical map
     */
    public function getIdeaContentStatus(Request $request, $id)
    {
        $userId = Auth::id();
        \Log::info('GetIdeaContentStatus called:', ['user_id' => $userId, 'topical_map_id' => $id]);

        $contentStatus = TopicalMapIdeaArticle::where('user_id', $userId)
            ->where('topical_map_id', $id)
            ->with('article')
            ->get()
            ->map(function ($item) {
                // Parse keyword_data if it exists
                if ($item->keyword_data) {
                    try {
                        $item->keywordData = json_decode($item->keyword_data, true);
                    } catch (\Exception $e) {
                        $item->keywordData = null;
                    }
                }
                return $item;
            })
            ->keyBy(function ($item) {
                return $item->category . '|' . $item->keyword . '|' . $item->title;
            });

        \Log::info('Content status found:', ['count' => $contentStatus->count(), 'data' => $contentStatus->toArray()]);

        return response()->json([
            'success' => true,
            'data' => $contentStatus
        ]);
    }

    /**
     * Update folder settings for a topical map
     */
    public function updateFolderSettings(Request $request, $id)
    {
        try {
            $topicalMap = TopicalMap::where('user_id', Auth::id())->findOrFail($id);

            $request->validate([
                'folder_id' => 'nullable|exists:folders,id',
                'ai_settings' => 'nullable|array'
            ]);

            // Update folder if provided
            if ($request->has('folder_id')) {
                $topicalMap->folder_id = $request->folder_id;
            }

            // Update AI settings if provided
            if ($request->has('ai_settings')) {
                $topicalMap->ai_settings = json_encode($request->ai_settings);
            }

            $topicalMap->save();

            // Load the updated folder relationship
            $topicalMap->load('folder');

            return response()->json([
                'success' => true,
                'message' => 'Folder settings updated successfully',
                'data' => $topicalMap
            ]);
        } catch (\Exception $e) {
            \Log::error('Error updating folder settings:', [
                'topical_map_id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error updating folder settings: ' . $e->getMessage()
            ], 500);
        }
    }
}

