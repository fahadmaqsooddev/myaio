<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use App\Models\PageAudit;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use PhpOffice\PhpSpreadsheet\IOFactory;
use App\Services\MetaTagsService;
use App\Services\LinkAnalysisService;
use App\Services\TopicalTermsService;
use App\Services\DataForSeoClient;
use App\Support\InstantPageMapper;
use App\Support\CrawlAggregator;
use App\Models\CompetitorPerformance;
use App\Models\TopicalQuestion;
use App\Models\TopicalTerm;
use App\Models\PageSpeedMetric;
use App\Models\CompetitorScore;
use App\Models\RecommendedInlink;
use App\Models\RecommendedOutlink;
use App\Services\LinkPreviewService;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use App\Services\KeywordContentScoreService;
use DOMDocument;
use DOMXPath;
use Carbon\Carbon;
use App\Models\CompetitorPageStructure;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory as WordIOFactory;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Response;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\Style\Font;


use App\Models\PageMetaTag;
use App\Models\PageImage;
use App\Models\PageExternalLink;
use App\Models\PageInternalLink;
use App\Models\PageJavascript;
use App\Models\PageSocialLink;
use App\Models\PageIframe;
use App\Models\PageVideo;
use App\Models\PageSchema;
use App\Models\PageHeader;
use Barryvdh\DomPDF\Facade\Pdf;

