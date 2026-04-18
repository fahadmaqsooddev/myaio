<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\KeywordData;
use App\Models\KeywordList;
use App\Models\KeywordResearchHistory;
use App\Models\KeywordSearchHistory;
use App\Models\UserApiQuota;

use App\Services\KeywordResearchService;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use App\Models\KeywordResearchCache;

class KeywordsController extends Controller
{
    protected $keywordService;

    public function __construct(KeywordResearchService $keywordService)
    {
        $this->keywordService = $keywordService;
    }

    /**
     * Search keywords (single or multiple) - Creates history entry
     */
    public function searchKeywords(Request $request)
    {
        Log::info('Keywords Controller - Search Request Received', [
            'request_data' => $request->all(),
            'user_id' => Auth::id(),
            'timestamp' => now()
        ]);

        // Allow single 'keyword' alias
        if ($request->has('keyword') && !$request->has('keywords')) {
            $request->merge(['keywords' => $request->input('keyword')]);
            Log::info('Keywords Controller - Converted single keyword to keywords array');
        }

        
       
        $validator = Validator::make($request->all(), [
            'keywords' => 'required',
            'country'  => 'string|max:10|in:US,GB,CA,AU,DE,FR,ES,IT,NL,BR',
        ]);

        // Additional validation for keywords field
        $keywords = $request->input('keywords');
        if (is_string($keywords)) {
            if (strlen($keywords) > 1000) {
                return response()->json([
                    'error'    => 'Validation failed',
                    'messages' => ['keywords' => ['The keywords field must not exceed 1000 characters.']],
                ], 422);
            }
        } elseif (is_array($keywords)) {
            if (count($keywords) > 50) {
                return response()->json([
                    'error'    => 'Validation failed',
                    'messages' => ['keywords' => ['Cannot search more than 50 keywords at once.']],
                ], 422);
            }
            foreach ($keywords as $kw) {
                if (!is_string($kw) || strlen($kw) > 100) {
                    return response()->json([
                        'error'    => 'Validation failed',
                        'messages' => ['keywords' => ['Each keyword must be a string and not exceed 100 characters.']],
                    ], 422);
                }
            }
        } else {
            return response()->json([
                'error'    => 'Validation failed',
                'messages' => ['keywords' => ['The keywords field must be a string or array of strings.']],
            ], 422);
        }

        if ($validator->fails()) {
            return response()->json([
                'error'    => 'Validation failed',
                'messages' => $validator->errors(),
            ], 422);
        }

        $keywordsInput = $request->input('keywords');
        $country       = $request->input('country', 'US');
        $userId        = Auth::id();

        // Parse keywords - handle both string and array formats
        if (is_string($keywordsInput)) {
            $parsedKeywords = array_filter(array_map('trim', explode(',', $keywordsInput)));
        } else {
            $parsedKeywords = array_filter(array_map('trim', $keywordsInput));
        }

        if (empty($parsedKeywords)) {
            return response()->json(['error' => 'No valid keywords provided'], 422);
        }

        $searchType = count($parsedKeywords) === 1 ? 'single' : 'multiple';

        Log::info("Keywords Controller - Starting keyword search", [
            'user_id'        => $userId,
            'keywords_input' => $keywordsInput,
            'parsed_keywords' => $parsedKeywords,
            'keywords_count' => count($parsedKeywords),
            'search_type'    => $searchType,
            'country'        => $country,
        ]);
        
        try {
            // Check cache for each keyword first
            $cachedResults = [];
            $uncachedKeywords = [];
            $cacheTtlSeconds = 60 * 60 * 24 * 3;

            foreach ($parsedKeywords as $keyword) {
                $cacheKey = 'kw_research:' . $country . ':' . md5(strtolower(trim($keyword)));
                
                if (Cache::has($cacheKey)) {
                    $cachedData = Cache::get($cacheKey);
                    $cachedResults[] = $cachedData;
                    Log::info('Keyword research cache hit', [
                        'keyword' => $keyword, 
                        'cache_key' => $cacheKey
                    ]);
                } else {
                    $uncachedKeywords[] = $keyword;
                    Log::info('Keyword research cache miss', [
                        'keyword' => $keyword, 
                        'cache_key' => $cacheKey
                    ]);
                }
            }

            // Research only uncached keywords
            $freshResults = [];
            if (!empty($uncachedKeywords)) {
                Log::info('Keywords Controller - Calling service for uncached keywords', [
                    'uncached_count' => count($uncachedKeywords)
                ]);
                $freshResults = $this->keywordService->researchKeywords($uncachedKeywords, $country, $userId);
                
                // Cache the fresh results
                foreach ($freshResults as $result) {
                    if (isset($result['keyword'])) {
                        $cacheKey = 'kw_research:' . $country . ':' . md5(strtolower(trim($result['keyword'])));
                        Cache::put($cacheKey, $result, $cacheTtlSeconds);
                        Log::info('Keyword research cached', [
                            'keyword' => $result['keyword'],
                            'cache_key' => $cacheKey,
                            'ttl_sec' => $cacheTtlSeconds
                        ]);
                    }
                }
            }

            // Combine cached and fresh results
            $results = array_merge($cachedResults, $freshResults);
            
            Log::info('Keywords Controller - Combined results', [
                'cached_count' => count($cachedResults),
                'fresh_count' => count($freshResults),
                'total_count' => count($results)
            ]);

            // Add to history - convert array back to string format for storage
            $queryString = is_array($keywordsInput) ? implode(', ', $keywordsInput) : $keywordsInput;
            $this->keywordService->addToHistory($queryString, $country, $userId, $searchType);

            $response = [
                'success'        => true,
                'search_type'    => $searchType,
                'keywords_count' => count($parsedKeywords),
                'data'           => $results,
                'message'        => 'Keywords researched successfully',
                'cache_stats'    => [
                    'cached' => count($cachedResults),
                    'fresh' => count($freshResults)
                ]
            ];

            Log::info('Keywords Controller - Sending successful response', [
                'response_summary' => [
                    'success' => $response['success'],
                    'search_type' => $response['search_type'],
                    'keywords_count' => $response['keywords_count'],
                    'data_count' => count($response['data'])
                ]
            ]);

            return response()->json($response);
        } catch (\Exception $e) {
            Log::error("Keywords Controller - Keyword search failed", [
                'user_id'  => $userId,
                'keywords' => $keywordsInput,
                'error'    => $e->getMessage(),
                'trace'    => $e->getTraceAsString()
            ]);

            return response()->json([
                'error'   => 'Keyword research failed',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Create a new keyword list
     */
    public function createKeywordList(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'country'  => 'string|max:10|in:US,GB,CA,AU,DE,FR,ES,IT,NL,BR',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error'    => 'Validation failed',
                'messages' => $validator->errors(),
            ], 422);
        }

        $userId        = Auth::id();
        $name          = $request->input('name');
        $keywords = $request->input('keywords');
        $country       = $request->input('country', 'US');

       

        try {
            $keywordList = KeywordList::create([
                'user_id'       => $userId,
                'name'          => $name,
                'country'       => $country,
                'keywords_text' => implode(', ', $keywords),
                'keywords_count'=> count($keywords),
            ]);

            

            Log::info("Keyword list created", [
                'user_id'        => $userId,
                'list_id'        => $keywordList->id,
                'keywords_count' => count($keywords),
            ]);

            return response()->json([
                'success' => true,
               
                'message' => 'Keyword list created successfully',
            ]);
        } catch (\Exception $e) {
            Log::error("Keyword list creation failed", [
                'user_id' => $userId,
                'error'   => $e->getMessage(),
            ]);

            return response()->json([
                'error'   => 'Failed to create keyword list',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function keywordsList(Request $request)
    {
        $userId = Auth::id();

        $lists = KeywordList::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($list) {
                return [
                    'id'        => $list->id,
                    'name'      => $list->name,
                    'keywords'  => $list->keywords_count,
                    'country'   => $list->country,
                    'created_at'=> $list->created_at->format('M d, Y'),
                ];
            });

        return response()->json([
            'message' => 'Keyword lists',
            'data'    => $lists,
        ]);
    }

    /**
     * Get keywords for a specific list
     */
    public function getListKeywords(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'list_id' => 'required|integer|exists:keyword_lists,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error'    => 'Validation failed',
                'messages' => $validator->errors(),
            ], 422);
        }

        $userId = Auth::id();
        $listId = $request->input('list_id');

        $keywordList = KeywordList::where('id', $listId)
            ->where('user_id', $userId)
            ->first();
       
       

        if (!$keywordList) {
            return response()->json(['error' => 'Keyword list not found'], 404);
        }

        $keywords = $keywordList->keywordItems()->get()->map(function ($keywordData) {
            return [
                'id'               => $keywordData->id,
                'keyword'          => $keywordData->keyword,
                'searchIntent'     => $keywordData->search_intent_badges,
                'searchVolume'     => $keywordData->formatted_search_volume,
                'competition'      => $keywordData->competition_score,
                'cpc'              => $keywordData->cpc,
                'ppcd'             => $keywordData->competition_score,
                'updated'          => $keywordData->last_updated ? $keywordData->last_updated->diffForHumans() : 'Never',
                'url'              => '#',
            ];
        });

        return response()->json([
            'message' => 'Keywords for list',
            'data'    => $keywords,
            'keywords' => explode(', ', $keywordList->keywords_text),
            'list'    => [
                'id'             => $keywordList->id,
                'name'           => $keywordList->name,
                'country'        => $keywordList->country,
                'keywords_count' => $keywordList->keywords_count,
            ],
        ]);
    }

    /**
     * Recent keyword data list
     */
    public function keywords(Request $request)
    {
        $userId = Auth::id();

        $keywords = KeywordData::where('user_id', $userId)
            ->orderBy('last_updated', 'desc')
            ->limit(50)
            ->get()
            ->map(function ($data) {
                return [
                    'id'           => $data->id,
                    'keyword'      => $data->keyword,
                    'searchIntent' => $data->search_intent_badges,
                    'searchVolume' => $data->formatted_search_volume,
                    'competition'  => $data->competition_score,
                    'cpc'          => $data->cpc,
                    'ppcd'         => $data->competition_score,
                    'updated'      => $data->last_updated ? $data->last_updated->diffForHumans() : 'Never',
                    'url'          => '#',
                ];
            });

        return response()->json([
            'message' => 'List of tracked keywords',
            'data'    => $keywords,
        ], 200);
    }



    /**
     * View a specific "keyword magic tool" history search
     */
    public function keywordHistoryView(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'query' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error'    => 'Validation failed',
                'messages' => $validator->errors(),
            ], 422);
        }

        $userId = Auth::id();
        $query  = $request->input('query');

        $keywords = array_filter(array_map('trim', explode(',', $query)));

        $results = [];
        foreach ($keywords as $kw) {
            $keywordData = KeywordData::where('user_id', $userId)
                ->where('keyword', 'LIKE', "%{$kw}%")
                ->first();

            if ($keywordData) {
                $results[] = [
                    'keyword'            => $keywordData->keyword,
                    'intent'             => implode(', ', $keywordData->search_intent ?? ['Unknown']),
                    'searchVolume'       => $keywordData->search_volume,
                    'competitorPressure' => $keywordData->competition_level,
                    'cpc'                => $keywordData->cpc,
                    'ppcd'               => $keywordData->competition_score,
                ];
            }
        }

        return response()->json([
            'message' => 'List of keyword results',
            'data'    => $results,
        ], 200);
    }

    /**
     * Keyword Rank Tracker (lists overview)
     */
    public function keywordTracker(Request $request)
    {
        $userId = Auth::id();

        $keywordLists = KeywordList::where('user_id', $userId)
            ->with(['keywordItems.keywordData'])
            ->get()
            ->map(function ($list) {
                $keywords = $list->keywordItems;
                $avgCompetition = $keywords->avg(function ($item) {
                    return $item->keywordData->competition_score ?? 0;
                });

                return [
                    'id'                => $list->id,
                    'name'              => $list->name,
                    'domain'            => 'N/A',
                    'country'           => strtolower($list->country),
                    'countryFlag'       => "https://flagcdn.com/w320/" . strtolower($list->country) . ".png",
                    'description'       => "Keyword list with {$list->keywords_count} keywords",
                    'trackedKeywords'   => $list->keywords_count,
                    'avgPosition'       => round($avgCompetition / 10),
                    'avgPositionDelta'  => 0,
                    'traffic'           => 0,
                    'trafficDelta'      => 0,
                    'upKeywords'        => 0,
                    'downKeywords'      => 0,
                    'updated'           => $list->updated_at->diffForHumans(),
                    'favicon'           => 'https://www.google.com/s2/favicons?domain_url=example.com&sz=50',
                ];
            });

        return response()->json([
            'message' => 'List of keyword tracked sites',
            'data'    => $keywordLists,
        ], 200);
    }

    /**
     * Keywords Gap — comparisons stub
     */
    public function comparisonWithCompetitorStats(Request $request)
    {
        $userId = Auth::id();

        $comparisons = KeywordList::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($list) {
                return [
                    'id'         => $list->id,
                    'primary'    => 'Your Keywords: ' . $list->name,
                    'competitor' => 'Competitor analysis needed',
                    'date'       => $list->created_at->format('M jS y'),
                    'time'       => $list->created_at->format('g:i A'),
                ];
            });

        return response()->json([
            'message' => 'Comparison rows list',
            'data'    => $comparisons,
        ]);
    }

    /**
     * Keyword gap analysis (simple simulated buckets)
     */
    public function keywordGapAnalysis(Request $request)
    {
        $userId = Auth::id();

        $userKeywords = KeywordData::where('user_id', $userId)->get();

        $gapKeywords = $userKeywords->where('competition_score', '>', 70)->take(10)->map(function ($keyword) {
            return [
                'keyword'            => $keyword->keyword,
                'msv'                => $keyword->search_volume,
                'primaryPosition'    => null,
                'competitorPosition' => rand(1, 20),
            ];
        })->values();

        $commonKeywords = $userKeywords->where('competition_score', '>=', 40)->where('competition_score', '<=', 70)->take(10)->map(function ($keyword) {
            return [
                'keyword'            => $keyword->keyword,
                'msv'                => $keyword->search_volume,
                'primaryPosition'    => rand(1, 20),
                'competitorPosition' => rand(1, 20),
            ];
        })->values();

        $opportunities = $userKeywords->where('competition_score', '<', 40)->where('search_volume', '>', 100)->take(10)->map(function ($keyword) {
            return [
                'keyword'            => $keyword->keyword,
                'msv'                => $keyword->search_volume,
                'primaryPosition'    => rand(1, 10),
                'competitorPosition' => rand(5, 20),
            ];
        })->values();

        $uniqueKeywords = $userKeywords->where('search_volume', '<', 500)->take(10)->map(function ($keyword) {
            return [
                'keyword'            => $keyword->keyword,
                'msv'                => $keyword->search_volume,
                'primaryPosition'    => rand(1, 5),
                'competitorPosition' => null,
            ];
        })->values();

        $allKeywordData = [
            'gap'          => $gapKeywords,
            'common'       => $commonKeywords,
            'opportunities'=> $opportunities,
            'unique'       => $uniqueKeywords,
            'all'          => [],
        ];

        return response()->json([
            'message' => 'Keyword gap analysis data',
            'data'    => $allKeywordData,
        ], 200);
    }


    /**
     * Get keyword research history
     */
    public function getHistory(Request $request)
    {
        $userId = Auth::id();

        $history = KeywordResearchHistory::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get()
            ->map(function ($item) {
                return [
                    'id'            => $item->id,
                    'query'         => $item->query,
                    'country'       => $item->country,
                    'keyword_count' => $item->keyword_count,
                    'search_type'   => $item->search_type,
                    'date'          => $item->created_at->format('M d, Y'),
                ];
            });

        return response()->json([
            'message' => 'Keyword research history',
            'data'    => $history,
        ]);
    }

    /**
     * Delete a keyword list
     */
    public function deleteKeywordList(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'list_id' => 'required|integer|exists:keyword_lists,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error'    => 'Validation failed',
                'messages' => $validator->errors(),
            ], 422);
        }

        $userId = Auth::id();
        $listId = $request->input('list_id');

        try {
            $keywordList = KeywordList::where('id', $listId)
                ->where('user_id', $userId)
                ->first();

            if (!$keywordList) {
                return response()->json(['error' => 'Keyword list not found'], 404);
            }

            $keywordList->delete();

            Log::info("Keyword list deleted", [
                'user_id' => $userId,
                'list_id' => $listId,
                'list_name' => $keywordList->name,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Keyword list deleted successfully',
            ]);
        } catch (\Exception $e) {
            Log::error("Keyword list deletion failed", [
                'user_id' => $userId,
                'list_id' => $listId,
                'error'   => $e->getMessage(),
            ]);

            return response()->json([
                'error'   => 'Failed to delete keyword list',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete a search history entry
     */
    public function deleteSearchHistory(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'history_id' => 'required|integer|exists:keyword_research_history,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error'    => 'Validation failed',
                'messages' => $validator->errors(),
            ], 422);
        }

        $userId    = Auth::id();
        $historyId = $request->input('history_id');

        try {
            $historyEntry = KeywordResearchHistory::where('id', $historyId)
                ->where('user_id', $userId)
                ->first();

            if (!$historyEntry) {
                return response()->json(['error' => 'Search history entry not found'], 404);
            }

            $historyEntry->delete();

            Log::info("Search history deleted", [
                'user_id'    => $userId,
                'history_id' => $historyId,
                'query'      => $historyEntry->query,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Search history deleted successfully',
            ]);
        } catch (\Exception $e) {
            Log::error("Search history deletion failed", [
                'user_id'    => $userId,
                'history_id' => $historyId,
                'error'      => $e->getMessage(),
            ]);

            return response()->json([
                'error'   => 'Failed to delete search history',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Fetch keyword data for viewing (without creating history)
     */
    public function fetchKeywordData(Request $request)
    {  
        // Allow alias
        if ($request->has('keyword') && !$request->has('keywords')) {
            $request->merge(['keywords' => $request->input('keyword')]);
        }
        $validator = Validator::make($request->all(), [
            'keywords' => 'required',
            'country'  => 'string|max:10|in:US,GB,CA,AU,DE,FR,ES,IT,NL,BR',
        ]);

        // Additional validation for keywords field
        $keywords = $request->input('keywords');
        if (is_string($keywords)) {
            if (strlen($keywords) > 1000) {
                return response()->json([
                    'error'    => 'Validation failed',
                    'messages' => ['keywords' => ['The keywords field must not exceed 1000 characters.']],
                ], 422);
            }
        } elseif (is_array($keywords)) {
            if (count($keywords) > 50) {
                return response()->json([
                    'error'    => 'Validation failed',
                    'messages' => ['keywords' => ['Cannot fetch more than 50 keywords at once.']],
                ], 422);
            }
            foreach ($keywords as $kw) {
                if (!is_string($kw) || strlen($kw) > 100) {
                    return response()->json([
                        'error'    => 'Validation failed',
                        'messages' => ['keywords' => ['Each keyword must be a string and not exceed 100 characters.']],
                    ], 422);
                }
            }
        } else {
            return response()->json([
                'error'    => 'Validation failed',
                'messages' => ['keywords' => ['The keywords field must be a string or array of strings.']],
            ], 422);
        }

        if ($validator->fails()) {
            return response()->json([
                'error'    => 'Validation failed',
                'messages' => $validator->errors(),
            ], 422);
        }

        $keywordsInput = $request->input('keywords');
        $country       = $request->input('country', 'US');
        $userId        = Auth::id();

        // Parse keywords - handle both string and array formats
        if (is_string($keywordsInput)) {
            $keywordArray = array_filter(array_map('trim', explode(',', $keywordsInput)));
        } else {
            $keywordArray = array_filter(array_map('trim', $keywordsInput));
        }

        if (empty($keywordArray)) {
            return response()->json(['error' => 'No valid keywords provided'], 422);
        }

        try {
            // DB-backed cache with 7-day freshness
            $results = [];
            $missKeywords = [];
            $cacheHits = 0;
            $freshCount = 0;

            foreach ($keywordArray as $keyword) {
                $entry = KeywordResearchCache::where('user_id', $userId)
                    ->where('keyword', $keyword)
                    ->where('country', $country)
                    ->first();

                if ($entry && $entry->expires_at && $entry->expires_at->isFuture()) {
                    $results[] = $entry->payload;
                    $cacheHits++;
                    Log::info('Keyword fetch DB cache hit', [
                        'keyword' => $keyword,
                        'country' => $country,
                        'expires_at' => optional($entry->expires_at)->toDateTimeString(),
                    ]);
                } else {
                    $missKeywords[] = $keyword;
                    Log::info('Keyword fetch DB cache miss or expired', [
                        'keyword' => $keyword,
                        'country' => $country,
                        'had_entry' => (bool) $entry,
                        'expired' => $entry ? $entry->expires_at->isPast() : null,
                    ]);
                }
            }

            if (!empty($missKeywords)) {
                $fetched = $this->keywordService->researchKeywords($missKeywords, $country, $userId);

                // Index fetched by keyword for quick lookup
                $byKeyword = [];
                foreach ($fetched as $row) {
                    if (isset($row['keyword'])) {
                        $byKeyword[$row['keyword']] = $row;
                    }
                }

                foreach ($missKeywords as $keyword) {
                    $payload = $byKeyword[$keyword] ?? null;
                    if ($payload) {
                        KeywordResearchCache::updateOrCreate(
                            [
                                'user_id' => $userId,
                                'keyword' => $keyword,
                                'country' => $country,
                            ],
                            [
                                'payload' => $payload,
                                'api_source' => $payload['api_source'] ?? null,
                                'fetched_at' => now(),
                                'expires_at' => now()->addDays(7),
                            ]
                        );
                        $results[] = $payload;
                        $freshCount++;
                    }
                }
            }

            return response()->json([
                'success'        => true,
                'keywords_count' => count($keywordArray),
                'data'           => $results,
                'cache_stats'    => [
                    'cached' => $cacheHits,
                    'fresh' => $freshCount,
                ]
            ]);
        } catch (\Exception $e) {
            Log::error("Keyword data fetch failed", [
                'user_id'  => $userId,
                'keywords' => $keywordArray,
                'country'  => $country,
                'error'    => $e->getMessage(),
            ]);

            return response()->json([
                'error'   => 'Failed to fetch keyword data',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function addHistory(Request $request)
    {
        $userId = Auth::id();
        $keywords = implode(', ', $request->input('keywords'));
        $country = $request->input('country', 'US');
        $searchType = $request->input('search_type', 'multiple');
        $this->keywordService->addToHistory($keywords, $country, $userId, $searchType);
        return response()->json([
            'success' => true,
            'message' => 'Keywords added in history successfully',
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'keyword'      => 'required|string|max:255',
            'country_code' => 'required|string|max:5',
            'location'     => 'nullable|string|max:255',
        ]);

        $user = Auth::user();
        $userId = Auth::id();

        $history = KeywordSearchHistory::create([
            'user_id'      => $userId,
            'keyword'      => $validated['keyword'],
            'country_code' => $validated['country_code'],
            'location'     => $validated['location'] ?? null,
            'search_date'  => now()->toDateString(), 
        ]);

        return response()->json([
            'message' => 'Keyword search saved successfully',
            'data'    => $history,
        ], 201);
    }

    public function destroy($id)
    {
        $history = KeywordSearchHistory::where('id', $id)->first();
        if (!$history) {
            return response()->json([
                'message' => 'History record not found or unauthorized'
            ], 404);
        }

        $history->delete();

        return response()->json([
            'message' => 'Keyword history deleted successfully'
        ], 200);
    }

    public function keywordsHistory(Request $request)
    {
        $userId = Auth::id();
        $query = KeywordSearchHistory::where('user_id', $userId);
        $history = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'message' => 'Keywords history fetched successfully',
            'data'    => $history->map(function ($item) {
                return [
                    'id'       => $item->id,
                    'keyword'  => $item->keyword,
                    'country'  => $item->country_code,
                    'location' => $item->location,
                    'date'     => $item->created_at->format('F d, Y'),
                ];
            }),
        ]);
    }
}