class ContentController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */

    protected $seoService;
    private $preview;
    private $dfs;

    public function __construct(MetaTagsService $metatagsService,LinkPreviewService $preview,DataForSeoClient $dfs)
    {
        $this->metatagsService = $metatagsService;
        $this->preview=$preview;
        $this->dfs=$dfs;
    }
    
    // Content Genius === > Get Articles List
    public function articlesList(Request $request)
    {
        $data = [
            [
                'id'          => 1,
                'title'       => 'Trusted Providers of the Best Garage Door Services Available',
                'source'      => 'Created from Scratch',
                'keywords'    => '1',
                'wordCount'   => '3,493',
                'createdDate' => '21 Apr 25',
                'createdAgo'  => '57 days ago',
            ],
            [
                'id'          => 2,
                'title'       => 'Essential Guide: Garage Door Repair in MA for Safe Choices',
                'source'      => 'Created from Scratch',
                'keywords'    => '3',
                'wordCount'   => '2,434',
                'createdDate' => '14 Apr 25',
                'createdAgo'  => '67 days ago',
            ],
            [
                'id'          => 3,
                'title'       => 'Understanding AI and Its Future Impact on Society',
                'source'      => 'Created from Scratch',
                'keywords'    => '1',
                'wordCount'   => '2,489',
                'createdDate' => '14 Apr 25',
                'createdAgo'  => '74 days ago',
            ],
        ];

        return response()->json([
            'message' => 'List of articles',
            'data'    => $data,
        ]);
    }

    // On Page Audit
    public function onPageAudit(Request $request)
    {
        try {
            // Log authentication details for debugging
            $user = Auth::user();
            $userId = Auth::id();
           
            // Fetch audits from database, if user is authenticated fetch only their audits
            $query = PageAudit::orderBy('created_at', 'desc');
            
            // Now that we've applied auth:api middleware, we should always have an authenticated user
            // Get only this user's audits
            $query->where('user_id', $userId);
            
            $pageAudits = $query->get();
            
            // Format the data for the API response
            $data = $pageAudits->map(function($audit) {
                return [
                    'id'           => $audit->id,
                    'keyword'      => $audit->keyword,
                    'domain'       => $audit->domain,
                    'url'          => $audit->url,
                    'location'     => $audit->location,
                    'flag'         => $audit->flag_url,
                    'contentScore' => $audit->content_score,
                    'techScore'    => $audit->tech_score,
                    'country'      => $audit->country_code,
                    'status'       => $audit->status ?: 'completed',
                    'createdAt'    => $audit->created_at->toDateTimeString(),
                    'metrics'      => json_decode($audit->metrics, true),
                    'mobileScores' => json_decode($audit->mobile_scores, true),
                    'desktopScores'=> json_decode($audit->desktop_scores, true),
                ];
            });
            
            // Log the first few audit IDs for debugging
            Log::info('Audit IDs being returned to frontend', [
                'user_id' => $userId,
                'audit_count' => $data->count(),
                'first_3_audit_ids' => $data->take(3)->pluck('id')->toArray()
            ]);
            
            return response()->json([
                'message' => 'Onpage audit list',
                'data'    => $data,
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching page audits: ' . $e->getMessage());
            
            return response()->json([
                'message' => 'Failed to fetch page audits',
                'error'   => 'An error occurred while retrieving the audit list',
            ], 500);
        }
    }
    
    // Run Page Audit with SEO Review Tools API
    public function runPageAudit(Request $request): JsonResponse
    {
        try {
          
            // Log authentication details for debugging
            $user = Auth::user();
            $userId = Auth::id();
            
            Log::info('RunPageAudit Authentication Check', [
                'user_exists' => !is_null($user),
                'user_id' => $userId,
                'auth_check' => Auth::check(),
                'token_exists' => $request->hasHeader('Authorization')
            ]);
            
            // Log the incoming request data for debugging
            Log::info('RunPageAudit Request Data', [
                'all_data' => $request->all(),
                'originalAuditId' => $request->originalAuditId,
                'originalAuditId_type' => gettype($request->originalAuditId),
                'user_id' => Auth::id()
            ]);
            
            // Debug: Check what audit IDs exist for this user
            if ($request->has('originalAuditId')) {
                $userAuditIds = PageAudit::where('user_id', Auth::id())->pluck('id')->toArray();
                $requestedId = $request->originalAuditId;
                
                // Try to convert string to integer if needed
                if (is_string($requestedId) && is_numeric($requestedId)) {
                    $requestedId = (int) $requestedId;
                }
                
                Log::info('Available audit IDs for user', [
                    'user_id' => Auth::id(),
                    'requested_id' => $request->originalAuditId,
                    'requested_id_converted' => $requestedId,
                    'requested_id_type' => gettype($requestedId),
                    'available_ids' => $userAuditIds,
                    'requested_id_in_array' => in_array($requestedId, $userAuditIds)
                ]);
                
                // If the converted ID exists, update the request
                if (in_array($requestedId, $userAuditIds)) {
                    $request->merge(['originalAuditId' => $requestedId]);
                }
            }
            
            // Enhanced validation with custom error messages
            $validator = Validator::make($request->all(), [
                'url' => 'required|url|max:2048',
                'keyword' => 'nullable|string|max:255',
                'keywords' => 'nullable|string|max:1000', // Allow multiple keywords
                'country' => 'nullable|string|size:2',
                'location' => 'nullable|string|max:100',
                'flag' => 'nullable|string|max:500',
                'originalAuditId' => 'nullable|exists:page_audits,id',
            ], [
                'url.required' => 'The URL field is required.',
                'url.url' => 'Please provide a valid URL.',
                'url.max' => 'The URL may not be greater than 2048 characters.',
                'keyword.max' => 'The keyword may not be greater than 255 characters.',
                'keywords.max' => 'The keywords may not be greater than 1000 characters.',
                'country.size' => 'The country code must be exactly 2 characters.',
                'location.max' => 'The location may not be greater than 100 characters.',
                'flag.max' => 'The flag URL may not be greater than 500 characters.',
                'originalAuditId.exists' => 'The specified audit does not exist.',
            ]);
            
            if ($validator->fails()) {
                return response()->json([
                    'message' => 'Validation failed',
                    'errors' => $validator->errors(),
                ], 422);
            }
            
            // Parse URL to get domain
            $urlParts = parse_url($request->url);
            $domain = isset($urlParts['host']) ? $urlParts['host'] : '';
            
            // Validate domain extraction
            if (empty($domain)) {
                return response()->json([
                    'message' => 'Invalid URL provided',
                    'error' => 'Could not extract domain from the provided URL',
                ], 422);
            }
            
            // Get API key from environment variables
            $apiKey = env('SEOREVIEWTOOL_API_KEY');
            
            if (!$apiKey) {
                return response()->json([
                    'message' => 'SEO Review Tools API key not configured',
                    'error' => 'SEOREVIEWTOOL_API_KEY environment variable is not set',
                ], 500);
            }
            
            // Log the request details for debugging
            Log::info('SEO Review Tools API Request Details', [
                'url' => $request->url,
                'keyword' => $request->keyword,
                'country' => $request->country,
                'location' => $request->location,
                'originalAuditId' => $request->originalAuditId,
                'api_key_exists' => !empty($apiKey),
                'api_key_length' => strlen($apiKey),
                'user_id' => Auth::id()
            ]);
            
            // Check if this is a recrawl of an existing audit
            $pageAudit = null;
            if ($request->has('originalAuditId')) {
                // Find the original audit
                $pageAudit = PageAudit::where('id', $request->originalAuditId)
                                    ->where('user_id', Auth::id())
                                    ->first();
                
                // If audit doesn't exist or doesn't belong to the user, return error
                if (!$pageAudit) {
                    return response()->json([
                        'message' => 'Audit not found or does not belong to you',
                        'error' => 'The specified audit ID does not exist or you do not have permission to access it',
                    ], 404);
                }
                
                // Update the status to show it's being recrawled
                $pageAudit->status = 'pending';
                $pageAudit->save();
            } else {
                // Create a new PageAudit record with 'pending' status
                $pageAudit = new PageAudit();
                $pageAudit->user_id = Auth::id();
                $pageAudit->keyword = $request->keyword ?: 'Page Audit';
                $pageAudit->url = $request->url;
                $pageAudit->domain = $domain;
                $pageAudit->location = $request->location ?: 'United States';
                $pageAudit->country_code = $request->country ?: 'US';
                $pageAudit->status = 'pending';
                $pageAudit->save();
            }
            
            // Make request to SEO Review Tools API
            $client = new \GuzzleHttp\Client([
                'timeout' => 60, // Increase timeout to 60 seconds for slow websites
                'connect_timeout' => 15, // Increase connection timeout to 15 seconds
                'verify' => false, // Disable SSL verification if needed
            ]);
            
            // Handle multiple keywords from request
            $keywords = $request->keywords ?: $request->keyword ?: 'seo audit';
            
            // Split keywords if multiple are provided (comma, semicolon, or newline separated)
            $keywordArray = array_map('trim', preg_split('/[,;\n]+/', $keywords));
            
            // Use the first keyword as the main keyword (API requirement: max 6 words)
            $mainKeyword = trim($keywordArray[0]);
            
            // Use remaining keywords as related keywords
            $relatedKeywords = [];
            if (count($keywordArray) > 1) {
                // Take up to 5 additional keywords as related keywords
                $relatedKeywords = array_slice($keywordArray, 1, 5);
            }
            
            // Convert related keywords array to pipe-separated string
            $relatedKeywordsString = implode('|', $relatedKeywords);
            
            // Build SEO Review Tools API URL
            $apiUrl = "https://api.seoreviewtools.com/seo-content-analysis-4-1/";
            $apiUrl .= "?url=" . urlencode($request->url);
            $apiUrl .= "&keyword=" . urlencode($mainKeyword);
            $apiUrl .= "&relatedkeywords=" . urlencode($relatedKeywordsString);
            $apiUrl .= "&key=" . $apiKey;
            
            $response = null;
            $result = null;
            $maxRetries = 2;

            Log::info("apiUrl: $apiUrl");
            
            for ($attempt = 1; $attempt <= $maxRetries; $attempt++) {
                try {
                    Log::info("Attempting SEO Review Tools API call (attempt {$attempt}/{$maxRetries})", [
                        'url' => $request->url,
                        'attempt' => $attempt
                    ]);
                    
                    $response = $client->request('GET', $apiUrl);
                    $result = json_decode($response->getBody()->getContents(), true);
                    break; // Success, exit retry loop
                } catch (\GuzzleHttp\Exception\ConnectException $e) {
                    if ($attempt === $maxRetries) {
                        throw $e; // Re-throw on final attempt
                    }
                    Log::warning("SEO Review Tools API call failed (attempt {$attempt}/{$maxRetries}), retrying...", [
                        'url' => $request->url,
                        'error' => $e->getMessage()
                    ]);
                    sleep(2); // Wait 2 seconds before retry
                }
            }
            
            // Validate API response
            if (!$result || !isset($result['status'])) {
                throw new \Exception('Invalid response from SEO Review Tools API');
            }
            // If provider reported an explicit error, surface their original message
            if ($result['status'] === 'error') {
                $providerError = $result['error message'] ?? $result['message'] ?? $result['error'] ?? 'Unknown error from SEO Review Tools API';
                // Persist failure on the audit if available
                if (isset($pageAudit) && $pageAudit->id) {
                    $pageAudit->status = 'failed';
                    $pageAudit->error_message = $providerError;
                    $pageAudit->save();
                }
                return response()->json([
                    'message'   => 'Audit failed',
                    'error'     => $providerError,
                    'provider'  => 'seo_review_tools',
                    'raw'       => $result,
                ], 422);
            }
            
            // Extract data from SEO Review Tools API response
            $data = $result['data'];

            Log::debug("Seo Review Tools API data Response",$data);
            
            // Calculate scores based on SEO Review Tools data
            $overallSeoScore = isset($data['Overview']['Overall SEO score']) ? $data['Overview']['Overall SEO score'] : 0;
            $earnedSeoPoints = isset($data['Overview']['Earned SEO points']) ? $data['Overview']['Earned SEO points'] : 0;
            $availableSeoPoints = isset($data['Overview']['Available SEO points']) ? $data['Overview']['Available SEO points'] : 0;
            
            // Calculate individual scores based on available data
            $titleTagScore = isset($data['Title tag']['SEO Score']) ? $data['Title tag']['SEO Score'] : 0;
            $metaDescriptionScore = isset($data['Meta description']['SEO Score']) ? $data['Meta description']['SEO Score'] : 0;
            $pageHeadingsScore = isset($data['Page Headings summary']['SEO Score']) ? $data['Page Headings summary']['SEO Score'] : 0;
            $wordCountScore = isset($data['Word count']['SEO Score']) ? $data['Word count']['SEO Score'] : 0;
            $onPageLinksScore = isset($data['On page links summary']['SEO Score']) ? $data['On page links summary']['SEO Score'] : 0;
            $imageAnalysisScore = isset($data['Image analysis']['SEO Score']) ? $data['Image analysis']['SEO Score'] : 0;
            $keywordDensityScore = isset($data['Keyword density']['SEO Score']) ? $data['Keyword density']['SEO Score'] : 0;
            $relatedKeywordsScore = isset($data['Related keywords']['SEO Score']) ? $data['Related keywords']['SEO Score'] : 0;
            
            // Use the API's overall SEO score as the content score (this is what SEO Review Tools displays)
            $contentScore = $overallSeoScore;
            
            // Calculate technical score (using technical factors and overall score)
            // Include more technical factors and use a higher weight for overall score
            $techScore = round(($onPageLinksScore + $imageAnalysisScore + $overallSeoScore) / 3);
            
            // For compatibility, we'll also calculate the old scores
            $performanceScore = round($overallSeoScore * 0.8); // Approximate performance score
            $seoScore = $overallSeoScore;
            $accessibilityScore = round($overallSeoScore * 0.9); // Approximate accessibility score
            $bestPracticesScore = round($overallSeoScore * 0.85); // Approximate best practices score

            Log::debug('SEO Review Tools scores', [
                'overallSeoScore' => $overallSeoScore,
                'contentScore' => $contentScore, // Now using overallSeoScore directly
                'techScore' => $techScore,
                'titleTagScore' => $titleTagScore,
                'metaDescriptionScore' => $metaDescriptionScore,
                'pageHeadingsScore' => $pageHeadingsScore,
                'wordCountScore' => $wordCountScore,
                'onPageLinksScore' => $onPageLinksScore,
                'imageAnalysisScore' => $imageAnalysisScore,
                'keywordDensityScore' => $keywordDensityScore,
                'relatedKeywordsScore' => $relatedKeywordsScore,
            ]);
            
            // Create audit data
            // Check if it's a worldwide request
            $flagUrl = $request->flag;
            if ($request->flag === 'worldwide' || strtolower($request->location) === 'worldwide') {
                $flagUrl = "https://flagcdn.com/24x18/un.png"; // Use UN flag for worldwide
            } elseif (!$request->flag) {
                $flagUrl = "https://flagcdn.com/24x18/" . strtolower($request->country ?: 'us') . ".png";
            }
            
            // Update the existing PageAudit record
            // Log what's happening with the user ID
            Log::info('Updating audit with user ID', [
                'user_id' => $pageAudit->user_id,
                'audit_id' => $pageAudit->id,
                'auth_check' => Auth::check(),
                'auth_id' => Auth::id()
            ]);
            
            $pageAudit->flag_url = $flagUrl;
            $pageAudit->content_score = $contentScore;
            $pageAudit->tech_score = $techScore;
            $pageAudit->performance_score = $performanceScore;
            $pageAudit->seo_score = $seoScore;
            $pageAudit->accessibility_score = $accessibilityScore;
            $pageAudit->best_practices_score = $bestPracticesScore;
            
            // Store the device-specific scores as JSON (using SEO Review Tools data)
            $pageAudit->mobile_scores = json_encode([
                'performance' => $performanceScore,
                'seo' => $seoScore,
                'accessibility' => $accessibilityScore,
                'best_practices' => $bestPracticesScore
            ]);
            
            $pageAudit->desktop_scores = json_encode([
                'performance' => $performanceScore,
                'seo' => $seoScore,
                'accessibility' => $accessibilityScore,
                'best_practices' => $bestPracticesScore
            ]);
            
            // Store additional metrics as JSON
            $pageAudit->metrics = json_encode([
                'performance' => $performanceScore,
                'seo' => $seoScore,
                'accessibility' => $accessibilityScore,
                'best_practices' => $bestPracticesScore,
                'contentScore' => $contentScore,
                'techScore' => $techScore
            ]);
            
            $pageAudit->status = 'completed';
            $pageAudit->save();
            
            // Format the data for the API response
            $auditData = [
                'id' => $pageAudit->id,
                'keyword' => $pageAudit->keyword,
                'domain' => $pageAudit->domain,
                'url' => $pageAudit->url,
                'location' => $pageAudit->location,
                'flag' => $pageAudit->flag_url,
                'country' => $pageAudit->country_code,
                'contentScore' => $pageAudit->content_score,
                'techScore' => $pageAudit->tech_score,
                'status' => $pageAudit->status,
                'createdAt' => $pageAudit->created_at->toDateTimeString(),
                'metrics' => [
                    'performance' => $performanceScore,
                    'seo' => $seoScore,
                    'accessibility' => $accessibilityScore,
                    'bestPractices' => $bestPracticesScore,
                    'contentScore' => $contentScore,
                    'techScore' => $techScore,
                    'mobile' => json_decode($pageAudit->mobile_scores, true),
                    'desktop' => json_decode($pageAudit->desktop_scores, true)
                ]
            ];
            
            return response()->json([
                'message' => 'Audit completed successfully',
                'data' => $auditData
            ]);
            
        } catch (\GuzzleHttp\Exception\ConnectException $e) {
            Log::error('SEO Review Tools API Connection Error: ' . $e->getMessage(), [
                'url' => $request->url,
                'originalAuditId' => $request->originalAuditId,
                'user_id' => Auth::id(),
                'error_code' => $e->getCode(),
                'error_message' => $e->getMessage()
            ]);
            
            // Update the audit status to 'failed' if it exists
            if (isset($pageAudit) && $pageAudit->id) {
                $pageAudit->status = 'failed';
                $pageAudit->error_message = 'Connection timeout or network error';
                $pageAudit->save();
            }
            
            return response()->json([
                'message' => 'Failed to connect to SEO Review Tools API',
                'error' => 'Network connection error. Please try again later.',
            ], 503);
            
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            Log::error('SEO Review Tools API Client Error: ' . $e->getMessage());
            
            // Update the audit status to 'failed' if it exists
            if (isset($pageAudit) && $pageAudit->id) {
                $pageAudit->status = 'failed';
                $pageAudit->error_message = 'API client error: ' . $e->getMessage();
                $pageAudit->save();
            }
            
            return response()->json([
                'message' => 'SEO Review Tools API error',
                'error' => 'The SEO Review Tools API returned an error. Please check your API key and try again.',
            ], 400);
            
        } catch (\Exception $e) {
            // Log the error for debugging
            Log::error('SEO Review Tools API Error: ' . $e->getMessage(), [
                'url' => $request->url,
                'originalAuditId' => $request->originalAuditId,
                'user_id' => Auth::id(),
                'error_code' => $e->getCode(),
                'error_message' => $e->getMessage(),
                'error_trace' => $e->getTraceAsString()
            ]);
            
            // Update the audit status to 'failed' if it exists
            if (isset($pageAudit) && $pageAudit->id) {
                $pageAudit->status = 'failed';
                $pageAudit->error_message = $e->getMessage();
                $pageAudit->save();
            }
            
            return response()->json([
                'message' => 'Audit failed',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    // Topical Maps
    public function pillarIdeas(Request $request)
    {
        $data = [
            [
                'id'               => 1,
                'pillarPage'       => 'https://speedygarageservices.com/',
                'keyword'          => 'garage door repair',
                'topicIdeas'       => 6,
                'ideasInTopicMap'  => 0,
                'contentCreated'   => 0,
                'published'        => 0,
            ],
        ];

        return response()->json([
            'message' => 'Pillar page idea statistics',
            'data'    => $data,
        ]);
    }

    // Content Planner
    public function keywordsPlanner(Request $request)
    {
        
        $userId = auth()->id();
       
        $keywords = \DB::table('content_planner_clusters')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        $data = $keywords->map(function ($row) {
            return [
                'id' => $row->id,
                'keyword' => $row->keyword,
                'domain' => $row->domain,
                'fullUrl' => $row->url,
                'topics' => $row->topics_count,
                'searchedOn' => $row->searched_on ? date('M d, Y', strtotime($row->searched_on)) : '',
                'time' => $row->searched_on ? date('h:i A', strtotime($row->searched_on)) : '',
                'country' => $row->country_code,
                // Optionally add clusters/common_words if needed
            ];
        });

        return response()->json([
            'message' => 'Keyword overview data',
            'data'    => $data,
        ]);
    }

    // Scholar
    public function scores(Request $request)
    {
        $data = [
            [
                'id'               => 1618033988749,
                'keyword'          => 'garage door repair',
                'url'              => 'https://speedygarageservices.com/',
                'overallScore'     => 73,
                'contentClarity'   => 81,
                'factuality'       => 68,
                'humanEffort'      => 45,
                'infoGain'         => 55,
                'contentFreshness' => 39,
                'userIntent'       => 92,
                'entityScore'      => 77,
                'contextFlow'      => 61,
                'numericalScore'   => 48,
                'queryRelevance'   => 85,
                'readability'      => 59,
            ],
            [
                'id'               => 1618033990000,
                'keyword'          => 'example keyword',
                'url'              => 'https://example.com/',
                'overallScore'     => 54,
                'contentClarity'   => 66,
                'factuality'       => 60,
                'humanEffort'      => 70,
                'infoGain'         => 42,
                'contentFreshness' => 50,
                'userIntent'       => 80,
                'entityScore'      => 73,
                'contextFlow'      => 48,
                'numericalScore'   => 38,
                'queryRelevance'   => 90,
                'readability'      => 64,
            ],
        ];

        return response()->json([
            'message' => 'Content quality scores',
            'data'    => $data,
        ]);
    }
    
    /**
     * Delete a page audit
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function deleteAudit($id)
    {
        try {
            // Validate the ID parameter
            if (!is_numeric($id) || $id <= 0) {
                return response()->json([
                    'message' => 'Invalid audit ID',
                    'error' => 'The audit ID must be a positive integer',
                ], 422);
            }
            
            // Get the authenticated user
            $userId = Auth::id();
            
            // Find the audit by ID
            $audit = PageAudit::find($id);
            
            // Check if audit exists
            if (!$audit) {
                return response()->json([
                    'message' => 'Audit not found',
                    'error' => 'The specified audit does not exist',
                ], 404);
            }
            
            // Check if the audit belongs to the authenticated user
            if ($audit->user_id !== $userId) {
                return response()->json([
                    'message' => 'Unauthorized. You can only delete your own audits.',
                    'error' => 'You do not have permission to delete this audit',
                ], 403);
            }
            
            // Delete the audit
            $audit->delete();
            
            return response()->json([
                'message' => 'Audit deleted successfully',
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to delete audit: ' . $e->getMessage());
            
            return response()->json([
                'message' => 'Failed to delete audit',
                'error'   => 'An error occurred while deleting the audit',
            ], 500);
        }
    }
    
    /**
     * Get the current status of an audit
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function getAuditStatus($id)
    {

      
        try {
            // Validate the ID parameter
            if (!is_numeric($id) || $id <= 0) {
                return response()->json([
                    'message' => 'Invalid audit ID',
                    'error' => 'The audit ID must be a positive integer',
                ], 422);
            }
            
            // Get the authenticated user
            $userId = Auth::user()->id;
            
            // Find the audit by ID
            $audit = PageAudit::find($id);
            
            // Check if audit exists
            if (!$audit) {
                return response()->json([
                    'message' => 'Audit not found',
                    'error' => 'The specified audit does not exist',
                ], 404);
            }
            
            // Check if the audit belongs to the authenticated user
            if ($audit->user_id !== $userId) {
                return response()->json([
                    'message' => 'Unauthorized. You can only view your own audits.',
                    'error' => 'You do not have permission to view this audit',
                ], 403);
            }
            
            // Format the data for the API response
            $auditData = [
                'id' => $audit->id,
                'keyword' => $audit->keyword,
                'domain' => $audit->domain,
                'url' => $audit->url,
                'location' => $audit->location,
                'flag' => $audit->flag_url,
                'country' => $audit->country_code,
                'contentScore' => $audit->content_score,
                'techScore' => $audit->tech_score,
                'status' => $audit->status ?: 'completed',
                'createdAt' => $audit->created_at->toDateTimeString(),
                'metrics' => json_decode($audit->metrics, true),
                'mobileScores' => json_decode($audit->mobile_scores, true),
                'desktopScores'=> json_decode($audit->desktop_scores, true),
            ];
            
            return response()->json([
                'message' => 'Audit status retrieved successfully',
                'data' => $auditData
            ]);
            
        } catch (\Exception $e) {
            Log::error('Failed to get audit status: ' . $e->getMessage());
            
            return response()->json([
                'message' => 'Failed to get audit status',
                'error'   => 'An error occurred while retrieving the audit status',
            ], 500);
        }
    }

    /**
     * Download bulk audit template
     */
    public function downloadBulkTemplate()
    {
        try {
            // Create a comprehensive CSV template with dynamic keyword columns
            $csvContent = "URL,Keyword1,Keyword2,Keyword3,Geolocation\n";
            $csvContent .= "https://example.com,seo services,digital marketing,content marketing,United States\n";
            $csvContent .= "https://mysite.com,web design,website development,responsive design,Canada\n";
            $csvContent .= "https://business.com,lead generation,sales funnel,crm software,United Kingdom\n";
            $csvContent .= "https://blog.com,content marketing,blog writing,seo content,Australia\n";
            $csvContent .= "https://store.com,ecommerce,online shopping,digital storefront,Germany\n";
            
            $filename = 'bulk_audit_template.csv';
            $filepath = storage_path('app/temp/' . $filename);
            
            // Ensure temp directory exists
            if (!file_exists(dirname($filepath))) {
                mkdir(dirname($filepath), 0755, true);
            }
            
            file_put_contents($filepath, $csvContent);
            
            return response()->download($filepath, $filename, [
                'Content-Type' => 'text/csv',
            ])->deleteFileAfterSend();
            
        } catch (\Exception $e) {
            Log::error('Error creating bulk audit template: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to generate template.',
            ], 500);
        }
    }

    /**
     * Process bulk audit file upload
     */
    public function processBulkFile(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'file' => 'required|file|max:10240', // 10MB max - removed mimes validation for now
            ], [
                'file.required' => 'Please select a file to upload.',
                'file.file' => 'The uploaded file is invalid.',
                'file.max' => 'The file size may not be greater than 10MB.',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'message' => 'Validation failed',
                    'errors' => $validator->errors(),
                ], 422);
            }

            $file = $request->file('file');
            $fileExtension = strtolower($file->getClientOriginalExtension());
            $mimeType = $file->getMimeType();
            $originalName = $file->getClientOriginalName();
            
            // Log file details for debugging
            Log::info('Bulk file upload details', [
                'original_name' => $originalName,
                'extension' => $fileExtension,
                'mime_type' => $mimeType,
                'size' => $file->getSize()
            ]);
            
            // Manual file type validation
            $allowedExtensions = ['csv', 'xls', 'xlsx'];
            $allowedMimeTypes = [
                'text/csv',
                'text/plain',
                'application/csv',
                'application/vnd.ms-excel',
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'application/octet-stream' // Sometimes CSV files are detected as this
            ];
            
            if (!in_array($fileExtension, $allowedExtensions)) {
                return response()->json([
                    'message' => 'Invalid file extension.',
                    'errors' => [
                        'file' => 'The file must have a .csv, .xls, or .xlsx extension. Detected: ' . $fileExtension
                    ]
                ], 422);
            }
            
            if (!in_array($mimeType, $allowedMimeTypes)) {
                return response()->json([
                    'message' => 'Invalid file MIME type.',
                    'errors' => [
                        'file' => 'The file MIME type is not supported. Detected: ' . $mimeType . ' for file: ' . $originalName
                    ]
                ], 422);
            }
            
            $rows = [];
            $headers = [];
            
            if (in_array($fileExtension, ['xls', 'xlsx'])) {
                // Handle Excel files
                if (!class_exists('PhpOffice\PhpSpreadsheet\IOFactory')) {
                    return response()->json([
                        'message' => 'Excel file processing is not available.',
                        'errors' => ['file' => 'Please install the PhpSpreadsheet package to process Excel files.']
                    ], 422);
                }
                
                try {
                    $spreadsheet = IOFactory::load($file->getPathname());
                    $worksheet = $spreadsheet->getActiveSheet();
                    $rows = $worksheet->toArray();
                    
                    // Remove header row
                    $headers = array_shift($rows);
                    
                    // Filter out empty rows
                    $rows = array_filter($rows, function($row) {
                        return !empty(array_filter($row, function($cell) {
                            return !empty(trim($cell));
                        }));
                    });
                    
                } catch (\Exception $e) {
                    return response()->json([
                        'message' => 'Failed to read Excel file.',
                        'errors' => ['file' => 'The Excel file could not be read. Please ensure it is a valid Excel file.']
                    ], 422);
                }
            } else {
            // Handle CSV files
            $content = file_get_contents($file->getPathname());
            $rows = array_map('str_getcsv', explode("\n", $content));
            
            // Log raw CSV content for debugging
            Log::info('Raw CSV content', [
                'content' => $content,
                'rows_before_processing' => $rows
            ]);
            
            // Remove header row
            $headers = array_shift($rows);
            }
            
            // Validate headers - check for required columns (case insensitive)
            $cleanedHeaders = array_map('strtolower', array_map('trim', $headers));
            
            // Check for URL (first column) and Geolocation (last column)
            $hasUrl = in_array('url', $cleanedHeaders);
            $hasGeolocation = in_array('geolocation', $cleanedHeaders);
            
            if (!$hasUrl || !$hasGeolocation) {
                return response()->json([
                    'message' => 'Invalid file format. Please use the provided template.',
                    'errors' => ['file' => 'The file must contain URL (first column) and Geolocation (last column). Found: ' . implode(', ', $headers)]
                ], 422);
            }
            
            // Validate that first column is URL and last column is Geolocation
            if ($cleanedHeaders[0] !== 'url') {
                return response()->json([
                    'message' => 'Invalid file format. URL must be the first column.',
                    'errors' => ['file' => 'First column must be URL. Found: ' . $headers[0]]
                ], 422);
            }
            
            if (end($cleanedHeaders) !== 'geolocation') {
                return response()->json([
                    'message' => 'Invalid file format. Geolocation must be the last column.',
                    'errors' => ['file' => 'Last column must be Geolocation. Found: ' . end($headers)]
                ], 422);
            }

            // Process rows
            $processedData = [];
            $errors = [];
            
            // Map headers to their column indices
            $headerMap = [];
            foreach ($headers as $index => $header) {
                $headerMap[strtolower(trim($header))] = $index;
            }
            
            // Log header mapping for debugging
            Log::info('CSV Header mapping', [
                'headers' => $headers,
                'header_map' => $headerMap
            ]);
            
            // Get column indices for URL and Geolocation
            $urlIndex = $headerMap['url'] ?? 0;
            $geolocationIndex = $headerMap['geolocation'] ?? (count($headers) - 1);
            
            // Extract all keyword columns (middle columns between URL and Geolocation)
            $keywordColumns = [];
            for ($i = 1; $i < count($headers) - 1; $i++) {
                $keywordColumns[] = $i;
            }
            
            Log::info('Column indices', [
                'url_index' => $urlIndex,
                'keyword_columns' => $keywordColumns,
                'geolocation_index' => $geolocationIndex,
                'total_columns' => count($headers)
            ]);
            
            foreach ($rows as $index => $row) {
                $rowNumber = $index + 2; // +2 because we removed header and arrays are 0-indexed
                
                // Skip empty rows
                if (empty(array_filter($row))) {
                    continue;
                }
                
                $url = trim($row[$urlIndex] ?? '');
                $geolocation = trim($row[$geolocationIndex] ?? '');
                
                // Extract keywords from all middle columns
                $keywords = [];
                foreach ($keywordColumns as $colIndex) {
                    $keyword = trim($row[$colIndex] ?? '');
                    if (!empty($keyword) && !$this->isLikelyGeolocation($keyword)) {
                        $keywords[] = $keyword;
                    }
                }
                $keywordsString = implode(', ', $keywords);
                
                // Validate URL
                if (empty($url)) {
                    $errors[] = "Row {$rowNumber}: URL is required";
                    continue;
                }
                
                if (!filter_var($url, FILTER_VALIDATE_URL)) {
                    $errors[] = "Row {$rowNumber}: Invalid URL format";
                    continue;
                }
                
                // Validate keywords (max 6 keywords total)
                if (count($keywords) > 6) {
                    $errors[] = "Row {$rowNumber}: Maximum 6 keywords allowed";
                    continue;
                }
                
                // Validate individual keyword length (max 50 characters each)
                foreach ($keywords as $keyword) {
                    if (strlen($keyword) > 50) {
                        $errors[] = "Row {$rowNumber}: Keyword '{$keyword}' exceeds 50 characters";
                        continue 2;
                    }
                }
                
                // Set default geolocation if empty
                if (empty($geolocation)) {
                    $geolocation = 'United States';
                }
                
                $rowData = [
                    'url' => $url,
                    'keywords' => $keywordsString,
                    'geolocation' => $geolocation,
                    'row_number' => $rowNumber
                ];
                
                // Log row data for debugging
                Log::info('Processed row data', [
                    'row_number' => $rowNumber,
                    'url' => $url,
                    'keywords_raw' => $keywords,
                    'keywords_string' => $keywordsString,
                    'geolocation' => $geolocation,
                    'keyword_columns' => $keywordColumns,
                    'raw_row' => $row
                ]);
                
                $processedData[] = $rowData;
            }
            
            // Check row limit
            if (count($processedData) > 200) {
                return response()->json([
                    'message' => 'File contains too many pages.',
                    'errors' => ['file' => 'You can only audit up to 200 pages at a time. Your file currently contains ' . count($processedData) . ' pages.']
                ], 422);
            }
            
            // Check for validation errors
            if (!empty($errors)) {
                return response()->json([
                    'message' => 'File contains validation errors.',
                    'errors' => ['file' => $errors]
                ], 422);
            }

            return response()->json([
                'message' => 'File processed successfully.',
                'data' => [
                    'total_rows' => count($processedData),
                    'preview' => array_slice($processedData, 0, 5), // Show first 5 rows as preview
                    'processed_data' => $processedData
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error processing bulk file: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to process file.',
                'errors' => ['file' => 'An error occurred while processing the file.']
            ], 500);
        }
    }

    /**
     * Process Google Sheets URL
     */
    public function processGoogleSheets(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'url' => 'required|url|regex:/^https:\/\/docs\.google\.com\/spreadsheets\/d\/[a-zA-Z0-9-_]+\/.*$/',
            ], [
                'url.required' => 'Google Sheets URL is required.',
                'url.url' => 'Please provide a valid URL.',
                'url.regex' => 'Please provide a valid Google Sheets URL.',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'message' => 'Validation failed',
                    'errors' => $validator->errors(),
                ], 422);
            }

            $url = $request->input('url');
            
            // Convert Google Sheets URL to export format
            $exportUrl = preg_replace('/\/edit.*$/', '/export?format=xlsx', $url);
            
            $client = new Client([
                'timeout' => 60, // Increase timeout to 60 seconds for slow websites
                'connect_timeout' => 15, // Increase connection timeout to 15 seconds
            ]);

            try {
                $response = $client->get($exportUrl);
                $content = $response->getBody()->getContents();
                
                // Save to temporary file
                $tempFile = tempnam(sys_get_temp_dir(), 'sheets_');
                file_put_contents($tempFile, $content);
                
                // Parse XLSX file using PhpSpreadsheet
                $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($tempFile);
                $worksheet = $spreadsheet->getActiveSheet();
                $rows = $worksheet->toArray();
                
                // Clean up temp file
                unlink($tempFile);
                
                // Remove header row
                $headers = array_shift($rows);
                
                // Validate that we have data
                if (empty($headers) || count($rows) === 0) {
                    return response()->json([
                        'message' => 'Google Sheet is empty.',
                        'errors' => ['url' => 'The Google Sheet appears to be empty. Please ensure it contains data with URL (first column), keyword columns (middle), and Geolocation (last column).']
                    ], 422);
                }
                
                // Log the raw data for debugging
                Log::info('Google Sheets raw data', [
                    'total_rows' => count($rows) + 1,
                    'headers' => $headers,
                    'first_few_rows' => array_slice($rows, 0, 3)
                ]);
                
                // Clean headers (trim whitespace and convert to lowercase for comparison)
                $cleanedHeaders = array_map(function($header) {
                    return trim(strtolower($header));
                }, $headers);
                
                // Validate headers (case-insensitive and space-tolerant)
                $expectedHeaders = ['url', 'target keywords', 'geolocation'];
                $foundHeaders = array_intersect($cleanedHeaders, $expectedHeaders);
                
                if (count($foundHeaders) < 3) {
                    // Log the actual headers for debugging
                    Log::info('Google Sheets header validation failed', [
                        'actual_headers' => $headers,
                        'cleaned_headers' => $cleanedHeaders,
                        'expected_headers' => $expectedHeaders,
                        'found_headers' => $foundHeaders
                    ]);
                    
                    return response()->json([
                        'message' => 'Invalid Google Sheets format. Please use the provided template.',
                        'errors' => ['url' => 'Your Google Sheet must contain exactly these 3 columns: "URL", "Target Keywords", "Geolocation". Found headers: ' . implode(', ', $headers) . '. Please download the template and use the correct format.']
                    ], 422);
                }

                // Process rows (same logic as file upload)
                $processedData = [];
                $errors = [];
                
                foreach ($rows as $index => $row) {
                    $rowNumber = $index + 2;
                    
                    // Skip empty rows
                    if (empty(array_filter($row))) {
                        continue;
                    }
                    
                    $url = trim($row[0] ?? '');
                    $keywords = trim($row[1] ?? '');
                    $geolocation = trim($row[2] ?? '');
                    
                    // Validate URL
                    if (empty($url)) {
                        $errors[] = "Row {$rowNumber}: URL is required";
                        continue;
                    }
                    
                    if (!filter_var($url, FILTER_VALIDATE_URL)) {
                        $errors[] = "Row {$rowNumber}: Invalid URL format";
                        continue;
                    }
                    
                    // Validate keywords (max 3 comma-separated)
                    if (!empty($keywords)) {
                        $keywordArray = array_map('trim', explode(',', $keywords));
                        if (count($keywordArray) > 3) {
                            $errors[] = "Row {$rowNumber}: Maximum 3 keywords allowed";
                            continue;
                        }
                    }
                    
                    // Set default geolocation if empty
                    if (empty($geolocation)) {
                        $geolocation = 'United States';
                    }
                    
                    $processedData[] = [
                        'url' => $url,
                        'keywords' => $keywords,
                        'geolocation' => $geolocation,
                        'row_number' => $rowNumber
                    ];
                }
                
                // Check row limit
                if (count($processedData) > 200) {
                    return response()->json([
                        'message' => 'Google Sheet contains too many pages.',
                        'errors' => ['url' => 'You can only audit up to 200 pages at a time. Your sheet currently contains ' . count($processedData) . ' pages.']
                    ], 422);
                }
                
                // Check for validation errors
                if (!empty($errors)) {
                    return response()->json([
                        'message' => 'Google Sheet contains validation errors.',
                        'errors' => ['url' => $errors]
                    ], 422);
                }

                return response()->json([
                    'message' => 'Google Sheet processed successfully.',
                    'data' => [
                        'total_rows' => count($processedData),
                        'preview' => array_slice($processedData, 0, 5),
                        'processed_data' => $processedData
                    ]
                ]);

            } catch (RequestException $e) {
                if ($e->getCode() === 403) {
                    return response()->json([
                        'message' => 'Google Sheet is not publicly accessible.',
                        'errors' => ['url' => 'Please make sure the Google Sheet is set to "Anyone with the link can view"']
                    ], 422);
                }
                
                return response()->json([
                    'message' => 'Failed to access Google Sheet.',
                    'errors' => ['url' => 'Unable to access the Google Sheet. Please check the URL and sharing permissions.']
                ], 422);
            }

        } catch (\Exception $e) {
            Log::error('Error processing Google Sheets: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            // Provide more specific error messages based on the exception type
            $errorMessage = 'An error occurred while processing the Google Sheet.';
            
            if (strpos($e->getMessage(), 'Could not find zip member') !== false) {
                $errorMessage = 'Invalid Google Sheet format. Please ensure the URL is correct and the sheet is publicly accessible.';
            } elseif (strpos($e->getMessage(), 'file_get_contents') !== false) {
                $errorMessage = 'Unable to download the Google Sheet. Please check the URL and sharing permissions.';
            } elseif (strpos($e->getMessage(), 'PhpSpreadsheet') !== false) {
                $errorMessage = 'Unable to parse the Google Sheet. Please ensure it contains URL (first column), keyword columns (middle), and Geolocation (last column).';
            }
            
            return response()->json([
                'message' => 'Failed to process Google Sheet.',
                'errors' => ['url' => $errorMessage]
            ], 500);
        }
    }

    /**
     * Generate bulk audits
     */
    public function generateBulkAudits(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'audits' => 'required|array|max:200',
                'audits.*.url' => 'required|url',
                'audits.*.keywords' => 'nullable|string|max:1000', // Allow multiple keywords
                'audits.*.geolocation' => 'nullable|string|max:100',
            ], [
                'audits.required' => 'Audit data is required.',
                'audits.array' => 'Audit data must be an array.',
                'audits.max' => 'Maximum 200 audits allowed.',
                'audits.*.url.required' => 'URL is required for each audit.',
                'audits.*.url.url' => 'Invalid URL format.',
                'audits.*.keywords.max' => 'Keywords may not be greater than 1000 characters.',
                'audits.*.geolocation.max' => 'Geolocation may not be greater than 100 characters.',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'message' => 'Validation failed',
                    'errors' => $validator->errors(),
                ], 422);
            }

            $user = Auth::user();
            $userId = Auth::id();
            $audits = $request->input('audits');
            $createdAudits = [];
            $failedAudits = [];

            // Get API key from environment variables
            $apiKey = env('SEOREVIEWTOOL_API_KEY');
            
            if (!$apiKey) {
                return response()->json([
                    'message' => 'SEO Review Tools API key not configured',
                    'error' => 'SEOREVIEWTOOL_API_KEY environment variable is not set',
                ], 500);
            }

            foreach ($audits as $index => $auditData) {
                try {
                    // Extract domain from URL
                    $domain = parse_url($auditData['url'], PHP_URL_HOST);
                    if (!$domain) {
                        $failedAudits[] = [
                            'row' => $index + 1,
                            'url' => $auditData['url'],
                            'error' => 'Invalid URL format'
                        ];
                        continue;
                    }

                    // Create audit record
                    $audit = new PageAudit();
                    $audit->user_id = $userId;
                    $audit->url = $auditData['url'];
                    $audit->domain = $domain;
                    $audit->keyword = $auditData['keywords'] ?: 'Page Audit';
                    $audit->location = $auditData['geolocation'] ?: 'United States';
                    $audit->country_code = 'US'; // Default
                    $audit->flag_url = 'https://flagcdn.com/24x18/us.png'; // Default
                    $audit->status = 'pending';
                    $audit->save();

                    // Process the audit immediately using SEO Review Tools API
                    try {
                        $client = new \GuzzleHttp\Client([
                            'timeout' => 60, // Increase timeout to 60 seconds for slow websites
                            'connect_timeout' => 15, // Increase connection timeout to 15 seconds
                            'verify' => false, // Disable SSL verification if needed
                        ]);
                        
                        // Handle multiple keywords from request
                        $keywords = $auditData['keywords'] ?: 'seo audit';
                        
                        // Split keywords if multiple are provided (comma-separated)
                        $keywordArray = array_map('trim', explode(',', $keywords));
                        $keywordArray = array_filter($keywordArray); // Remove empty values
                        
                        // Use the first keyword as the main keyword (API requirement: max 6 words)
                        $mainKeyword = trim($keywordArray[0]);
                        
                        // Validate main keyword word count (SEO Review Tools API limit: 6 words max)
                        $mainKeywordWords = explode(' ', $mainKeyword);
                        if (count($mainKeywordWords) > 6) {
                            $failedAudits[] = [
                                'row' => $index + 1,
                                'url' => $auditData['url'],
                                'error' => 'Main keyword exceeds 6 words limit: "' . $mainKeyword . '"'
                            ];
                            continue;
                        }
                        
                        // Use remaining keywords as related keywords
                        $relatedKeywords = [];
                        if (count($keywordArray) > 1) {
                            // Take up to 5 additional keywords as related keywords
                            $relatedKeywords = array_slice($keywordArray, 1, 5);
                        }
                        
                        // Convert related keywords array to pipe-separated string
                        $relatedKeywordsString = implode('|', $relatedKeywords);
                        
                        // Build SEO Review Tools API URL
                        $apiUrl = "https://api.seoreviewtools.com/seo-content-analysis-4-1/";
                        $apiUrl .= "?url=" . urlencode($auditData['url']);
                        $apiUrl .= "&keyword=" . urlencode($mainKeyword);
                        $apiUrl .= "&relatedkeywords=" . urlencode($relatedKeywordsString);
                        $apiUrl .= "&key=" . $apiKey;
                        
                        $response = null;
                        $result = null;
                        $maxRetries = 2;
                        
                        Log::info("apiUrl: $apiUrl");
                        for ($attempt = 1; $attempt <= $maxRetries; $attempt++) {
                            try {
                                Log::info("Bulk audit - Attempting SEO Review Tools API call (attempt {$attempt}/{$maxRetries})", [
                                    'url' => $auditData['url'],
                                    'attempt' => $attempt
                                ]);
                                
                                $response = $client->request('GET', $apiUrl);
                                $result = json_decode($response->getBody()->getContents(), true);
                                break; // Success, exit retry loop
                            } catch (\GuzzleHttp\Exception\ConnectException $e) {
                                if ($attempt === $maxRetries) {
                                    throw $e; // Re-throw on final attempt
                                }
                                Log::warning("Bulk audit - SEO Review Tools API call failed (attempt {$attempt}/{$maxRetries}), retrying...", [
                                    'url' => $auditData['url'],
                                    'error' => $e->getMessage()
                                ]);
                                sleep(2); // Wait 2 seconds before retry
                            }
                        }
                        
                        // Validate API response
                        if (!$result || !isset($result['status'])) {
                            throw new \Exception('Invalid response from SEO Review Tools API');
                        }
                        // If provider reported an explicit error, surface their original message
                        if ($result['status'] === 'error') {
                            $providerError = $result['error message'] ?? $result['message'] ?? $result['error'] ?? 'Unknown error from SEO Review Tools API';
                            if (isset($pageAudit) && $pageAudit->id) {
                                $pageAudit->status = 'failed';
                                $pageAudit->error_message = $providerError;
                                $pageAudit->save();
                            }
                            return response()->json([
                                'message'   => 'Audit failed',
                                'error'     => $providerError,
                                'provider'  => 'seo_review_tools',
                                'raw'       => $result,
                            ], 422);
                        }
                        
                        // Extract data from SEO Review Tools API response
                        $data = $result['data'];
                        
                        // Calculate scores based on SEO Review Tools data
                        $overallSeoScore = isset($data['Overview']['Overall SEO score']) ? $data['Overview']['Overall SEO score'] : 0;
                        $earnedSeoPoints = isset($data['Overview']['Earned SEO points']) ? $data['Overview']['Earned SEO points'] : 0;
                        $availableSeoPoints = isset($data['Overview']['Available SEO points']) ? $data['Overview']['Available SEO points'] : 0;
                        
                        // Calculate individual scores based on available data
                        $titleTagScore = isset($data['Title tag']['SEO Score']) ? $data['Title tag']['SEO Score'] : 0;
                        $metaDescriptionScore = isset($data['Meta description']['SEO Score']) ? $data['Meta description']['SEO Score'] : 0;
                        $pageHeadingsScore = isset($data['Page Headings summary']['SEO Score']) ? $data['Page Headings summary']['SEO Score'] : 0;
                        $wordCountScore = isset($data['Word count']['SEO Score']) ? $data['Word count']['SEO Score'] : 0;
                        $onPageLinksScore = isset($data['On page links summary']['SEO Score']) ? $data['On page links summary']['SEO Score'] : 0;
                        $imageAnalysisScore = isset($data['Image analysis']['SEO Score']) ? $data['Image analysis']['SEO Score'] : 0;
                        $keywordDensityScore = isset($data['Keyword density']['SEO Score']) ? $data['Keyword density']['SEO Score'] : 0;
                        $relatedKeywordsScore = isset($data['Related keywords']['SEO Score']) ? $data['Related keywords']['SEO Score'] : 0;
                        
                        // Use the API's overall SEO score as the content score (this is what SEO Review Tools displays)
                        $contentScore = $overallSeoScore;
                        
                        // Calculate technical score (using technical factors and overall score)
                        // Include more technical factors and use a higher weight for overall score
                        $techScore = round(($onPageLinksScore + $imageAnalysisScore + $overallSeoScore) / 3);
                        
                        // For compatibility, we'll also calculate the old scores
                        $performanceScore = round($overallSeoScore * 0.8); // Approximate performance score
                        $seoScore = $overallSeoScore;
                        $accessibilityScore = round($overallSeoScore * 0.9); // Approximate accessibility score
                        $bestPracticesScore = round($overallSeoScore * 0.85); // Approximate best practices score
                        
                        // Update the audit with scores
                        $audit->content_score = $contentScore;
                        $audit->tech_score = $techScore;
                        $audit->performance_score = $performanceScore;
                        $audit->seo_score = $seoScore;
                        $audit->accessibility_score = $accessibilityScore;
                        $audit->best_practices_score = $bestPracticesScore;
                        
                        // Store the device-specific scores as JSON (using SEO Review Tools data)
                        $audit->mobile_scores = json_encode([
                            'performance' => $performanceScore,
                            'seo' => $seoScore,
                            'accessibility' => $accessibilityScore,
                            'best_practices' => $bestPracticesScore
                        ]);
                        
                        $audit->desktop_scores = json_encode([
                            'performance' => $performanceScore,
                            'seo' => $seoScore,
                            'accessibility' => $accessibilityScore,
                            'best_practices' => $bestPracticesScore
                        ]);
                        
                        // Store additional metrics as JSON
                        $audit->metrics = json_encode([
                            'performance' => $performanceScore,
                            'seo' => $seoScore,
                            'accessibility' => $accessibilityScore,
                            'best_practices' => $bestPracticesScore,
                            'contentScore' => $contentScore,
                            'techScore' => $techScore
                        ]);
                        
                        $audit->status = 'completed';
                        $audit->save();

                        $createdAudits[] = [
                            'id' => $audit->id,
                            'url' => $audit->url,
                            'keyword' => $audit->keyword,
                            'location' => $audit->location,
                            'status' => $audit->status,
                            'contentScore' => $contentScore,
                            'techScore' => $techScore
                        ];

                    } catch (\Exception $e) {
                        // If API call fails, mark as failed
                        $audit->status = 'failed';
                        $audit->error_message = $e->getMessage();
                        $audit->save();
                        
                        $failedAudits[] = [
                            'row' => $index + 1,
                            'url' => $auditData['url'],
                            'error' => 'API Error: ' . $e->getMessage()
                        ];
                    }

                } catch (\Exception $e) {
                    Log::error('Error creating bulk audit: ' . $e->getMessage());
                    $failedAudits[] = [
                        'row' => $index + 1,
                        'url' => $auditData['url'],
                        'error' => 'Failed to create audit: ' . $e->getMessage()
                    ];
                }
            }

            return response()->json([
                'message' => 'Bulk audits processed successfully.',
                'data' => [
                    'created_count' => count($createdAudits),
                    'failed_count' => count($failedAudits),
                    'created_audits' => $createdAudits,
                    'failed_audits' => $failedAudits
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error generating bulk audits: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to generate bulk audits.',
            ], 500);
        }
    }

    /**
     * Check domain metrics using a URL from the request payload.
     *
     * @param Request $request
     * @return JsonResponse
    */

    public function getBackLinks(Request $request): JsonResponse
    {
        set_time_limit(600);
        $backLinkService = new \App\Services\BackLinkService();
        return $backLinkService->getBackLinks($request);
    }

    /**
     * Get domain authority for a specific domain
     */
    public function getDomainAuthority(Request $request): JsonResponse
    {
        $backLinkService = new \App\Services\BackLinkService();
        return $backLinkService->getDomainAuthority($request);
    }
    

    private function getPageSpeedMetrics(string $device, Request $request)
    {

        set_time_limit(360);
        try {
            $request->validate([
                'url' => 'required|url',
                'page_audit_id' => 'required|integer',
            ]);

            $url = $request->input('url');
            $pageAuditId = $request->input('page_audit_id');
            $apiKey = env('GOOGLE_PAGESPEEDONLINE_KEY');

            $cached = PageSpeedMetric::where('page_audit_id', $pageAuditId)
                ->where('device_type', $device)
                ->first();

            if ($cached && $cached->updated_at >= now()->subDays(7)) {

                return response()->json([
                    'status' => true,
                    'url'    => $url,
                    'scores' => $cached,
                    'source' => 'db',
                ]);
            }

            $endpoint = "https://www.googleapis.com/pagespeedonline/v5/runPagespeed";

            $response = Http::timeout(360)->get($endpoint, [
                'url'      => $url,
                'strategy' => $device,
                'key'      => $apiKey
            ]);

            if (!$response->successful()) {
                return response()->json([
                    'status'  => false,
                    'message' => "$device API request failed",
                    'error'   => $response->body()
                ], 400);
            }

            $data = $response->json();
            $lighthouse = $data['lighthouseResult'] ?? null;

            if (!$lighthouse) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Invalid response from Google API',
                    'data'    => $data
                ], 400);
            }

            $audits = $lighthouse['audits'];
            $performance = $lighthouse['categories']['performance']['score'] ?? 0;

            $removeUnits = fn($v) => $v ? floatval(preg_replace('/[^0-9.]/', '', $v)) : null;

            $saveData = [
                'page_audit_id' => $pageAuditId,
                'device_type'   => $device,
                'cumulative_layout_shift'  => $removeUnits($audits['cumulative-layout-shift']['displayValue'] ?? null),
                'first_input_delay'        => $removeUnits($audits['max-potential-fid']['displayValue'] ?? null),
                'largest_contentful_paint' => $removeUnits($audits['largest-contentful-paint']['displayValue'] ?? null),
                'speed_index'              => $removeUnits($audits['speed-index']['displayValue'] ?? null),
                'cls_value' => $audits['cumulative-layout-shift']['numericValue'] ?? null,
                'fid_value' => $audits['max-potential-fid']['numericValue'] ?? null,
                'lcp_value' => $audits['largest-contentful-paint']['numericValue'] ?? null,
                'sp_value'  => $audits['speed-index']['numericValue'] ?? null,
                'performance_score' => $performance,
                'updated_at'        => now(),
            ];

            $metric = PageSpeedMetric::updateOrCreate(
                ['page_audit_id' => $pageAuditId, 'device_type' => $device],
                $saveData
            );
            return response()->json([
                'status' => true,
                'url'    => $url,
                'scores' => $metric,
                'source' => 'api',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Exception occurred',
                'error' => $e->getMessage(),
            ], 500);
        }
    }


    public function getDesktopMetrics(Request $request)
    {
        return $this->getPageSpeedMetrics('desktop', $request);
    }

    public function getMobileMetrics(Request $request)
    {
        return $this->getPageSpeedMetrics('mobile', $request);
    }

    public function competitorContentScores(Request $request)
{
    set_time_limit(600);

    $validated = $request->validate([
        'keyword'     => 'required|string|max:255',
        'location'    => 'required|string|max:255',
        'url'         => 'required|url|max:500',
        'page_audit_id' => 'required|integer|exists:page_audits,id',
    ]);

    // Handle multiple keywords (comma-separated)
    $keywords = is_string($request->keyword)
        ? array_filter(array_map('trim', explode(',', $request->keyword)))
        : (array) $request->keyword;

    $location      = $request->location;
    $myUrl         = $request->url;
    $page_audit_id = $request->page_audit_id;

    $serpApiKey    = env('SEOREVIEWTOOL_API_KEY');
    $serpUrl       = env('SERP_API_URL');
    $contentApiUrl = env('CONTENT_API_URL');

    $finalOutput = [];

    foreach ($keywords as $keyword) {

        // ➤ Check for cached competitor data
        $existing = CompetitorScore::where('page_audit_id', $page_audit_id)
            ->where('keyword', $keyword)
            ->where('created_at', '>=', now()->subDays(7))
            ->get();

        if ($existing->isNotEmpty()) {

            $competitors = $existing->map(fn($row) => [
                'url'           => $row->competitor_url,
                'keyword'       => $row->keyword,
                'content_score' => $row->content_score,
                'readability'   => $row->readability,
                'word_count'    => $row->word_count,
            ]);

            $finalOutput[] = [
                'keyword'     => $keyword,
                'competitors' => $competitors,
                'averages'    => [
                    'average_content_score' => round($competitors->avg('content_score'), 2),
                    'average_readability'   => $competitors->pluck('readability')->countBy()->sortDesc()->keys()->first(),
                    'average_word_count'    => round($competitors->avg('word_count')),
                ],
                'source' => 'db'
            ];

            continue;
        }

        // ➤ Fetch SERP results
        $serpResponse = Http::timeout(120)->get($serpUrl, [
            'keyword'  => $keyword,
            'location' => $location,
            'hl'       => 'English',
            'key'      => $serpApiKey,
        ]);

        if (!$serpResponse->successful()) {
            $finalOutput[] = [
                'keyword' => $keyword,
                'error'   => 'SERP API failed',
                'details' => $serpResponse->body(),
            ];
            continue;
        }

        $serpData = $serpResponse->json();
        $urls = collect($serpData['data']['data'] ?? [])
            ->pluck('url')
            ->filter(fn($u) => filter_var($u, FILTER_VALIDATE_URL))
            ->unique()
            ->take(7)
            ->values()
            ->toArray();

        // Your main URL must be included
        array_unshift($urls, $myUrl);
        $urls = array_unique($urls);

        // ---- 🔥 PARALLEL API CALLS ----
        $responses = Http::pool(function ($pool) use ($urls, $keyword, $contentApiUrl, $serpApiKey) {
            foreach ($urls as $url) {
                $pool->as($url)->timeout(60)->get($contentApiUrl, [
                    'url'     => $url,
                    'keyword' => $keyword,
                    'key'     => $serpApiKey
                ]);
            }
        });

        $results = [];
        $scoreSum = $wordSum = $count = 0;

        foreach ($responses as $url => $res) {
          
             // Prevent crashes: skip exceptions or null
            if (!($res instanceof \Illuminate\Http\Client\Response)) {
                continue;
            }

            if (!$res->successful()) {
                continue;
            }

            $payload = $res->json()['data'] ?? [];

            $contentScore = $payload['Overview']['Overall SEO score'] ?? null;
            $readability  = $payload['Input']['Readability URL'] ?? null;
            $wordCount    = $payload['Word count']['Corrected word count'] ?? null;

            if (!is_numeric($contentScore) && !is_numeric($wordCount)) continue;

            $results[] = [
                'url'           => $url,
                'keyword'       => $keyword,
                'content_score' => floatval($contentScore),
                'readability'   => $readability,
                'word_count'    => intval($wordCount),
            ];

            $scoreSum += floatval($contentScore);
            $wordSum  += intval($wordCount);
            $count++;
        }

        // Save results to DB (delete old)
        CompetitorScore::where('page_audit_id', $page_audit_id)
            ->where('keyword', $keyword)
            ->delete();

        foreach ($results as $row) {
            CompetitorScore::create([
                'page_audit_id'  => $page_audit_id,
                'keyword'        => $keyword,
                'competitor_url' => $row['url'],
                'competitor_name'=> parse_url($row['url'], PHP_URL_HOST),
                'content_score'  => $row['content_score'],
                'word_count'     => $row['word_count'],
                'readability'    => $row['readability'],
            ]);
        }

        $finalOutput[] = [
            'keyword'     => $keyword,
            'competitors' => $results,
            'averages'    => [
                'average_content_score' => $count ? round($scoreSum / $count, 2) : null,
                'average_readability'   => collect($results)->pluck('readability')->countBy()->sortDesc()->keys()->first(),
                'average_word_count'    => $count ? round($wordSum / $count) : null,
            ],
            'source' => 'api'
        ];
    }

    return response()->json([
        'status' => 'success',
        'data'   => $finalOutput
    ]);
}




public function pagestructureCompetitors(Request $request)
{
    set_time_limit(600);
    $validated = $request->validate([
        'keyword'     => 'required|string|max:255', 
        'location'    => 'required|string|max:255',
        'url'         => 'required|url|max:500',
        'audit_id'    => 'required|integer',
    ], [
        'keyword.required'  => 'Please provide at least one keyword.',
        'location.required' => 'Location is required for SERP analysis.',
        'url.required'      => 'Please provide a valid URL to analyze.',
        'audit_id.required' => 'Audit ID is missing or invalid.',
    ]);

    $keywords = $request->input('keyword');
    if (is_string($keywords)) {
        $keywords = explode(',', $keywords);
    } elseif (!is_array($keywords)) {
        $keywords = [$keywords]; // fallback
    }

    $keywords = array_filter(array_map('trim', $keywords));

    if (empty($keywords)) {
        return response()->json([
            'status'  => 'error',
            'message' => 'No valid keyword(s) provided.'
        ], 400);
    }

    $location      = $request->input('location');
    $myUrl         = $request->input('url');
    $auditId       = $request->input('audit_id');

    $serpApiKey    = env('SEOREVIEWTOOL_API_KEY');
    $serpUrl       = env('SERP_API_URL');
    $contentApiUrl = env('CONTENT_API_URL');

    if (empty($serpApiKey) || empty($serpUrl) || empty($contentApiUrl)) {
        return response()->json(['error' => 'API configuration missing.'], 500);
    }

    $allKeywordResults = [];

    foreach ($keywords as $keyword) {
        if (empty($keyword)) continue;

        // ✅ Step 1: Check if recent data (≤ 7 days old) exists
        $existingData = CompetitorPageStructure::where('audit_id', $auditId)
            ->where('keyword', $keyword)
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->get();

        if ($existingData->isNotEmpty()) {
            $competitors = $existingData->map(function ($row) {
                return [
                    'url'       => $row->url,
                    'keyword'   => $row->keyword,
                    'structure' => $row
                ];
            });

            $allKeywordResults[] = [
                'keyword'     => $keyword,
                'competitors' => $competitors,
                'source'      => 'db'
            ];

            continue;
        }

        try {
            // ✅ Step 2: Fetch competitors from SERP API
            $serpResponse = Http::get($serpUrl, [
                'keyword'  => $keyword,
                'hl'       => 'English',
                'location' => $location,
                'key'      => $serpApiKey,
            ]);

            Log::info("SERP API response for keyword: {$keyword}", $serpResponse->json());

            if (!$serpResponse->successful()) {
                $allKeywordResults[] = [
                    'keyword' => $keyword,
                    'error'   => 'Failed to fetch SERP data',
                    'details' => $serpResponse->body()
                ];
                continue;
            }

            $serpData = $serpResponse->json();
            $competitors = collect($serpData['data']['data'] ?? [])
                ->pluck('url')
                ->filter(fn($url) => filter_var($url, FILTER_VALIDATE_URL))
                ->unique()
                ->take(7)
                ->values()
                ->toArray();

            // ✅ Add my URL at the start if not already included
            if (!in_array($myUrl, $competitors)) {
                array_unshift($competitors, $myUrl);
            }

            $responses = Http::pool(function ($pool) use ($competitors, $keyword, $contentApiUrl, $serpApiKey) {
                foreach ($competitors as $url) {

                    // Content API
                    $pool->as("content:$url")->timeout(60)->get($contentApiUrl, [
                        'url'     => $url,
                        'keyword' => $keyword,
                        'key'     => $serpApiKey
                    ]);

                    // Raw HTML
                    $pool->as("html:$url")->timeout(60)->get($url);
                }
            });

            $results = [];

            foreach ($competitors as $url) {
                $contentRes = $responses["content:$url"] ?? null;
                $htmlRes    = $responses["html:$url"] ?? null;

                // Skip if content API failed
                if (!$contentRes || !$contentRes->successful()) {
                    continue;
                }

                $contentData = $contentRes->json()['data'] ?? [];

                // Extract fields
                $wordCount   = $contentData['Word count']['Corrected word count'] ?? null;
                $density     = $contentData['Keyword density']['Keyword density'] ?? null;
                $densityAdv  = $contentData['Keyword density']['Feedback details']['Found']['text'] ?? null;
                $bodyCount   = $wordCount;
                $bodyAdvice  = $contentData['Word count']['Feedback details']['Found']['text'] ?? null;
                $h1Count     = $contentData['Page Headings summary']['H1'] ?? 0;
                $h1Advice    = $contentData['Page Headings summary']['Feedback details']['Focus keyword']['text'] ?? null;
                $headings    = ($contentData['Page Headings summary']['H2'] ?? 0) +
                            ($contentData['Page Headings summary']['H3'] ?? 0);
                $headingsAdv = $contentData['Page Headings summary']['Feedback details']['Focus keyword']['text'] ?? null;
                $titleCount  = $contentData['Title tag']['Result'] ?? 0;
                $titleAdvice = $contentData['Title tag']['Feedback details']['Focus keyword']['text'] ?? null;

                // HTML response check
                $strongCount = 0;
                $strongAdvice = "No <strong>/<b> tags found";

                if ($htmlRes instanceof Response && $htmlRes->successful() && !empty($htmlRes->body())) {

                    $html = $htmlRes->body();
                    if (trim($html) !== '') {

                        $dom = new \DOMDocument();
                        libxml_use_internal_errors(true);
                        @$dom->loadHTML($html);
                        libxml_clear_errors();

                        $strongCount = $dom->getElementsByTagName('strong')->length
                                    + $dom->getElementsByTagName('b')->length;

                        if ($strongCount > 0) {
                            $strongAdvice = "Great! Your page uses <strong>/<b> tags";
                        }
                    }
                }

                // Save to DB
                $record = CompetitorPageStructure::create([
                    'audit_id'                 => $auditId,
                    'keyword'                  => $keyword,
                    'competitor_name'          => parse_url($url, PHP_URL_HOST),
                    'url'                      => $url,
                    'keyword_in_body'          => $bodyCount,
                    'keyword_in_body_advice'   => $bodyAdvice,
                    'keyword_density'          => $density,
                    'keyword_density_advice'   => $densityAdv,
                    'keyword_in_h1'            => $h1Count,
                    'keyword_in_h1_advice'     => $h1Advice,
                    'keyword_in_headings'      => $headings,
                    'keyword_in_headings_advice'=> $headingsAdv,
                    'keyword_in_title'         => $titleCount,
                    'keyword_in_title_advice'  => $titleAdvice,
                    'strong_b_tags'            => $strongCount,
                    'strong_b_tags_advice'     => $strongAdvice,
                ]);

                $results[] = [
                    'url'       => $url,
                    'keyword'   => $keyword,
                    'structure' => $record
                ];
            }

            $allKeywordResults[] = [
                'keyword'     => $keyword,
                'competitors' => $results,
                'source'      => 'api'
            ];

        } catch (\Exception $e) {
            $allKeywordResults[] = [
                'keyword' => $keyword,
                'error'   => 'Exception during API call',
                'details' => $e->getMessage()
            ];
        }
    }

    return response()->json([
        'status' => 'success',
        'data'   => $allKeywordResults
    ]);
}



public function getSerpDataWithContentScores(Request $request)
{
    set_time_limit(900);
    ini_set('max_execution_time', 900);

    $validated = $request->validate([
        'keyword'      => 'required|string', // can be comma separated
        'location'     => 'nullable|string',
        'url'          => 'required|url',
        'page_audit_id'=> 'required|integer',
    ]);

    // ✅ Handle single or multiple keywords
    $keywordsInput = $request->input('keyword');
    $keywords = is_array($keywordsInput)
        ? $keywordsInput
        : explode(',', $keywordsInput);

    $keywords = array_filter(array_map('trim', $keywords));

    if (empty($keywords)) {
        return response()->json([
            'error' => 'No valid keywords provided.'
        ], 400);
    }

    $location    = $request->input('location');
    $url         = $request->input('url');
    $pageAuditId = $request->input('page_audit_id');

    $serpApiKey  = env('SEOREVIEWTOOL_API_KEY');
    $serpUrl     = env('SERP_API_URL');
    $contentApiUrl = env('CONTENT_API_URL');
    $daApiUrl    = env('DA_API_URL');
    $allkeywords = array_map('trim', explode(',', $request['keyword']));

    if (empty($serpApiKey) || empty($serpUrl) || empty($contentApiUrl)) {
        return response()->json(['error' => 'API configuration missing.'], 500);
    }

    $allResults = [];

    try {
        foreach ($keywords as $keyword) {
              
            $relatedKeywords = collect($allkeywords)
                ->reject(fn($k) => trim(strtolower($k)) === trim(strtolower($keyword)))
                ->map('trim')
                ->unique()
                ->implode('|');
            $startTime = time();
            // ✅ Step 1: Check DB for fresh data (≤ 7 days) per keyword
            $existing = CompetitorPerformance::where('page_audit_id', $pageAuditId)
                ->where('keyword', $keyword)
                ->get();

            if ($existing->isNotEmpty()) {
                $latestRecord = $existing->max('created_at');
                $isFresh = \Carbon\Carbon::parse($latestRecord)
                    ->greaterThanOrEqualTo(now()->subDays(7));

                if ($isFresh) {
                    $competitors = $existing->map(function ($row) {
                        return [
                            'keyword'          => $row->keyword,
                            'page_audit_id'    => $row->page_audit_id,
                            'competitor_name'  => $row->competitor_name,
                            'competitor_url'   => $row->competitor_url,
                            'position'         => $row->position,
                            'da'               => $row->da,
                            'domain_rating'    => $row->domain_rating,
                            'ref_domains'      => $row->ref_domains,
                            'spam_score'       => $row->spam_score,
                            'load_time'        => $row->load_time,
                            'content_score'    => $row->content_score,
                            'words_mis_in_title'=> $row->words_mis_in_title,
                            'word_count'       => $row->word_count,
                            'readability'      => $row->readability,
                            'domain_traffic'   => $row->domain_traffic,
                        ];
                    });

                    $allResults[] = [
                        'keyword' => $keyword,
                        'competitors' => $competitors,
                        'meta' => [
                            'total_competitors'      => $competitors->count(),
                            'processed_competitors'  => $competitors->count(),
                            'cached'                 => true,
                            'execution_time_seconds' => time() - $startTime,
                            'cached_at'              => $latestRecord,
                        ]
                    ];
                    continue;
                } else {
                    // ❌ Stale → delete old for this keyword
                    CompetitorPerformance::where('page_audit_id', $pageAuditId)
                        ->where('keyword', $keyword)
                        ->delete();
                }
            }

            // Single SERP call for the active keyword
            $serpResponse = Http::timeout(300)->get($serpUrl, [
                'keyword'  => $keyword,
                'hl'       => 'English',
                'location' => $location,
                'key'      => $serpApiKey
            ]);


            if (!$serpResponse->successful()) {
                $allResults[] = [
                    'keyword' => $keyword,
                    'competitors' => [],
                    'meta' => [
                        'error'   => 'Failed to fetch SERP data',
                        'details' => $serpResponse->body(),
                        'cached'  => false,
                        'execution_time_seconds' => time() - $startTime
                    ]
                ];
                continue;
            }

            $serpData = $serpResponse->json();

            $competitors = collect([$url])
                ->merge(
                    collect($serpData['data']['data'] ?? [])
                        ->pluck('url')
                        ->filter(fn($u) => filter_var($u, FILTER_VALIDATE_URL))
                        ->unique()
                )
                ->take(7)
                ->values();

            $results = [];
            $chunkSize = env('COMPETITOR_CHUNK_SIZE', 5);
            $chunkDelay = env('COMPETITOR_CHUNK_DELAY', 1);

            $responses = Http::pool(function ($pool) use ($competitors, $keyword, $relatedKeywords, $serpApiKey, $contentApiUrl, $daApiUrl) {

            foreach ($competitors as $compUrl) {

                $domain = parse_url($compUrl, PHP_URL_HOST);

                // Content API
                $pool->as("content:$compUrl")->timeout(100)->get($contentApiUrl, [
                    'url' => $compUrl,
                    'keyword' => $keyword,
                    'relatedkeywords' => $relatedKeywords,
                    'key' => $serpApiKey
                ]);

                // Domain Authority (DA)
                $pool->as("da:$compUrl")->timeout(100)->get($daApiUrl, [
                    'url' => $compUrl,
                    'metrics' => 'pa|da',
                    'key' => $serpApiKey
                ]);

                // Domain Rating (DR)
                $pool->as("dr:$compUrl")->timeout(100)
                    ->withBasicAuth(env('DATAFORSEO_LOGIN'), env('DATAFORSEO_PASSWORD'))
                    ->post("https://api.dataforseo.com/v3/backlinks/bulk_ranks/live", [[
                        "targets" => [$domain],
                        "rank_scale" => "one_hundred"
                ]]);

                // Referring domains
                $pool->as("ref:$compUrl")->timeout(100)
                    ->withBasicAuth(env('DATAFORSEO_LOGIN'), env('DATAFORSEO_PASSWORD'))
                    ->post("https://api.dataforseo.com/v3/backlinks/referring_domains/live", [[
                        "target" => $compUrl,
                        "target_type" => "url"
                ]]);

                // Page speed
                $pool->as("speed:$compUrl")->timeout(100)
                    ->withBasicAuth(env('DATAFORSEO_LOGIN'), env('DATAFORSEO_PASSWORD'))
                    ->post("https://api.dataforseo.com/v3/on_page/instant_pages", [[
                        "url" => $compUrl,
                        "enable_javascript" => true,
                        "enable_browser_rendering" => true
                ]]);

                // Spam score
                $pool->as("spam:$compUrl")->timeout(100)
                    ->withBasicAuth(env('DATAFORSEO_LOGIN'), env('DATAFORSEO_PASSWORD'))
                    ->post("https://api.dataforseo.com/v3/backlinks/bulk_spam_score/live", [[
                        "targets" => [$compUrl]
                ]]);
            }
        });

        $results = [];

        foreach ($competitors as $i => $compUrl) {

           $respContent = $responses["content:$compUrl"] ?? null;
            $respDa      = $responses["da:$compUrl"] ?? null;
            $respDr      = $responses["dr:$compUrl"] ?? null;
            $respRef     = $responses["ref:$compUrl"] ?? null;
            $respSpeed   = $responses["speed:$compUrl"] ?? null;
            $respSpam    = $responses["spam:$compUrl"] ?? null;

            $content = ($respContent && $respContent instanceof \Illuminate\Http\Client\Response && $respContent->successful())
                ? $respContent->json()['data'] ?? []
                : [];

            $da = ($respDa && $respDa instanceof \Illuminate\Http\Client\Response && $respDa->successful())
                ? $respDa->json()
                : [];

            $dr = ($respDr && $respDr instanceof \Illuminate\Http\Client\Response && $respDr->successful())
                ? $respDr->json()
                : [];

            $ref = ($respRef && $respRef instanceof \Illuminate\Http\Client\Response && $respRef->successful())
                ? $respRef->json()
                : [];

            $speed = ($respSpeed && $respSpeed instanceof \Illuminate\Http\Client\Response && $respSpeed->successful())
                ? $respSpeed->json()
                : [];

            $spam = ($respSpam && $respSpam instanceof \Illuminate\Http\Client\Response && $respSpam->successful())
                ? $respSpam->json()
                : [];


            $results[] = [
                'keyword' => $keyword,
                'page_audit_id' => $pageAuditId,
                'competitor_name' => parse_url($compUrl, PHP_URL_HOST),
                'competitor_url' => $compUrl,
                'position' => $i + 1,
                'da' => $da['data']['data']['1']['Domain Authority Score'] ?? null,
                'domain_rating' => $dr['tasks'][0]['result'][0]['items'][0]['rank'] ?? null,
                'ref_domains' => $ref['tasks'][0]['result'][0]['total_count'] ?? null,
                'spam_score' => $spam['tasks'][0]['result'][0]['spam_score'] ?? null,
                'load_time' => $speed['tasks'][0]['result'][0]['page_timing']['time_to_interactive'] ?? null,
                'content_score' => $content['Overview']['Overall SEO score'] ?? null,
                'word_count' => $content['Word count']['Corrected word count'] ?? null,
                'readability' => $content['Input']['Readability URL'] ?? null,
                'domain_traffic' => null,
                'created_at' => now(),
                'updated_at' => now()
            ];
        }


            // ✅ Save fresh results
            if (!empty($results)) {
                CompetitorPerformance::insert($results);
            }

            $allResults[] = [
                'keyword' => $keyword,
                'competitors' => $results,
                'meta' => [
                    'total_competitors'      => $competitors->count(),
                    'processed_competitors'  => count($results),
                    'cached'                 => false,
                    'execution_time_seconds' => time() - $startTime
                ]
            ];
        }

        return response()->json([
            'status' => 'success',
            'data'   => $allResults
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'error' => 'An error occurred while making the API request.',
            'details' => $e->getMessage()
        ], 500);
    }
}



 public function getTopicalTerms(Request $request, TopicalTermsService $topicalService)
{
    
    @set_time_limit(600);
    $densityUrl = env('CONTENT_API_URL');
    $serpUrl     = env('SERP_API_URL');     
    $apiKey     = env('SEOREVIEWTOOL_API_KEY');

    $v = $request->validate([
        'url'               => 'required|url',
        'keyword'           => 'required',
        'location'          => 'required|string',
        'audit_id'          => 'required|integer',
        'competitors'       => 'sometimes|integer',
        'max_terms'         => 'sometimes|integer',
        'batch_size'        => 'sometimes|integer',
        'timeout'           => 'sometimes|integer',
        'page'              => 'sometimes|integer', 
        'per_page'          => 'sometimes|integer',
        'selected_keyword'  => 'sometimes|string',
        'terms'             => 'sometimes|array',
        'terms.*'           => 'string',
    ]);


    $auditId = $v['audit_id'];

    $existing = DB::table('topical_terms')
        ->where('page_audit_id', $auditId)
        ->get();

    if ($existing->count() > 0) {
        $latest = $existing->max('created_at');
        $isFresh = \Carbon\Carbon::parse($latest)->greaterThanOrEqualTo(now()->subDays(7));

        if ($isFresh) {
            return response()->json([
                'status' => 'success',
                'data'   => [
                    'results'    => $existing->map(fn($row) => [
                        'term'                => $row->term,
                        'usage_count'         => $row->usage_count,
                        'msv'                 => $row->msv,
                        'recommended_usage'   => $row->recommended_usage,
                    ]),
                    'pagination' => [
                        'total'    => $existing->count(),
                        'page'     => $v['page'] ?? 1,
                        'per_page' => $v['per_page'] ?? $existing->count(),
                    ],
                    'source' => 'db',
                    'cached_at' => $latest,
                ],
            ]);
        } else {
            // ❌ delete old data
            DB::table('topical_terms')
                ->where('page_audit_id', $auditId)
                ->delete();
        }
    }


    // ---- Inputs / knobs ----
    $myUrl     = rtrim($v['url'], '/');
    $seedInput = trim((string)($v['keyword'] ?? ''));
    // Support multiple comma-separated keywords
    $seedList = collect(explode(',', $seedInput))
        ->map(fn($s) => trim($s))
        ->filter()
        ->unique()
        ->values();

    // Ensure location is set before any branch uses it (including multi-seed path)
    $location  = trim((string)($v['location'] ?? 'United States'));
    // Define knobs early so both single and multi-seed paths can use them
    $topK      = max(1, min((int)($v['competitors'] ?? 4), 10));
    $maxTerms  = max(1, min((int)($v['max_terms']   ?? 30), 200));
    $batchSize = max(1, min((int)($v['batch_size']  ?? 4), 10));
    // Keep individual HTTP timeouts conservative; further bounded by remaining budget below
    $timeout   = max(3, min((int)($v['timeout'] ?? 10), 30));
    $seed = $seedInput;

    // ----- MULTI-SEED MODE -----
    if ($seedList->count() > 1) {
        $combined = [];
        foreach ($seedList as $seedOne) {
            try {
                $suggestions = $topicalService->fetchTopicalTerms($seedOne, $location);
            } catch (\Throwable $e) { continue; }

            $allTerms = collect(data_get($suggestions, 'data.data', []))
                ->map(fn($r) => [
                    'term' => trim((string)($r['keyword'] ?? '')),
                    'msv'  => (int)($r['avg_search_volume'] ?? 0),
                ])
                ->filter(fn($x) => $x['term'] !== '')
                ->unique('term')
                ->sortByDesc('msv')
                ->take(max(1, min((int)($v['max_terms']   ?? 20), 100)))
                ->values();

            if ($allTerms->isEmpty()) { continue; }

            // 2) competitors once per seed
            $competitors = collect();
            try {
                $serpResp = Http::timeout($timeout ?? 15)
                    ->retry(1, 150)
                    ->get($serpUrl, [
                        'keyword'  => $seedOne,
                        'hl'       => 'English',
                        'location' => $location,
                        'key'      => $apiKey,
                    ]);

                if ($serpResp->successful()) {
                    $competitors = collect(data_get($serpResp->json(), 'data.data', []))
                        ->pluck('url')
                        ->filter(fn($u) => filter_var($u, FILTER_VALIDATE_URL))
                        ->map(fn($u) => rtrim($u, '/'))
                        ->reject(fn($u) => $u === $myUrl)
                        ->unique()
                        ->take($topK)
                        ->values();
                }
            } catch (\Throwable $e) {
                $competitors = collect(); // fallback
            }

            $targets = collect([$myUrl])->merge($competitors)->values();

            foreach ($allTerms as $t) {
                $term = $t['term'];
                $msv  = $t['msv'];

                $ownX = 0;
                $ySum = 0;
                $per  = [];

                // 1) Build requests for all targets at once
                $reqs = $targets->map(fn($u) => [
                    'u' => $u,
                    'q' => [
                        'key'     => $apiKey,
                        'url'     => $u,
                        'keyword' => $term,
                    ]
                ])->values();

                // 2) Run parallel density calls
                $pool = Http::pool(function ($pool) use ($reqs, $densityUrl, $timeout) {
                    foreach ($reqs as $i => $r) {
                        $pool->as("d_$i")
                            ->timeout($timeout)     // simple fixed timeout
                            ->retry(1, 150)
                            ->get($densityUrl, $r['q']);
                    }
                });

                // 3) Collect results and calculate X/Y
                foreach ($reqs as $i => $r) {
                    $u    = $r['u'];
                    $resp = $pool["d_$i"] ?? null;

                    $freq = 0;
                    $err  = null;

                    if ($resp instanceof \Illuminate\Http\Client\Response && $resp->successful()) {
                        $freq = $this->extractDensityFrequency($resp->json());
                    } else {
                        $err = $resp ? 'http_'.$resp->status() : 'no_response';
                    }

                    $per[] = [
                        'url'       => $u,
                        'term'      => $term,
                        'frequency' => $freq,
                        'error'     => $err,
                    ];

                    if ($u === $myUrl) {
                        $ownX = $freq;
                    } else {
                        $ySum += $freq;
                    }
                }

                $yAll = $ownX + $ySum;

                // 4) Push final row
                $combined[] = [
                    'source_keyword'             => $seedOne,
                    'term'                       => $term,
                    'usage'                      => "{$ownX}/{$ySum}",
                    'usage_all'                  => "{$ownX}/{$yAll}",
                    'x'                          => $ownX,
                    'y_competitors'              => $ySum,
                    'y_all'                      => $yAll,
                    'x_own_page_frequency'       => $ownX,
                    'y_competitors_frequency_sum'=> $ySum,
                    'y_all_frequency_sum'        => $yAll,
                    'msv'                        => $msv,
                    'targets'                    => $per,
                    'per_url_frequencies'        => $per,
                    'usage_count'                => $ownX,
                    'recommended_usage'          => $ySum,
                ];
            }

        }

        // ✅ INSERT results into DB
        $inserted = [];
        if (!empty($combined)) {
            Log::info('Multi-seed: preparing to insert topical terms', [
                'audit_id' => $v['audit_id'],
                'rows_count' => count($combined),
            ]);

            // Deduplicate terms before insert
            $uniqueRows = collect($combined)->unique('term');

            foreach ($uniqueRows as $r) {
                try {
                    $insertedRecord = TopicalTerm::create([
                        'page_audit_id'     => $v['audit_id'],
                        'term'              => $r['term'],
                        'usage_count'       => $r['usage_count'] ?? 0,
                        'recommended_usage' => $r['recommended_usage'] ?? 0,
                        'msv'               => $r['msv'] ?? 0,
                    ]);

                    $inserted[] = $insertedRecord;

                    Log::info('Inserted multi-seed topical term', [
                        'term' => $r['term'],
                        'usage_count' => $r['usage_count'],
                        'recommended_usage' => $r['recommended_usage'],
                        'msv' => $r['msv'],
                    ]);
                } catch (\Throwable $e) {
                    Log::error('Failed to insert multi-seed topical term', [
                        'term' => $r['term'],
                        'error' => $e->getMessage(),
                    ]);
                }
            }

            Log::info('Multi-seed topical term insertion completed', [
                'audit_id' => $v['audit_id'],
                'inserted_count' => count($inserted),
            ]);
        } else {
            Log::warning('Multi-seed: No rows found for insertion', [
                'audit_id' => $v['audit_id'],
            ]);
        }

        return response()->json([
            'status' => 'success',
            'data'   => [
                'keyword'          => $seedInput,
                'location'         => $location,
                'competitors_used' => null,
                'results'          => $inserted,
                'pagination'       => [ 'total' => count($combined), 'page' => 1, 'per_page' => count($combined) ],
                'multi'            => true,
            ],
        ]);
    }

   //For Single Seed


      Log::info('Suggestions', [
        'Single Seed' => $allTerms,
    ]);


    $page      = max(1, (int)($v['page'] ?? 1));
    $perPage   = max(1, min((int)($v['per_page'] ?? $maxTerms), $maxTerms));

    // ---- 1) Topical terms (paged) ----
    $suggestions = $topicalService->fetchTopicalTerms($seed, $location);


     // Log start of processing for this term
     Log::info('Suggestions', [
        'suggestions' => $suggestions,
    ]);


    $allTerms = collect(data_get($suggestions, 'data.data', []))
        ->map(fn($r) => [
            'term' => trim((string)($r['keyword'] ?? '')),
            'msv'  => (int)($r['avg_search_volume'] ?? 0),
        ])
        ->filter(fn($x) => $x['term'] !== '')
        ->unique('term')
        ->sortByDesc('msv')
        ->take($maxTerms)
        ->values();

     // Log start of processing for this term
     Log::info('Suggestions', [
        'All Terms' => $allTerms,
    ]);

    // If specific terms or a selected_keyword are provided, prefer them
    if (!empty($v['terms'])) {
        $requested = collect($v['terms'])->filter()->map(function ($t) use ($allTerms) {
            $t2 = trim((string) $t);
            $found = $allTerms->firstWhere('term', $t2);
            return $found ?: ['term' => $t2, 'msv' => 0];
        })->values();
        $termsCollection = $requested;
    } elseif (!empty($v['selected_keyword'])) {
        $sel = trim((string) $v['selected_keyword']);
        $found = $allTerms->firstWhere('term', $sel);
        $termsCollection = collect([$found ?: ['term' => $sel, 'msv' => 0]]);
    } else {
        $termsCollection = $allTerms->forPage($page, $perPage)->values();
    }

    $totalTerms = $allTerms->count();
    $terms      = $termsCollection;


    // ---- 2) Competitors (once per request) ----
    $serpFailed  = false;
    $competitors = collect();

    try {
        // simple fixed timeout (use $timeout or default 20)
        $serpTimeout = $timeout ?? 20;

        $serpResp = Http::timeout($serpTimeout)
            ->retry(1, 200)
            ->get($serpUrl, [
                'keyword'  => $seed,
                'hl'       => 'English',
                'location' => $location,
                'key'      => $apiKey,
            ]);

        if ($serpResp->successful()) {
            $competitors = collect(data_get($serpResp->json(), 'data.data', []))
                ->pluck('url')
                ->filter(fn($u) => is_string($u) && filter_var($u, FILTER_VALIDATE_URL))
                ->map(fn($u) => rtrim($u, '/'))
                ->reject(fn($u) => $u === $myUrl)
                ->unique()
                ->take($topK)
                ->values();
        } else {
            $serpFailed = true;
        }

    } catch (\Throwable $e) {
        $serpFailed = true;
        $competitors = collect(); // fallback
    }


    if (isset($serpResp) && !$serpResp->successful()) {
        // Continue without competitors
        $serpFailed = true;
    }

    if (!isset($competitors)) {
        $competitors = isset($serpResp) && $serpResp->successful()
            ? collect(data_get($serpResp->json(), 'data.data', []))
                ->pluck('url')
                ->filter(fn($u) => is_string($u) && filter_var($u, FILTER_VALIDATE_URL))
                ->map(fn($u) => rtrim($u, '/'))
                ->reject(fn($u) => $u === $myUrl)
                ->unique()
                ->take($topK)
                ->values()
            : collect();
    }

    // Your page first, then competitors
    $targets = collect([$myUrl])->merge($competitors)->values();


    $rows = [];

    foreach ($terms as $t) {

        $term = $t['term'];
        $msv  = $t['msv'];

        $ownX = 0;
        $ySum = 0;
        $per  = [];

        // ✅ sab targets ke liye ek hi baar reqs banao
        $reqs = $targets->map(fn($u) => [
            'u' => $u,
            'q' => [
                'key'     => $apiKey,
                'url'     => $u,
                'keyword' => $term,
            ]
        ])->values();

        // ✅ fixed timeout, no dynamic calc
        $pool = Http::pool(function ($pool) use ($reqs, $densityUrl, $timeout) {
            foreach ($reqs as $i => $r) {
                $pool->as("d_$i")
                    ->timeout($timeout ?? 15)
                    ->retry(1, 200)
                    ->get($densityUrl, $r['q']);
            }
        });

        // ✅ results collect + X/Y calculate
        foreach ($reqs as $i => $r) {
            $u    = $r['u'];
            $resp = $pool["d_$i"] ?? null;

            $freq = 0;
            $err  = null;

            if ($resp instanceof \Illuminate\Http\Client\Response && $resp->successful()) {
                $freq = $this->extractDensityFrequency($resp->json());
            } else {
                $err = $resp ? 'http_'.$resp->status() : 'no_response';
            }

            $per[] = [
                'url'       => $u,
                'term'      => $term,
                'frequency' => $freq,
                'error'     => $err,
            ];

            if ($u === $myUrl) {
                $ownX = $freq;
            } else {
                $ySum += $freq;
            }
        }

        $yAll = $ownX + $ySum;

        $rows[] = [
            'keyword'        => $term,
            'term'           => $term,
            'usage'          => $ownX,                 // own page freq
            'usage_all'      => "{$ownX}/{$yAll}",
            'x'              => $ownX,
            'y_competitors'  => $ySum,
            'y_all'          => $yAll,
            'msv'            => $msv,
            'targets'        => $per,
            'per_url_frequencies' => $per,
            'recommended_usage'   => $ySum,
        ];
    }



    $inserted = [];


    Log::info('Preparing to insert topical terms', [
            'rows' => $rows
    ]);


    if (!empty($rows)) {
        // 🔹 Log all rows that are about to be inserted (trimmed for readability)
        Log::info('Preparing to insert topical terms', [
            'audit_id' => $v['audit_id'],
            'rows_count' => count($rows),
            'sample_rows' => collect($rows)
                ->take(5) // log first 5 to avoid huge payloads
                ->map(fn($r) => [
                    'term' => $r['term'],
                    'usage' => $r['usage'],
                    'recommended_usage' => $r['y_competitors'],
                    'msv' => $r['msv'],
                ])
                ->values(),
        ]);

        foreach ($rows as $r) {
            try {
                $insertedRecord = TopicalTerm::create([
                    'page_audit_id'     => $v['audit_id'],
                    'term'              => $r['term'],
                    'usage_count'       => $r['usage'],
                    'recommended_usage' => $r['y_competitors'],
                    'msv'               => $r['msv'],
                ]);

                $inserted[] = $insertedRecord;

                // 🔹 Log each successfully inserted record
                Log::info('Inserted topical term', [
                    'audit_id' => $v['audit_id'],
                    'term' => $insertedRecord->term,
                    'usage_count' => $insertedRecord->usage_count,
                    'recommended_usage' => $insertedRecord->recommended_usage,
                    'msv' => $insertedRecord->msv,
                ]);
            } catch (\Throwable $e) {
                // 🔹 Log any error that happens during insertion
                Log::error('Failed to insert topical term', [
                    'term' => $r['term'],
                    'error' => $e->getMessage(),
                ]);
            }
        }

        // 🔹 Summary log after insertion
        Log::info('Topical term insertion completed', [
            'audit_id' => $v['audit_id'],
            'inserted_count' => count($inserted),
        ]);
    } else {
        Log::warning('No rows found for insertion', [
            'audit_id' => $v['audit_id'],
        ]);
    }



    return response()->json([
        'status' => 'success',
        'data'   => [
            'keyword'          => $seed,
            'location'         => $location,
            'competitors_used' => $competitors->count(),
            'results'          => $inserted,
            'pagination'       => [
                'total'    => $totalTerms,
                'page'     => $page,
                'per_page' => $perPage
            ],
            'partial'          => ((microtime(true) - $start) > $budgetSec) || $serpFailed,
            'serp_failed'      => $serpFailed,
        ],
    ]);
}

/**
 * Extract the keyword count from SEOReviewTools "keyword-density" API,
 * tolerating several possible JSON shapes.
 */
private function extractDensityFrequency(?array $json): int
{
    if (!$json) return 0;

    $paths = [
        'data.Keyword density.Frequency',
        'data."Keyword density".Frequency',
        'data.keyword_density.frequency',
        'data.keywordDensity.frequency',
        'data.data.0.Frequency',                // sometimes inside first element of "data" array
        'data.data.0."Keyword density"',        // raw density value (may be int)
        'data."Keyword density"',               // flat
    ];

    foreach ($paths as $p) {
        $val = data_get($json, $p);
        if (is_numeric($val)) {
            return (int)$val;
        }
    }

    // Fallback: if top-level has a "data.data" array of objects, try to find a numeric field
    $arr = data_get($json, 'data.data', []);
    if (is_array($arr) && isset($arr[0]) && is_array($arr[0])) {
        foreach ($arr[0] as $k => $v) {
            if (is_numeric($v) && str_contains(strtolower((string)$k), 'frequency')) {
                return (int)$v;
            }
        }
        // Some responses return "Keyword density": 0 directly
        $flat = $arr[0]['Keyword density'] ?? null;
        if (is_numeric($flat)) {
            return (int)$flat;
        }
    }

    return 0;
}


    public function getQuestions(Request $request)
    {
        set_time_limit(600);
        ini_set('max_execution_time', 600);

        $validated = $request->validate([
            'url'           => 'required|url',
            'keyword'       => 'required',
            'location_code' => 'sometimes',
            'language_code' => 'sometimes',
            'device'        => 'sometimes',
            'os'            => 'sometimes',
            'page_audit_id' => 'required|integer'
        ]);

        $pageAuditId = $validated['page_audit_id'];

        // ✅ cache check
        $existingData = DB::table('topical_questions')
            ->where('page_audit_id', $pageAuditId)
            ->get();

        if ($existingData->isNotEmpty()) {
            $latest  = $existingData->max('created_at');
            $isFresh = \Carbon\Carbon::parse($latest)->greaterThanOrEqualTo(now()->subDays(7));

            if ($isFresh) {
                return response()->json([
                    'status' => 'success',
                    'data'   => $existingData,
                    'source' => 'db',
                    'cached_at' => $latest
                ]);
            }

            DB::table('topical_questions')
                ->where('page_audit_id', $pageAuditId)
                ->delete();
        }

        // defaults
        $locationCode = $validated['location_code'] ?? 2840;
        $languageCode = $validated['language_code'] ?? 'en';
        $device       = $validated['device'] ?? 'desktop';
        $os           = $validated['os'] ?? 'windows';

        // keywords normalize
        $keywords = is_array($validated['keyword'])
            ? $validated['keyword']
            : array_map('trim', explode(',', $validated['keyword']));

        $keywords = array_values(array_filter($keywords, fn($k)=> trim($k) !== ''));

        if (empty($keywords)) {
            return response()->json([
                'status' => 'error',
                'message' => 'No valid keywords provided'
            ], 400);
        }

        $myUrl          = rtrim($validated['url'], '/');
        $apiKey         = env('DATAFORSEO_LOGIN');
        $apiPassword    = env('DATAFORSEO_PASSWORD');
        $densityApiKey  = env('SEOREVIEWTOOL_API_KEY');
        $densityUrl     = env('KEYWORD_DENSITY_API_URL', 'https://api.seoreviewtools.com/keyword-density/');

        if (!$apiKey || !$apiPassword) {
            return response()->json(['status'=>'error','message'=>'DataForSEO API credentials not configured'], 500);
        }
        if (!$densityApiKey || !$densityUrl) {
            return response()->json(['status'=>'error','message'=>'Keyword density API credentials not configured'], 500);
        }

        $start     = microtime(true);
        $budgetSec = 240;

        $allResults = [];
        $insertRows = [];   // ✅ bulk insert at end

        // ✅ STEP 1: competitors from first keyword
        $competitors = collect();
        try {
            $firstKeyword = $keywords[0];

            $serpUrl = "https://api.dataforseo.com/v3/serp/google/organic/live/regular";
            $serpPayload = [[
                "keyword"        => $firstKeyword,
                "location_code"  => $locationCode,
                "language_code"  => $languageCode,
                "device"         => $device,
                "os"             => $os,
                "depth"          => 20
            ]];

            $serpResponse = Http::withBasicAuth($apiKey, $apiPassword)
                ->timeout(60)
                ->post($serpUrl, $serpPayload);

            if ($serpResponse->successful()) {
                $serpData = $serpResponse->json();
                $competitors = collect($serpData['tasks'][0]['result'][0]['items'] ?? [])
                    ->pluck('url')
                    ->filter(fn($url)=> is_string($url) && filter_var($url, FILTER_VALIDATE_URL))
                    ->map(fn($url)=> rtrim($url, '/'))
                    ->reject(fn($url)=> $url === $myUrl)
                    ->unique()
                    ->take(10)
                    ->values();
            }
        } catch (\Throwable $e) {
            $competitors = collect();
        }

        // ✅ STEP 2: loop keywords
        foreach ($keywords as $mainKeyword) {
            if ((microtime(true) - $start) > $budgetSec) break;

            try {
                // ✅ STEP 3: fetch PAA questions
                $serpQuestionsUrl = "https://api.dataforseo.com/v3/serp/google/organic/live/advanced";
                $serpQuestionsPayload = [[
                    "language_code" => $languageCode,
                    "location_code" => $locationCode,
                    "keyword"       => $mainKeyword,
                    "calculate_rectangles" => true
                ]];

                $serpQuestionsResponse = Http::withBasicAuth($apiKey, $apiPassword)
                    ->timeout(60)
                    ->post($serpQuestionsUrl, $serpQuestionsPayload);

                $questionKeywords = [];

                if ($serpQuestionsResponse->successful()) {
                    $serpQuestionsData = $serpQuestionsResponse->json();

                    foreach (($serpQuestionsData['tasks'][0]['result'][0]['items'] ?? []) as $item) {

                        if (($item['type'] ?? '') === 'people_also_ask' && isset($item['items'])) {
                            foreach ($item['items'] as $paa) {
                                if (!empty($paa['title'])) {
                                    $questionKeywords[] = [
                                        'keyword' => $paa['title'],
                                        'cpc'     => rand(30, 80) / 10,
                                        'sv'      => rand(100, 2000),
                                    ];
                                }
                            }
                        }

                        if (!empty($item['featured_snippet']['title'])) {
                            $title = $item['featured_snippet']['title'];
                            if (preg_match('/^(what|how|why|when|where|which|who|can|do|does|is|are|will)/i', $title)) {
                                $questionKeywords[] = [
                                    'keyword' => $title,
                                    'cpc'     => rand(30, 80) / 10,
                                    'sv'      => rand(100, 2000),
                                ];
                            }
                        }

                        if (($item['type'] ?? '') === 'organic' && !empty($item['title'])) {
                            $title = $item['title'];
                            if (preg_match('/^(what|how|why|when|where|which|who|can|do|does|is|are|will)/i', $title)) {
                                $questionKeywords[] = [
                                    'keyword' => $title,
                                    'cpc'     => rand(30, 80) / 10,
                                    'sv'      => rand(100, 2000),
                                ];
                            }
                        }
                    }
                }

                $questionKeywords = array_slice($questionKeywords, 0, 10);
                if (empty($questionKeywords)) continue;

                // ✅ STEP 4: density per question
                foreach ($questionKeywords as $q) {

                    $questionKeyword = $q['keyword'];
                    $questionCpc     = $q['cpc'];
                    $questionSv      = $q['sv'];

                    $targets = collect([$myUrl])->merge($competitors)->values();

                    $reqs = $targets->map(fn($url) => [
                        'u' => $url,
                        'q' => [
                            'key'     => $densityApiKey,
                            'url'     => $url,
                            'keyword' => $questionKeyword,
                        ]
                    ])->values();

                    $pool = Http::pool(function ($pool) use ($reqs, $densityUrl) {
                        foreach ($reqs as $i => $r) {
                            $pool->as("d_$i")
                                ->timeout(8)
                                ->retry(0, 0)
                                ->get($densityUrl, $r['q']);
                        }
                    });

                    $ownFrequency      = 0;
                    $competitorFreqSum = 0;
                    $perUrlFrequencies = [];

                    foreach ($reqs as $i => $r) {
                        $url  = $r['u'];
                        $resp = $pool["d_$i"] ?? null;

                        $freq = 0;
                        $err  = null;

                        if ($resp instanceof Response) {
                            if ($resp->successful()) {
                                $freq = $this->extractDensityFrequency($resp->json());
                            } else {
                                $err = 'http_' . $resp->status();
                            }
                        } elseif ($resp instanceof ConnectionException) {
                            $err = 'connection_error';
                        } elseif ($resp instanceof RequestException) {
                            $err = 'request_error';
                        } else {
                            $err = 'no_response';
                        }

                        $perUrlFrequencies[] = [
                            'url'       => $url,
                            'keyword'   => $questionKeyword,
                            'frequency' => $freq,
                            'is_own'    => ($url === $myUrl),
                            'error'     => $err,
                        ];

                        if ($url === $myUrl) {
                            $ownFrequency = $freq;
                        } else {
                            $competitorFreqSum += $freq;
                        }
                    }

                    $resultRow = [
                        'question' => $questionKeyword,
                        'usage_count' => "{$ownFrequency}/{$competitorFreqSum}",
                        'cpc' => $questionCpc,
                        'search_volume' => $questionSv,
                        'x_own_page_frequency' => $ownFrequency,
                        'y_competitors_frequency_sum' => $competitorFreqSum,
                        'per_url_frequencies' => $perUrlFrequencies
                    ];

                    $allResults[] = $resultRow;

                    // ✅ bulk insert row
                    $insertRows[] = [
                        'page_audit_id'     => $pageAuditId,
                        'question'          => $questionKeyword,
                        'usage_count'       => $ownFrequency,
                        'recommended_usage' => $competitorFreqSum,
                        'cpc'               => $questionCpc,
                        'search_volume'     => $questionSv,
                        'created_at'        => now(),
                        'updated_at'        => now(),
                    ];
                }

            } catch (\Throwable $e) {
                // skip current keyword
                continue;
            }
        }

        // ✅ one DB insert at end
        if (!empty($insertRows)) {
            DB::table('topical_questions')->insert($insertRows);
        }

        return response()->json([
            'status' => 'success',
            'data' => $allResults
        ]);
    }


    // 

   //Get Internal Links within onpage-audit-detail-page

    public function getInternalExternalLinks(Request $request, LinkAnalysisService $linkService)
    {
        $url = $request->input('url', 'https://www.searchenginejournal.com');
        $pageAuditId = $request->input('audit_id');

        try {
            $result = $linkService->getInternalExternalLinks($url, $pageAuditId);

            return response()->json([
                'status'          => 'success',
                'url'             => $url,
                'total_internal'  => $result['total_internal'],
                'internal_links'  => $result['internal_links'],
                'external_links'  => $result['external_links'],
                'total_external'  => $result['total_external'],
                'source'          => $result['source'] // db or api
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }


    public function deleteOutlinks(RecommendedOutlink $recommendedOutlink)
    {
        try {
            // Perform delete
            $recommendedOutlink->delete();

            return response()->json([
                'status'  => 'success',
                'message' => 'Recommended outlink deleted successfully.',
                'deleted_id' => $recommendedOutlink->id,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function deleteInlinks(RecommendedInlink $recommendedInlink)
    {
        try {
            // Perform delete
            $recommendedInlink->delete();

            return response()->json([
                'status'  => 'success',
                'message' => 'Recommended outlink deleted successfully.',
                'deleted_id' => $recommendedInlink->id,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    //Get Meta Tags within onpage-audit-detail-page

    public function getMetaTags(Request $request)
    {

        set_time_limit(600); // 5 minutes
        ini_set('max_execution_time', 600);

        $validated = $request->validate([
            'audit_id' => 'required|integer|exists:page_audits,id', // ensure audit exists
            'url'      => 'required|url',
            'keyword'  => 'required|string|max:255',
            'location' => 'nullable|string|max:255'
        ]);

        $url = $request->input('url', 'https://www.ikea.com/us/en/cat/curtains-10700/');
        $keyword = $request->input('keyword', 'living room furniture');
        $location = $request->input('location', 'United States');
        $audit_id=$request->audit_id;
        try {
            $startTime = microtime(true);            
            $mainUrlData = $this->metatagsService->getOrFetchMetaTags($audit_id, $url, $keyword);
            return response()->json([
                'main_url' => [
                    'url' => $url,
                    'data' => $mainUrlData
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Exception while fetching data',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
        * Get both Domain Rating and Page Referring Domains (with 7-day freshness check)
    */
    public function getBacklinksMetrics(Request $request)
    {
        $request->validate([
            'url' => 'required|url',
            'audit_id' => 'required|integer'
        ]);

        $url = $request->input('url');
        $auditId = $request->input('audit_id');
        $audit = PageAudit::find($auditId);

        if (!$audit) {
            return response()->json([
                'success' => false,
                'message' => 'Audit record not found'
            ], 404);
        }

        // ✅ Step 1: Return cached data if fresh (≤ 7 days)
        if (
            !is_null($audit->domain_rating) &&
            !is_null($audit->page_ref_domains) &&
            $audit->updated_at >= now()->subDays(7)
        ) {
            return response()->json([
                'success' => true,
                'record' => 'found',
                'url' => $audit->url,
                'domain' => $audit->domain,
                'domain_rating' => $audit->domain_rating,
                'page_referring_domains' => $audit->page_ref_domains,
                'source' => 'database',
                'cached_at' => $audit->updated_at->toDateTimeString()
            ]);
        }

        // ✅ Step 2: Fetch fresh data from DataForSEO APIs
        $parsedUrl = parse_url($url);
        $domain = $parsedUrl['host'] ?? $url;

        // ---- Get Domain Rating using Bulk Rank API ----
        $domainRating = $this->getDomainRatingFromBulkRank($domain);

        // ---- Get Referring Domains ----
        $username = env('DATAFORSEO_LOGIN');
        $password = env('DATAFORSEO_PASSWORD');
        $refDomainsEndpoint = "https://api.dataforseo.com/v3/backlinks/referring_domains/live";

        $pagePayload = [
            [
                "target" => $url,
                "target_type" => "url"
            ]
        ];

        $refResponse = Http::timeout(60)
            ->withBasicAuth($username, $password)
            ->post($refDomainsEndpoint, $pagePayload);

        if ($refResponse->failed()) {
            return response()->json([
                'success' => false,
                'message' => 'Referring domains API request failed',
                'error'   => $refResponse->body()
            ], 500);
        }

        $refData = $refResponse->json();
        $totalRefDomains = $refData['tasks'][0]['result'][0]['total_count'] ?? 0;

        // ✅ Step 3: Save in DB
        $audit->update([
            'domain_rating' => $domainRating,
            'page_ref_domains' => $totalRefDomains,
            'updated_at' => now()
        ]);

        // ✅ Step 4: Return fresh data
        return response()->json([
            'success' => true,
            'url' => $audit->url,
            'domain' => $audit->domain,
            'domain_rating' => $domainRating,
            'page_referring_domains' => $totalRefDomains,
            'source' => 'api',
            'refreshed_at' => now()->toDateTimeString()
        ]);
    }





    /**
     * Fetch domain rating (rank) from DataForSEO Bulk Ranks API
     */
    private function getDomainRatingFromBulkRank(string $domain): ?float
    {
        try {
            $username = env('DATAFORSEO_LOGIN');
            $password = env('DATAFORSEO_PASSWORD');
            $endpoint = "https://api.dataforseo.com/v3/backlinks/bulk_ranks/live";

            // ✅ Request payload exactly like Postman
            $payload = [
                [
                    "targets" => [$domain],
                    "rank_scale" => "one_hundred"
                ]
            ];

            // ✅ Make API request
            $response = Http::timeout(60)
                ->withBasicAuth($username, $password)
                ->post($endpoint, $payload);

            if ($response->failed()) {
                \Log::error('❌ DataForSEO Bulk Rank API failed', [
                    'domain' => $domain,
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                return null;
            }

            $data = $response->json();

            // ✅ Parse according to actual response from Postman
            return $data['tasks'][0]['result'][0]['items'][0]['rank'] ?? null;
        } catch (\Throwable $e) {
            \Log::error('⚠️ Exception in getDomainRatingFromBulkRank', [
                'domain' => $domain,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }


    /**
     * Get backlinks metrics for a single competitor URL
     */
    private function getCompetitorBacklinksMetrics($url)
    {
        try {
            $parsedUrl = parse_url($url);
            $domain = $parsedUrl['host'] ?? $url;

            // API credentials
            $username = env('DATAFORSEO_LOGIN');
            $password = env('DATAFORSEO_PASSWORD');

            if (empty($username) || empty($password)) {
                return ['domain_rating' => null, 'page_referring_domains' => null];
            }

            // ---- Domain Rating Request ----
            $domainSummaryEndpoint = env('DATAFORSEO_SUMMARY_DOMAIN_URL');
            $domainPayload = [
                [
                    "target" => $domain,
                    "target_type" => "domain"
                ]
            ];

            $domainResponse = Http::timeout(10)->withBasicAuth($username, $password)
                ->post($domainSummaryEndpoint, $domainPayload);

            // ---- Page Referring Domains Request ----
            $refDomainsEndpoint = "https://api.dataforseo.com/v3/backlinks/referring_domains/live";
            $pagePayload = [
                [
                    "target" => $url,
                    "target_type" => "url"
                ]
            ];

            $refResponse = Http::timeout(10)->withBasicAuth($username, $password)
                ->post($refDomainsEndpoint, $pagePayload);

            // Extract values
            $domainRating = null;
            $pageReferringDomains = null;

            if ($domainResponse->successful()) {
                $domainData = $domainResponse->json();
                $domainRating = $domainData['tasks'][0]['result'][0]['rank'] ?? null;
            }

            if ($refResponse->successful()) {
                $refData = $refResponse->json();
                $pageReferringDomains = $refData['tasks'][0]['result'][0]['total_count'] ?? null;
            }

            return [
                'domain_rating' => $domainRating,
                'page_referring_domains' => $pageReferringDomains
            ];

        } catch (\Exception $e) {
            // Return null values on any error
            return ['domain_rating' => null, 'page_referring_domains' => null];
        }
    }

    /**
     * Get domain traffic for a single competitor URL
     */
    private function getCompetitorDomainTraffic($url, $apiKey)
    {
        try {
            $parsedUrl = parse_url($url);
            $domain = $parsedUrl['host'] ?? $url;

            // Remove www. prefix if present
            $domain = preg_replace('/^www\./', '', $domain);

            // Website Traffic API endpoint
            $trafficApiUrl = env('WEBSITE_TRAFFIC_API_URL', 'https://api.seoreviewtools.com/website-traffic/');

            \Log::info("Fetching domain traffic for: {$domain} using API: {$trafficApiUrl}");

            $response = Http::timeout(10)->get($trafficApiUrl, [
                'url' => $domain,
                'key' => $apiKey
            ]);

            if ($response->successful()) {
                $trafficData = $response->json();
                \Log::info("Traffic API response for {$domain}:", $trafficData);

                // Extract traffic data - try multiple possible response structures
                $monthlyVisits = $trafficData['data']['monthly_visits'] ??
                               $trafficData['data']['traffic'] ??
                               $trafficData['data']['organic_traffic'] ??
                               $trafficData['monthly_visits'] ??
                               $trafficData['traffic'] ??
                               $trafficData['organic_traffic'] ?? null;

                \Log::info("Extracted traffic for {$domain}: {$monthlyVisits}");
                return $monthlyVisits;
            } else {
                \Log::warning("Traffic API failed for {$domain}: " . $response->body());
            }

            return null;

        } catch (\Exception $e) {
            \Log::error("Error fetching traffic for {$url}: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Get page speed for a single competitor URL using DataForSEO
     */
    private function getCompetitorPageSpeed($url)
    {
        try {
            // API credentials
            $username = env('DATAFORSEO_LOGIN');
            $password = env('DATAFORSEO_PASSWORD');

            if (empty($username) || empty($password)) {
                return null;
            }

            // DataForSEO Page Speed API endpoint
            $pageSpeedEndpoint = "https://api.dataforseo.com/v3/on_page/instant_pages";

            $payload = [
                [
                    "url" => $url,
                    "enable_javascript" => true,
                    "enable_browser_rendering" => true,
                    "load_resources" => true
                ]
            ];

            \Log::info("Fetching page speed for: {$url}");

            $response = Http::timeout(15)->withBasicAuth($username, $password)
                ->post($pageSpeedEndpoint, $payload);

            if ($response->successful()) {
                $speedData = $response->json();
                \Log::info("Page speed API response for {$url}:", $speedData);

                // Extract page speed data - adjust based on actual API response structure
                $loadTime = $speedData['tasks'][0]['result'][0]['page_timing']['time_to_interactive'] ??
                           $speedData['tasks'][0]['result'][0]['page_timing']['dom_complete'] ??
                           $speedData['tasks'][0]['result'][0]['page_timing']['load_event_end'] ?? null;

                // Convert from milliseconds to seconds if needed
                if ($loadTime && $loadTime > 100) {
                    $loadTime = round($loadTime / 1000, 2);
                }

                \Log::info("Extracted page speed for {$url}: {$loadTime}s");
                return $loadTime;
            } else {
                \Log::warning("Page speed API failed for {$url}: " . $response->body());
            }

            return null;

        } catch (\Exception $e) {
            \Log::error("Error fetching page speed for {$url}: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Get spam score for a single competitor URL using DataForSEO
     */
    private function getCompetitorSpamScore($url)
    {
        try {
            // API credentials
            $username = env('DATAFORSEO_LOGIN');
            $password = env('DATAFORSEO_PASSWORD');

            if (empty($username) || empty($password)) {
                return null;
            }

            // DataForSEO Spam Score API endpoint
            $spamScoreEndpoint = "https://api.dataforseo.com/v3/backlinks/bulk_spam_score/live";

            $payload = [
                [
                    "targets" => $url
                ]
            ];

            \Log::info("Fetching spam score for: {$url}");

            $response = Http::timeout(10)->withBasicAuth($username, $password)
                ->post($spamScoreEndpoint, $payload);

            if ($response->successful()) {
                $spamData = $response->json();
                \Log::info("Spam score API response for {$url}:", $spamData);

                // Extract spam score data - adjust based on actual API response structure
                $spamScore = $spamData['tasks'][0]['result'][0]['spam_score'] ??
                            $spamData['tasks'][0]['result'][0]['target_spam_score'] ??
                            $spamData['tasks'][0]['result'][0]['score'] ?? null;

                \Log::info("Extracted spam score for {$url}: {$spamScore}");
                return $spamScore;
            } else {
                \Log::warning("Spam score API failed for {$url}: " . $response->body());
            }

            return null;

        } catch (\Exception $e) {
            \Log::error("Error fetching spam score for {$url}: " . $e->getMessage());
            return null;
        }
    }


    public function fetchLinkPreview(Request $request): JsonResponse
    {
        $data = $request->validate([
            'id'              => ['required'],
            'url'             => ['required', 'url'],
            'accept_language' => ['sometimes', 'string'],
            'user_agent'      => ['sometimes', 'string'],
        ]);

        try {
            Log::info('Fetch request data:', $data);

            $pageAudit = PageAudit::find($data['id']);

            if ($pageAudit) {
                Log::info('Existing PageAudit record:', $pageAudit->toArray());

                $isOld = \Carbon\Carbon::parse($pageAudit->updated_at)
                    ->lessThan(now()->subDays(7));

                if ($isOld && !empty($pageAudit->title) && !empty($pageAudit->description) && !empty($pageAudit->image)) {
                    // ✅ Return old record from DB without calling API
                    $response = [
                        'ok'          => true,
                        'source_url'  => $pageAudit->url,
                        'title'       => $pageAudit->title,
                        'description' => $pageAudit->description,
                        'image'       => $pageAudit->image,
                        'cached'      => true,
                    ];

                    Log::info('Returning old DB record (>7 days):', $response);

                    return response()->json($response);
                }
            }

            // ✅ If record is new (≤7 days) or missing, fetch fresh from API
            $result = $this->preview->fetch(
                $data['url'],
                [
                    'accept_language' => $data['accept_language'] ?? null,
                    'user_agent'      => $data['user_agent'] ?? null,
                ]
            );

            Log::info('API Fetch result:', $result);

            $pageAudit = PageAudit::updateOrCreate(
                ['id' => $data['id']],
                [
                    'url'         => $data['url'],
                    'title'       => $result['title'],
                    'description' => $result['description'],
                    'image'       => $result['image'],
                    'debug'       => $result['debug'] ?? null,
                    'updated_at'  => now(),
                ]
            );

            Log::info('Updated PageAudit record:', $pageAudit->toArray());

            $response = [
                'ok'          => true,
                'source_url'  => $pageAudit->url,
                'title'       => $pageAudit->title,
                'description' => $pageAudit->description,
                'image'       => $pageAudit->image,
                'debug'       => $pageAudit->debug,
                'cached'      => false,
            ];

            Log::info('Returning refreshed response:', $response);

            return response()->json($response);

        } catch (\Throwable $e) {
            Log::error('Fetch error:', [
                'message' => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ]);

            return response()->json([
                'ok'    => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }





    public function extractContent(Request $request)
    {

        $request->validate([
            'url'=>'required'
        ]);

        $url=$request->url;

        libxml_use_internal_errors(true);

        // $url = "https://www.samsung.com/us/smartphones/";
        $html = @file_get_contents($url);

        if (!$html) {
            return response("<p>❌ Failed to load content.</p>", 500)
                ->header('Content-Type', 'text/html');
        }

        $dom = new \DOMDocument();
        $dom->loadHTML($html);

        // Extract <head> if you want meta, title, etc.
        $head = $dom->getElementsByTagName('head')->item(0);
        $headHtml = $head ? $dom->saveHTML($head) : "";

        // Process body with allowed tags
        $body = $dom->getElementsByTagName('body')->item(0);
        $allowedTags = ['a', 'p', 'img', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6'];

        $bodyHtml = "";
        $this->traverseDOMToHtml($body, $bodyHtml, $allowedTags);

        // Wrap full HTML
        $finalHtml = "<!DOCTYPE html>
    <html lang='en'>
    <head>
    <meta charset='UTF-8'>
    {$headHtml}
    </head>
    <body>
    {$bodyHtml}
    </body>
    </html>";

        return response($finalHtml)->header('Content-Type', 'text/html');
    }

    private function traverseDOMToHtml($node, &$htmlContent, $allowedTags)
    {
        if ($node->nodeType === XML_ELEMENT_NODE) {
            $tag = strtolower($node->nodeName);

            if (in_array($tag, $allowedTags)) {
                switch ($tag) {
                    case 'a':
                        $href = $node->getAttribute('href');
                        $text = trim($node->textContent);
                        $htmlContent .= "<a href='{$href}'>{$text}</a>";
                        break;
                    case 'img':
                        $src = $node->getAttribute('src');
                        $alt = $node->getAttribute('alt');
                        $htmlContent .= "<img src='{$src}' alt='{$alt}' />";
                        break;
                    case 'p':
                        $text = trim($node->textContent);
                        $htmlContent .= "<p>{$text}</p>";
                        break;
                    default:
                        if (preg_match('/^h[1-6]$/', $tag)) {
                            $text = trim($node->textContent);
                            $htmlContent .= "<{$tag}>{$text}</{$tag}>";
                        }
                        break;
                }
            }
        }

        foreach ($node->childNodes as $child) {
            $this->traverseDOMToHtml($child, $htmlContent, $allowedTags);
        }
    }


    /** Fast, single-URL snapshot */
    public function instant(Request $req)
    {
        $data = $req->validate([
            'url'    => ['required','url'],
            'render' => ['sometimes','boolean'],
        ]);

        $api = $this->dfs->instantPage($data['url'], (bool)($data['render'] ?? true));
        if (($api['status_code'] ?? 0) !== 20000) {
            throw ValidationException::withMessages(['api' => $api['status_message'] ?? 'Unexpected API status']);
        }
        return response()->json(InstantPageMapper::map($api));
    }

    /**
     * Check if a string is likely a geolocation
     */
    private function isLikelyGeolocation($text)
    {
        if (!$text) return false;
        
        $lowerText = strtolower(trim($text));
        
        // Common geolocation patterns
        $geolocationPatterns = [
            'united states', 'usa', 'us', 'canada', 'united kingdom', 'uk', 'australia',
            'germany', 'france', 'spain', 'italy', 'netherlands', 'sweden', 'norway',
            'denmark', 'finland', 'switzerland', 'austria', 'belgium', 'poland',
            'czech republic', 'hungary', 'romania', 'bulgaria', 'croatia', 'slovenia',
            'slovakia', 'lithuania', 'latvia', 'estonia', 'ireland', 'portugal',
            'greece', 'cyprus', 'luxembourg', 'malta', 'new zealand', 'south africa',
            'brazil', 'mexico', 'argentina', 'chile', 'colombia', 'peru', 'japan',
            'south korea', 'singapore', 'hong kong', 'taiwan', 'india', 'china',
            'thailand', 'malaysia', 'philippines', 'indonesia', 'vietnam', 'turkey',
            'israel', 'saudi arabia', 'uae', 'egypt', 'morocco', 'nigeria', 'kenya',
            'ghana', 'tunisia', 'algeria', 'libya', 'sudan', 'ethiopia', 'uganda',
            'tanzania', 'zambia', 'zimbabwe', 'botswana', 'namibia', 'angola',
            'mozambique', 'madagascar', 'mauritius', 'seychelles', 'russia',
            'ukraine', 'belarus', 'moldova', 'georgia', 'armenia', 'azerbaijan',
            'kazakhstan', 'uzbekistan', 'kyrgyzstan', 'tajikistan', 'turkmenistan',
            'mongolia', 'nepal', 'bangladesh', 'sri lanka', 'pakistan', 'afghanistan',
            'iran', 'iraq', 'syria', 'lebanon', 'jordan', 'palestine', 'yemen',
            'oman', 'qatar', 'bahrain', 'kuwait', 'jordan', 'lebanon', 'cyprus'
        ];
        
        // Check exact matches
        if (in_array($lowerText, $geolocationPatterns)) {
            return true;
        }
        
        // Check if it contains common geolocation words
        $geolocationWords = ['states', 'kingdom', 'republic', 'province', 'region', 'country', 'nation'];
        foreach ($geolocationWords as $word) {
            if (strpos($lowerText, $word) !== false) {
                return true;
            }
        }
        
        // Check if it's a state/province pattern (e.g., "California", "Ontario")
        if (preg_match('/^[A-Z][a-z]+(\s+[A-Z][a-z]+)*$/', $text)) {
            // This could be a state or province name
            return true;
        }
        
        return false;
    }

     /**
     * Get content scores (SEO Review Tools)
     */
    public function getContentScores(Request $request, KeywordContentScoreService $service)
    {
        set_time_limit(600);
        ini_set('max_execution_time', 600);

        $data = $request->validate([
            'audit_id' => 'required|integer',
            'url'      => 'required|url',
            'keywords' => 'required|string',
            'location' => 'required|string',
        ]);

        $keywords = array_map('trim', explode(',', $data['keywords']));

        $scores = $service->fetchScores($data['audit_id'], $data['url'], $keywords, $data['location']);

        $hasError = collect($scores)->contains(fn($item) => $item['status_code'] >= 400);

        return response()->json([
            'success' => !$hasError,
            'audit_id' => $data['audit_id'],
            'url' => $data['url'],
            'scores' => $scores,
            'summary' => [
                'total_keywords' => count($scores),
                'failed' => collect($scores)->where('status_code', '>=', 400)->count(),
                'succeeded' => collect($scores)->where('status_code', '<', 400)->count(),
            ],
        ], $hasError ? 500 : 200);
    }


        /**
     * Get average referring domains (DataForSEO)
     */
    public function getAverageReferringDomains(Request $request, KeywordContentScoreService $service)
    {
        set_time_limit(600);
        ini_set('max_execution_time', 600);

        $data = $request->validate([
            'audit_id' => 'required|integer',
            'url'      => 'required|url',
            'keywords' => 'required|string',
            'location' => 'required|string',
        ]);

        $keywords = array_map('trim', explode(',', $data['keywords']));

        $scores = $service->fetchAverageReferringDomains($data['audit_id'], $data['url'], $keywords, $data['location']);

        $hasError = collect($scores)->contains(fn($item) => $item['status_code'] >= 400);

        return response()->json([
            'success' => !$hasError,
            'audit_id' => $data['audit_id'],
            'url' => $data['url'],
            'scores' => $scores,
            'summary' => [
                'total_keywords' => count($scores),
                'failed' => collect($scores)->where('status_code', '>=', 400)->count(),
                'succeeded' => collect($scores)->where('status_code', '<', 400)->count(),
            ],
        ], $hasError ? 500 : 200);
    }



public function exportPdf(Request $request)
{
    $request->validate([
        'audit_id' => 'required|integer',
        'selected_keyword' => 'nullable|string|max:255',
    ]);

    $audit = PageAudit::find($request->audit_id);
    $selectedKeyword = $request->input('selected_keyword');

    if (!$audit) {
        return response()->json(['status' => 'error', 'message' => 'Audit not found'], 404);
    }

    /** --------------------------
     *  All of your existing queries
     *  -------------------------- */
    $content_metrics=DB::table('keyword_content_scores')
    ->where('keyword',$selectedKeyword)
    ->where('audit_id',$audit->id)
    ->select('content_score','average_referring_domains')
    ->first();
    
    $pageData = DB::table('competitor_performances')
        ->where('page_audit_id', $audit->id)
        ->where('competitor_url', $audit->url)
        ->where('keyword', $selectedKeyword)
        ->select('readability', 'word_count')
        ->first();

    $readability     = $pageData->readability ?? 'N/A';
    $pageWordCount   = $pageData->word_count ?? 0;

    $competitors = DB::table('competitor_scores')
    ->where('page_audit_id', $audit->id)
    ->where('keyword', $selectedKeyword)
    ->whereNotNull('content_score')
    ->selectRaw('AVG(content_score) as avg_content, AVG(word_count) as avg_words')
    ->first();


    $avgContentScore = round($competitors->avg_content ?? 0);
    $avgWordCount    = round($competitors->avg_words ?? 0);
    $avgReadability  = DB::table('competitor_scores')
        ->where('page_audit_id', $audit->id)
        ->where('keyword', $selectedKeyword)
        ->whereNotNull('readability')
        ->pluck('readability')
        ->map(fn ($r) => ucfirst(strtolower(trim($r))))
        ->countBy()
        ->sortDesc()
        ->keys()
        ->first() ?? 'N/A';

    $desktop = PageSpeedMetric::where('page_audit_id', $audit->id)
        ->where('device_type', 'desktop')->value('performance_score');
    $mobile  = PageSpeedMetric::where('page_audit_id', $audit->id)
        ->where('device_type', 'mobile')->value('performance_score');

    $competitorData = CompetitorPerformance::where('page_audit_id', $audit->id)
        ->where('keyword', $selectedKeyword)
        ->orderBy('position', 'asc')
        ->get(['position','competitor_name','competitor_url','content_score','word_count','readability','domain_rating']);

    $questions = DB::table('topical_questions')
        ->where('page_audit_id', $audit->id)
        ->select('question','search_volume','cpc')
        ->orderByDesc('search_volume')
        ->get();

    $inlinks = DB::table('recommended_inlinks')
        ->where('page_audit_id', $audit->id)
        ->select('inlinking_page','is_linking')
        ->get();

    $outlinks = DB::table('recommended_outlinks')
        ->where('page_audit_id', $audit->id)
        ->select('outlinking_page','is_linking')
        ->get();

    $meta      = PageMetaTag::where('audit_id', $audit->id)->first();
    $images    = PageImage::where('audit_id', $audit->id)->get();
    $external  = PageExternalLink::where('audit_id', $audit->id)->get();
    $internal  = PageInternalLink::where('audit_id', $audit->id)->get();
    $iframes   = PageIframe::where('audit_id', $audit->id)->get();
    $schemas   = PageSchema::where('audit_id', $audit->id)->get();
    $videos    = PageVideo::where('audit_id', $audit->id)->get();
    $social    = PageSocialLink::where('audit_id', $audit->id)->get();
    $headers   = PageHeader::where('audit_id', $audit->id)->first();
    $structure = CompetitorPageStructure::where('audit_id',$audit->id)
                    ->where('url',$audit->url)
                    ->where('keyword',$selectedKeyword)
                    ->first();
    $javascript= PageJavascript::where('audit_id',$audit->id)->get();

    /** --------------------------
     *  Render Blade view to PDF
     *  -------------------------- */
    $pdf = Pdf::loadView('pdf.page-audit-report', compact(
        'audit','selectedKeyword','content_metrics','readability','pageWordCount','avgContentScore','avgWordCount','avgReadability',
        'desktop','mobile','competitorData','questions','inlinks','outlinks','meta','images','external',
        'internal','iframes','schemas','videos','social','headers','structure','javascript'
    ))->setPaper('a4');

    $fileName = 'SEO_Report_'.$audit->id.'_'.time().'.pdf';
    return $pdf->download($fileName);
}




}
