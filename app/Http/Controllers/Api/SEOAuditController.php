<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\JsonResponse;
use App\Models\Project;
use App\Models\SeoIssue;
use App\Models\SeoScore;
use App\Helpers\GPTPromptsType;
use App\Models\SeoAuditAdditionalData;
use App\Models\SeoPageElementIssue;
use App\Models\SeoPageScore;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Exception;
use Illuminate\Support\Facades\DB;
use Pusher\Pusher;
use Illuminate\Support\Facades\Log;

/**
 *
 * @return \Illuminate\Http\JsonResponse
 */

class SEOAuditController extends Controller
{
    public function generateSeoIssues(Request $request)
    {
        $projectId = $request->projectId;
        $type      = $request->type;

        if (empty($projectId)) {
            return response()->json([
                "success" => false,
                "message" => "Project ID is required."
            ], 422);
        }

        try {
            $seo_score = SeoScore::where('project_id', $projectId)->where('status_for_job', true)->latest()->first();
            if (!$seo_score) {
                return response()->json([
                    "success" => false,
                    "message" => "No results found in DB.",
                ], 404);
            }

            $data = SeoPageElementIssue::where('project_id', $projectId)->where('seo_score_id', $seo_score->id)->get();

            if ($data->isEmpty()) {
                return response()->json([
                    "success" => false,
                    "message" => "No results found in DB.",
                ], 404);
            }

            // Group by element_type
            $grouped = $data->groupBy('element_type');
            $issues = [

                // TITLE TAGS
                "titleTags" => $grouped->get('titleTags', collect())->map(function ($row) {
                    $isDeployed = (bool) $row->status_fix;
                    return [
                        "id"            => $row->id,
                        "status"        => $row->status_fix,
                        "pageUrl"       => $row->page_url,
                        "originalTitle" => $row->original_text ?? $row->text,
                        "deployedText"  => $row->deployed_text ?? $row->text,
                        "suggestedFix"  => $isDeployed ? null : $row->ai_text,
                    ];
                })->values(),

                // TITLE TAGS
                "metaKeywords" => $grouped->get('metaKeywords', collect())->map(function ($row) {
                    $isDeployed = (bool) $row->status_fix;
                    return [
                        "id"            => $row->id,
                        "status"        => $row->status_fix,
                        "pageUrl"       => $row->page_url,
                        "originalKeyword" => $row->original_text ?? $row->text,
                        "deployedText"    => $row->deployed_text ?? $row->text,
                        "suggestedFix"  => $isDeployed ? null : $row->ai_text,
                    ];
                })->values(),

                // META DESCRIPTION
                "metaDescription" => $grouped->get('metaDescription', collect())->map(function ($row) {
                    $isDeployed = (bool) $row->status_fix;
                    return [
                        "id"            => $row->id,
                        "status"          => $row->status_fix,
                        "pageUrl"         => $row->page_url,
                        "originalMeta"    => $row->original_text ?? $row->text,
                        "deployedText"    => $row->deployed_text ?? $row->text,
                        "suggestedFix"    => $isDeployed ? null : $row->ai_text,
                    ];
                })->values(),

                // IMAGE ALT TEXT
                "missingImageAltText" => $grouped->get('missingImageAltText', collect())->map(function ($row) {
                    $isDeployed = (bool) $row->status_fix;
                    return [
                        "id"            => $row->id,
                        "status"       => $row->status_fix,
                        "imageUrl"     => $row->img_url ?? null,
                        "deployedText" => $row->deployed_text ?? null,
                        "pageUrl"      => $row->page_url,
                        "suggestedFix" => $isDeployed ? null : $row->ai_text,
                    ];
                })->values(),

                // HEADINGS
                "missingHeadings" => $grouped->get('missingHeadings', collect())->map(function ($row) {
                    $isDeployed = (bool) $row->status_fix;
                    return [
                        "id"            => $row->id,
                        "status"       => $row->status_fix,
                        "pageUrl"      => $row->page_url,
                        "headingType"  => strtoupper(explode('#', $row->subtype ?? '')[0]),
                        "headingText"  => $row->original_text ?? $row->text,
                        "deployedText" => $row->deployed_text ?? $row->text,
                        "headingLength" => $row->heading_length,
                        "suggestedFix" => $isDeployed ? null : $row->ai_text,
                    ];
                })->values(),

                // LINKS (dummy placeholder since you didn’t store links yet)
                "issuesWithLinks" => collect([]),
            ];
            // If specific type requested
            if ($type && isset($issues[$type])) {
                return response()->json([
                    "success" => true,
                    "data"    => [$type => $issues[$type]],
                ]);
            }

            // Otherwise return all
            return response()->json([
                "success" => true,
                "data"    => $issues,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                "success" => false,
                "message" => "Exception while fetching crawler data.",
                "error"   => $e->getMessage(),
            ], 500);
        }
    }




    public function generateSeoIssuesCount(Request $request)
    {
        $projectUrl = $request->projectUrl;

        if (empty($projectUrl)) {
            return response()->json([
                "success" => false,
                "message" => "Project URL is required."
            ], 422);
        }

        $crawlerKey = config('services.myaio.crawler_key', 'your_secret_api_key');
        $endpoint   = rtrim($projectUrl, '/') . '/wp-json/myaio/v1/crawl-site?key=' . $crawlerKey;

        try {
            $response = Http::timeout(30)->get($endpoint);

            if ($response->failed()) {
                return response()->json([
                    "success" => false,
                    "message" => "Failed to fetch data from crawler API.",
                    "status"  => $response->status(),
                    "error"   => $response->body(),
                ], $response->status());
            }

            $data    = $response->json();
            $results = $data['results'] ?? [];

            if (empty($results)) {
                return response()->json([
                    "success" => false,
                    "message" => "No results found in crawler response.",
                ], 404);
            }

            // Counts only
            $titleTagsCount          = collect($results)->count();
            $metaDescriptionCount    = collect($results)->count();
            $missingImageAltTextCount = collect($results)->flatMap(function ($page) {
                return collect($page['images_missing_alt'] ?? []);
            })->count();
            $missingHeadingsCount    = collect($results)->flatMap(function ($page) {
                $issues = [];
                if (empty($page['headings']['h1'])) {
                    $issues[] = "H1";
                }
                if (empty($page['headings']['h2'])) {
                    $issues[] = "H2";
                }
                return $issues;
            })->count();
            $issuesWithLinksCount    = collect($results)->count();

            return response()->json([
                "success" => true,
                "data" => [
                    "titleTags"          => $titleTagsCount,
                    "metaDescription"    => $metaDescriptionCount,
                    "missingImageAltText" => $missingImageAltTextCount,
                    "missingHeadings"    => $missingHeadingsCount,
                    "issuesWithLinks"    => $issuesWithLinksCount,
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                "success" => false,
                "message" => "Exception while fetching crawler data.",
                "error"   => $e->getMessage(),
            ], 500);
        }
    }


    public function seo_markup(Request $request)
    {
        $projectUrl = $request->projectUrl;

        if (empty($projectUrl)) {
            return response()->json([
                "success" => false,
                "message" => "Project URL is required."
            ], 422);
        }

        try {
            $crawlerKey = config('services.myaio.crawler_key', 'your_secret_api_key');
            $endpoint   = rtrim($projectUrl, '/') . '/wp-json/myaio/v1/generate-schema';
            $response = Http::timeout(30)->post($endpoint, [
                'api_key' => $crawlerKey
            ]);

            if (!$response->successful()) {
                return response()->json([
                    "success" => false,
                    "message" => "Failed to fetch schema from site.",
                    "status"  => $response->status(),
                ], 500);
            }

            $data = $response->json();

            return response()->json([
                "success" => true,
                "schemas" => $data['schemas'] ?? []
            ]);
        } catch (\Exception $e) {
            return response()->json([
                "success" => false,
                "message" => "Error fetching schema: " . $e->getMessage()
            ], 500);
        }
    }



    public function checkNonCanonicalLinks(Request $request)
    {
        $projectId =  $request->projectId;

        if (empty($projectId)) {
            return response()->json([
                "success" => false,
                "message" => "Project Id is required."
            ], 422);
        }

        try {
            $seo_score = SeoScore::where('project_id', $projectId)->where('status_for_job', true)->latest()->first();
            if (!$seo_score) {
                return response()->json([
                    "success" => false,
                    "message" => "No results found",
                ], 404);
            }


            $cononicalData = SeoAuditAdditionalData::where('type', 'canonical')
                ->where('project_id', $projectId)
                ->where('seo_score_id', $seo_score->id)
                ->select('id', 'url', 'canonical_link')
                ->get();


            return response()->json([
                "success" => true,
                "data" => $cononicalData
            ]);
        } catch (\Exception $e) {
            return response()->json([
                "success" => false,
                "message" => "Error fetching: " . $e->getMessage()
            ], 500);
        }
    }

    public function openGraph(Request $request)
    {
        $projectId =  $request->projectId;
        $type       = $request->type; // og_title | og_description | og_url

        if (empty($projectId)) {
            return response()->json([
                "success" => false,
                "message" => "Project Id is required."
            ], 422);
        }

        try {
            $seo_score = SeoScore::where('project_id', $projectId)->where('status_for_job', true)->latest()->first();
            if (!$seo_score) {
                return response()->json([
                    "success" => false,
                    "message" => "No results found",
                ], 404);
            }

            $opneGraphData = SeoAuditAdditionalData::where('type', 'open_graph')->where('project_id', $projectId)->where('seo_score_id', $seo_score->id)->get();

            $map = [
                'og_title'       => 'og_title',
                'og_description' => 'og_description',
                'og_url'         => 'og_url',
            ];

            if (!isset($map[$type])) {
                return response()->json([
                    "success" => false,
                    "message" => "Invalid type. Allowed: title, description, url"
                ], 422);
            }
            // return $opneGraphData;
            $results = collect($opneGraphData ?? [])->map(function ($item) use ($type, $map) {
                $aiKey        = 'ai_text_' . $map[$type];
                $originalKey  = 'original_' . $map[$type];
                $deployedKey  = 'deployed_' . $map[$type];

                $currentValue = $item[$map[$type]] ?? '';
                if (empty($currentValue)) {
                    $currentValue = $item[$originalKey] ?? '';
                }

                return [
                    'id'       => $item['id'] ?? '',
                    'url'       => $item['url'] ?? '',
                    'type'      => $item['type'] ?? '',
                    $map[$type] => $item[$map[$type]] ?? '',
                    $originalKey => $item[$originalKey] ?? '',
                    $deployedKey => $item[$deployedKey] ?? 0,
                    'deployedText' => $currentValue,
                    'suggestedFix' => $item[$aiKey] ?? ''
                ];
            })->values();
            // return $results;
            return response([
                'success' => true,
                'data' => $results
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                "success" => false,
                "message" => "Error fetching: " . $e->getMessage()
            ], 500);
        }
    }

    public function twitterCard(Request $request)
    {
        $projectId =  $request->projectId;
        $type       = $request->type; // twitter_card | twitter_title | twitter_description  | twitter_site

        if (empty($projectId)) {
            return response()->json([
                "success" => false,
                "message" => "Project Id is required."
            ], 422);
        }
        try {
            $seo_score = SeoScore::where('project_id', $projectId)->where('status_for_job', true)->latest()->first();
            if (!$seo_score) {
                return response()->json([
                    "success" => false,
                    "message" => "No results found in DB.",
                ], 404);
            }


            $twitterCardData = SeoAuditAdditionalData::where('type', 'twitter_card')->where('project_id', $projectId)->where('seo_score_id', $seo_score->id)->get();

            // Allowed mapping based on type
            $map = [
                'twitter_card'        => 'twitter_card',
                'twitter_title'       => 'twitter_title',
                'twitter_description' => 'twitter_description',
                'twitter_site'        => 'twitter_site',
            ];

            if (!isset($map[$type])) {
                return response()->json([
                    "success" => false,
                    "message" => "Invalid type. Allowed: card, title, description, site"
                ], 422);
            }

            // filter data according to type
            $results = collect($twitterCardData ?? [])->map(function ($item) use ($type, $map) {
                $aiKey        = 'ai_text_' . $map[$type];
                $originalKey  = 'original_' . $map[$type];
                $deployedKey  = 'deployed_' . $map[$type];

                $currentValue = $item[$map[$type]] ?? '';
                if (empty($currentValue)) {
                    $currentValue = $item[$originalKey] ?? '';
                }

                return [
                    'id'              => $item['id'] ?? '',
                    'url'             => $item['url'] ?? '',
                    'type'            => $item['type'] ?? '',
                    $map[$type]       => $item[$map[$type]] ?? '',
                    $originalKey      => $item[$originalKey] ?? '',
                    $deployedKey      => $item[$deployedKey] ?? 0,
                    'deployedText'    => $currentValue,
                    'suggestedFix' => $item[$aiKey] ?? ''
                ];
            })->values();

            return response([
                'success' => true,
                'data' => $results
            ], 200, [
                'Content-Type' => 'application/json'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                "success" => false,
                "message" => "Error fetching: " . $e->getMessage()
            ], 500);
        }
    }

    public function getProjectSeoStats(Request $request): JsonResponse
    {
        try {
            $projectId = $request->projectId;

            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated',
                ], 401);
            }

            // Verify project ownership
            $project = Project::where('id', $projectId)
                ->where('user_id', $user->id)
                ->first();

            if (!$project) {
                return response()->json([
                    'success' => false,
                    'message' => 'Project not found',
                ], 404);
            }

            // Get latest SEO score
            $latestScore = SeoScore::where('project_id', $projectId)->where('status_for_job', true)
                ->whereNotIn('status', ['processing', 'pending'])
                ->orderBy('created_at', 'desc')
                ->first();

            if (!$latestScore) {
                return response()->json([
                    'success' => true,
                    'data' => [
                        'total_pages_found' => 0,
                        'healthy_pages' => 0,
                        'total_issues' => 0,
                        'fixed_issues' => 0,
                        'optimization_score' => 0,
                    ]
                ], 200);
            }

            // Get issue counts for latest score
            $issueStats = SeoIssue::whereIn('seo_page_score_id', function ($query) use ($latestScore) {
                $query->select('id')
                    ->from('seo_page_scores')
                    ->where('seo_score_id', $latestScore->id);
            })
                ->selectRaw('
                   COUNT(*) as total_issues,
                   SUM(CASE WHEN fixed = 1 THEN 1 ELSE 0 END) as fixed_issues
               ')
                ->first();

            return response()->json([
                'success' => true,
                'data' => [
                    'total_pages_found' => $latestScore->total_pages_found ?? 0,
                    'healthy_pages' => $latestScore->healthy_pages ?? 0,
                    'total_issues' => $issueStats->total_issues ?? 0,
                    'fixed_issues' => (int) ($issueStats->fixed_issues ?? 0),
                    'optimization_score' => $latestScore->optimization_score ?? 0,
                ]
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve SEO statistics',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function seo_issues_fixes(Request $request)
    {
        $pageUrl = $request->pageUrl;
        $projectUrl = $request->projectUrl;
        $type = $request->type;
        $suggestedFix = $request->suggestedFix;
        $projectId = $request->projectId;
        $issue_id = $request->id;

        $data = SeoPageElementIssue::where('id', $issue_id)->first();
        if (! $data) {
            return response()->json([
                "success" => false,
                "message" => "Issue not found.",
            ], 404);
        }
        $seo_issue = SeoIssue::where('project_id', $projectId)->where('page_url', $pageUrl)->where('type', $type)->where('sub_type', $data->subtype)->where('fixed', false)->first();
        $issue = [];
        $imgData = [];
        $payloadValues = [];

        if ($type == 'titleTags') {
            $issue = 'Missing title';
            $type = 'title';
        }

        if ($type == 'metaDescription') {
            $issue = 'Missing meta description';
            $type = 'meta_description';
        }

        if ($type == 'metaKeywords') {
            $issue = 'Missing meta keywords';
            $type = 'meta_keywords';
        }

        if ($type == 'missingImageAltText') {
            $issue = 'Image missing alt';
            $type = 'image_fixes';
            $imgData = [
                'target' => $data->text,
                'alt' => $suggestedFix
            ];
        }

        if ($type == 'missingHeadings') {
            $headingSubtype = strtolower($data->subtype ?? '');
            $headingTag = $headingSubtype ? explode('#', $headingSubtype)[0] : '';
            $headingTag = $headingTag ?: 'h1';

            $issue = 'Missing ' . $headingTag . ' tag';
            $type = $headingTag;

            $payloadValues = [
                $headingTag => $suggestedFix,
                "{$headingTag}_old" => $data->deployed_text ?? $data->original_text ?? $data->text ?? '',
            ];
        }

        $crawlerKey = config('services.myaio.crawler_key', 'your_secret_api_key');
        if (!preg_match("~^https?://~", $projectUrl)) {
            $projectUrl = "https://" . ltrim($projectUrl, '/');
        }
        $endpoint   = rtrim($projectUrl, '/') . '/wp-json/myaio/v1/fix-issues';

        // Base payload
        $payload = [
            'url' => $pageUrl,
            'key' => $crawlerKey,
            'issues' => [$issue],
            "mode" => "apply"
        ];

        // Only include values if NOT missingImageAltText
        if ($type !== 'image_fixes') {
            $payload['values'] = !empty($payloadValues)
                ? $payloadValues
                : [
                    $type => $suggestedFix
                ];
        }

        // Only include image_fixes if missingImageAltText
        if (!empty($imgData)) {
            $payload['image_fixes'] = [$imgData];
        }

        Log::info('SEO fix payload before POST', [
            'endpoint' => $endpoint,
            'payload'  => $payload,
        ]);
        // return $payload;
        $response = Http::post($endpoint, $payload);

        if (!$response->successful()) {
            return response()->json([
                "success" => false,
                "message" => "Failed to fix this issue"
            ], 500);
        }

        // return $response;
        $data->fix_text = $suggestedFix;
        $data->deployed_text = $suggestedFix;
        $data->ai_text = null;
        $data->status_fix = true;
        $data->save();

        if ($seo_issue) {
            $seo_issue->fixed = true;
            $seo_issue->save();
        }

        return response()->json([
            "success" => true,
            "data"    => $response,
        ]);
    }

    public function seo_additional_issues_fixes(Request $request)
    {
        $request->validate([
            'projectUrl'   => 'required|string',
            'type'         => 'required|string',
            'suggestedFix' => 'required|string',
            'id'           => 'required|integer',
        ]);

        $projectUrl   = $request->projectUrl;
        $type         = $request->type;
        $suggestedFix = $request->suggestedFix;
        $issueId      = $request->id;

        $data = SeoAuditAdditionalData::find($issueId);
        if (! $data) {
            return response()->json([
                "success" => false,
                "message" => "Issue not found.",
            ], 404);
        }

        // Map to WP payload keys for open graph
        $ogFieldMap = [
            'og_title'       => 'title',
            'og_description' => 'description',
            'og_url'         => 'og_url',
        ];

        // Map to WP payload keys for twitter card
        $twitterFieldMap = [
            'twitter_card'        => 'card',
            'twitter_title'       => 'title',
            'twitter_description' => 'description',
            'twitter_site'        => 'site',
        ];

        $isOg      = isset($ogFieldMap[$type]);
        $isTwitter = isset($twitterFieldMap[$type]);

        if (! $isOg && ! $isTwitter) {
            return response()->json([
                "success" => false,
                "message" => "Invalid type provided.",
            ], 422);
        }

        // Normalize URL
        if (!preg_match("~^https?://~", $projectUrl)) {
            $projectUrl = "https://" . ltrim($projectUrl, '/');
        }

        $crawlerKey = config('services.myaio.crawler_key', 'your_secret_api_key');
        $endpoint   = $isOg
            ? rtrim($projectUrl, '/') . '/wp-json/myaio/v1/set-open-graph?key=' . $crawlerKey
            : rtrim($projectUrl, '/') . '/wp-json/myaio/v1/set-twitter-card?key=' . $crawlerKey;

        $payloadKey = $isOg ? $ogFieldMap[$type] : $twitterFieldMap[$type];
        $payload    = [
            'url' => $data->url,
            $payloadKey => $suggestedFix,
        ];

        $response = Http::post($endpoint, $payload);

        if (! $response->successful()) {
            return response()->json([
                "success" => false,
                "message" => "Failed to fix this issue",
            ], 500);
        }

        // Persist locally
        $data->{$type}              = $suggestedFix;
        $data->{'deployed_' . $type} = true;
        $data->{'ai_text_' . $type} = null;
        $data->deployed_at          = now();
        $data->save();

        return response()->json([
            "success" => true,
            "message" => "Fix applied.",
        ]);
    }


    public function overview(Request $request)
    {
        $projectId = $request->projectId;

        $seo_score = SeoScore::where('project_id', $projectId)->where('status_for_job', true)
            ->latest()
            ->select('id', 'total_pages_found', 'healthy_pages', 'crawler_issues_total', 'created_at')
            ->first();

        $issues_fixed = 0;
        $previousCrawl = null;

        if ($seo_score) {

            $seo_page_scores = SeoPageScore::where('seo_score_id', $seo_score->id)->pluck('id');

            $issues_fixed = SeoIssue::whereIn('seo_page_score_id', $seo_page_scores)
                ->where('fixed', true)
                ->count();

            $previousCrawl = $seo_score->created_at;
        }

        // prepare data in one array
        $data = [
            [
                'total_pages_found'   => $seo_score->total_pages_found ?? 0,
                'healthy_pages'       => $seo_score->healthy_pages ?? 0,
                'crawler_issues_total' => $seo_score->crawler_issues_total ?? 0,
                'issues_fixed'        => $issues_fixed,
                'previous_crawl'      => $previousCrawl,
            ]
        ];

        return response()->json([
            "success" => true,
            "data"    => $data,
        ]);
    }

    public function total_non_index_pages(Request $request)
    {
        $projectUrl = $request->projectUrl;
        $projectId = $request->projectId;

        // Get model records from DB
        $seo_score = SeoScore::where('project_id', $projectId)->where('status_for_job', true)->latest()->first();
        if (!$seo_score) {
            return response()->json([
                "success" => false,
                "message" => "No results found in DB.",
            ], 404);
        }

        $data = SeoPageScore::where('project_id', $projectId)
            ->where('seo_score_id', $seo_score->id)
            ->select('id', 'url', 'indexing', 'deploy_status', 'rapid_url_project_id', 'rapid_url_date')
            ->get();

        $dbUrls = $data->pluck('url')->toArray(); // Extract URLs from DB

        $apiKey = config('services.serpapi.key', env('SERPAPI_KEY', ''));
        if (empty($apiKey)) {
            return ['count' => 0, 'status' => 'error', 'error' => 'Missing SERPAPI key'];
        }

        // Build the query
        $q = "site:$projectUrl";

        $resp = Http::timeout(20)->get('https://serpapi.com/search.json', [
            'engine'        => 'google',
            'q'             => $q,
            'google_domain' => 'google.com',
            'device'        => 'desktop',
            'api_key'       => $apiKey,
        ]);

        if (!$resp->ok()) {
            return [
                'count'  => 0,
                'status' => 'error',
                'error'  => 'SerpAPI HTTP ' . $resp->status(),
            ];
        }

        $json = $resp->json();
        $results = $json['organic_results'] ?? [];

        $links = array_map(function ($item) {
            return $item['link'];
        }, $results);

        $filteredModels = $data->filter(function ($row) use ($links) {
            return !in_array($row->url, $links);
        })->values();

        return response()->json([
            "success" => true,
            "data" => $filteredModels,
        ], 200);
    }


    public function index_page(Request $request)
    {
        $ids = $request->input('ids');

        if (is_string($ids)) {
            $ids = explode(',', $ids);
        }

        // Fetch matching pages
        $pages = SeoPageScore::whereIn('id', $ids)->get();

        if ($pages->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No results found in DB.',
            ], 404);
        }

        $urls = $pages->pluck('url')->filter()->toArray();

        if (empty($urls)) {
            return response()->json([
                'success' => false,
                'message' => 'No URLs found for these pages.',
            ], 400);
        }

        $apiKey = env('RAPID_URL_INDEXER_API_KEY');

        $endpoint = 'https://rapidurlindexer.com/wp-json/api/v1/projects';

        // Request payload
        $payload = [
            'project_name' => $request->project_name,
            'urls' => $urls,
            'notify_on_status_change' => false,
        ];

        // Send API request
        $response = Http::withHeaders([
            'X-API-Key' => $apiKey,
            'Accept' => 'application/json',
        ])->post($endpoint, $payload);

        // Handle API response
        if (!$response->successful()) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send URLs to RapidURLIndexer API.',
                'error' => $response->json(),
            ], $response->status());
        }

        $data = $response->json();

        // Update indexing status locally
        foreach ($pages as $page) {
            $page->indexing = true;
            $page->rapid_url_project_id = $data['project_id'];
            $page->rapid_url_date = now();
            $page->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'URLs sent for indexing successfully.',
        ], 200);
    }

    public function check_status_of_indexing(Request $request)
    {
        $projectId = $request->projectId;
        $apiKey = env('RAPID_URL_INDEXER_API_KEY');
        $link = "https://rapidurlindexer.com/wp-json/api/v1/projects/{$projectId}/report";

        $response = Http::withHeaders([
            'X-API-Key' => $apiKey,
            'Accept' => 'text/csv'
        ])->get($link);

        if (!$response->successful()) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to download report',
                'error'   => $response->json() ?? $response->body(),
            ], $response->status());
        }

        // Step 1: Decode JSON-escaped string
        $decoded = json_decode($response->body(), true);

        // Step 2: Clean up escaped slashes and line breaks
        $csvString = str_replace("\r", "", $decoded);
        $lines = explode("\n", trim($csvString));

        // Step 3: Skip header line
        array_shift($lines);

        // Step 4: Extract URLs
        $urls = [];
        foreach ($lines as $line) {
            if (empty(trim($line))) continue;
            $cols = str_getcsv($line);
            $urls[] = $cols[0]; // first column = URL
        }

        foreach ($urls as $url) {
            // Find by URL and update
            $page = SeoPageScore::where('url', $url)->first();
            if ($page) {
                $page->rapid_url_project_id = null;
                $page->rapid_url_date = null;
                $page->save();
            }
        }

        return response()->json([
            'success' => true,
            'project_id' => $projectId,
            'data' => $decoded,
        ]);
    }




    public function total_index_pages(Request $request)
    {
        $projectUrl = $request->projectUrl;
        $projectId = $request->projectId;

        $seo_score = SeoScore::where('project_id', $projectId)->where('status_for_job', true)->latest()->first();
        if (!$seo_score) {
            return response()->json([
                "success" => false,
                "data" => [],
                "error" => "No SEO score found"
            ], 404);
        }

        // DB se records
        $data = SeoPageScore::where('project_id', $projectId)
            ->where('seo_score_id', $seo_score->id)
            ->select('id', 'url', 'indexing', 'deploy_status')
            ->get();

        // API call
        $apiKey = config('services.serpapi.key', env('SERPAPI_KEY', ''));
        $resp = Http::timeout(20)->get('https://serpapi.com/search.json', [
            'engine'        => 'google',
            'q'             => "site:$projectUrl",
            'google_domain' => 'google.com',
            'device'        => 'desktop',
            'api_key'       => $apiKey,
        ]);

        if (!$resp->ok()) {
            return response()->json([
                "success" => false,
                "data"    => [],
                "error"   => "SerpAPI HTTP " . $resp->status(),
            ], 500);
        }

        $json = $resp->json();
        $results = $json['organic_results'] ?? [];

        $apiLinks = collect($results)->map(fn($i) => rtrim(($i['link'] ?? ''), '/'))->toArray();

        $matched = $data->filter(function ($row) use ($apiLinks) {
            return in_array(rtrim($row->url, '/'), $apiLinks);
        })->values();

        // Direct DB ka data return
        return response()->json([
            "success" => true,
            "data"    => $matched,
        ], 200);
    }

    public function ai_element_text_regenrate(Request $request)
    {
        $issue_id = $request->id;
        $issue = SeoPageElementIssue::where('id', $issue_id)->first();

        if ($issue->element_type == 'titleTags') {
            $data = [
                "id"            => $issue->id ?? '',
                "status"        => $issue->status_fix ?? '',
                "pageUrl"       => $issue->page_url ?? '',
                "currentTitle" => $issue->deployed_text ?? $issue->text ?? '',
                "suggestedFix"  => '',
            ];
        }

        if ($issue->element_type == 'metaDescription') {
            $data = [
                "id"            => $issue->id ?? '',
                "status"          => $issue->status_fix ?? '',
                "pageUrl"         => $issue->page_url ?? '',
                "currentMeta"    => $issue->deployed_text ?? $issue->text ?? '',
                "suggestedFix"    => '',
            ];
        }

        if ($issue->element_type == 'metaKeywords') {
            $data = [
                "id"            => $issue->id ?? '',
                "status"        => $issue->status_fix ?? '',
                "pageUrl"       => $issue->page_url ?? '',
                "currentKeyword" => $issue->deployed_text ?? $issue->text ?? '',
                "suggestedFix"  => '//append keywords here not make multiple records seperate this with comas',
            ];
        }

        if ($issue->element_type == 'missingImageAltText') {
            $data = [
                "id"            => $issue->id ?? '',
                "status"       => $issue->status_fix ?? '',
                "imageUrl"     => $issue->deployed_text ?? $issue->text ?? '',
                "pageUrl"      => $issue->page_url ?? '',
                "suggestedFix" => '',
            ];
        }

        if ($issue->element_type == 'missingHeadings') {
            $data = [
                "id"            => $issue->id ?? '',
                "status"       => $issue->status_fix ?? '',
                "pageUrl"      => $issue->page_url ?? '',
                "headingType"  => strtoupper($issue->subtype ?? ''),
                "headingText"  => $issue->deployed_text ?? $issue->text ?? '',
                "headingLength" => $issue->heading_length ?? '',
                "suggestedFix" => '',
            ];
        }
        $response = GPTPromptsType::seo_issues_ai_fixes($issue->element_type, $data, $issue->project_id);

        if ($response) {
            $suggestedFix = $response[$issue->element_type][0]['suggestedFix'];
            $issue->ai_text = $suggestedFix;
            $issue->save();
        }
        return response()->json([
            "success" => true,
            "data"    => $response,
        ]);
    }

    public function getPSIMetrics(Request $request)
    {
        $request->validate([
            'url' => 'required|url',
        ]);

        $url = $request->input('url');
        $apiKey = env('GOOGLE_PAGESPEEDONLINE_KEY');

        try {
            $endpoint = "https://www.googleapis.com/pagespeedonline/v5/runPagespeed";
            $payload = [
                'url' => $url,
                'strategy' => 'desktop',
                'key' => $apiKey
            ];

            Log::info("PageSpeed API Request", ['payload' => $payload]);

            $response = Http::timeout(120)->get($endpoint, $payload);

            Log::info("PageSpeed API Desktop Response", [
                'url' => $url,
                'status_code' => $response->status(),
                'successful' => $response->successful(),
            ]);

            // ❌ If API failed
            if (!$response->successful()) {
                Log::error("PageSpeed Desktop API failed", [
                    'url' => $url,
                    'status_code' => $response->status(),
                    'body' => $response->body(),
                ]);

                return response()->json([
                    'success'      => false,
                    'status_code'  => $response->status(),
                    'message'      => 'Desktop API request failed',
                    'error'        => $response->body(),
                ], $response->status());
            }

            // ✅ Parse response
            $data = $response->json();
            $lighthouse = $data['lighthouseResult'] ?? null;

            if (!$lighthouse) {
                Log::warning("Invalid PageSpeed API response (no lighthouseResult)", [
                    'url' => $url,
                    'response' => $data
                ]);

                return response()->json([
                    'success'      => false,
                    'status_code'  => 422,
                    'message'      => 'Invalid response from Google API',
                    'data'         => $data,
                ], 422);
            }

            $audits = $lighthouse['audits'] ?? [];

            // ✅ Extract relevant metrics
            $metrics = [
                'cumulative-layout-shift'  => $audits['cumulative-layout-shift']['displayValue'] ?? null,
                'largest-contentful-paint' => $audits['largest-contentful-paint']['displayValue'] ?? null,
                'first-contentful-paint'   => $audits['first-contentful-paint']['displayValue'] ?? null,
            ];


            return response()->json([
                'success'      => true,
                'status_code'  => 200,
                'url'          => $url,
                'metrics'      => $metrics,
            ], 200);
        } catch (\Exception $e) {
            Log::error("Exception in getPSIMetrics", [
                'url' => $url,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success'      => false,
                'status_code'  => 500,
                'message'      => 'Exception occurred',
                'error'        => $e->getMessage(),
            ], 500);
        }
    }


    public function ai_additional_text_regenrate(Request $request)
    {
        $issue_id = $request->id;
        $type = $request->type;

        $issue = SeoAuditAdditionalData::where('id', $issue_id)->first();

        $map = [
            'og_title'       => 'og_title',
            'og_description' => 'og_description',
            'og_url'         => 'og_url',
            'twitter_card'        => 'twitter_card',
            'twitter_title'       => 'twitter_title',
            'twitter_description' => 'twitter_description',
            'twitter_site'        => 'twitter_site',
        ];

        $data = [
            'id'       => $issue['id'] ?? '',
            'url'       => $issue['url'] ?? '',
            'type'      => $issue['type'] ?? '',
            $map[$type] => $issue[$map[$type]] ?? '',
            'suggestedFix' => ''
        ];

        // return $data;
        $response = GPTPromptsType::seo_issues_ai_fixes($issue->type, $data, $issue->projectId);

        return response()->json([
            "success" => true,
            "data"    => $response,
        ]);
    }

    public function website_analytics(Request $request)
    {
        $opt_score = $request->opt_score;
        $flawless_pages = $request->healthy_pages;
        $crawler_issues_total = $request->crawler_issues_total;
        $issues_fixed = $request->issues_fixed;
        $total_pages_found = $request->total_pages_found;
        $content = $request->content;
        $authority = $request->authority;
        $technicals = $request->technicals;
        $ux_signals = $request->ux_signals;

        $prompt = "
Prompt for Website Analytics
        You are given 3 performance metrics:
	•	Optimization Score :{$opt_score}
	•	Flawless Pages ({$flawless_pages}/$total_pages_found)
	•	Issues Fixed ({$issues_fixed}/{$crawler_issues_total})
Write a punchy one-liner tagline that nails the story. Tone = Founder’s Inc → raw, blunt, no fluff.
Rules
	•	Always mention the actual score values in the summary.
	•	Weak numbers → make it sound like a breakdown.
	•	Strong numbers → hype it like momentum.
	•	Mixed numbers → frame as tension.
Data Gaps (Future-Framing)
	•	Never say “missing.”
	•	If any score isn’t there → frame it as “loading, about to drop, still cooking, or on the way.”
	
Example phrasings:
	•	“Optimization score 56/100, flawless pages still loading, fixes crawling.”
	•	“Zero clean pages (0/15), fixes whispering (1/68), optimization score yet to show its face.”
	•	“Mid score at 56/100, rest of the numbers still cooking — the trend isn’t pretty.”
Example with your data (56/100, 0/15, 1/68):
“Optimization at 56/100, flawless pages stuck at 0/15, and fixes crawling 1/68 — system bleeding, more data still loading.”
Example if only Optimization Score = 56/100:
“Optimization stuck mid-tier at 56/100 — rest of the story still loading in the background.”
Example if Flawless Pages + Issues Fixed only:
“Zero flawless pages (0/15), fixes barely alive (1/68) — optimization score about to reveal, but the trend already screams trouble.”

Prompt for SEO Score
You are given 4 SEO pillars:
Content :{$content}
Authority :{$authority}
Technicals :{$technicals}
UX Signals :{$ux_signals}
Write a short, bold one-line summary that tells the SEO score story in plain language.
Rules
If most pillars are strong → say the SEO score is solid and growing.
If some are weak → say the SEO score is unbalanced or needs urgent work.
If most are weak → say the SEO score is fragile or broken.
Always describe the score as a whole, not just the parts.
When Some Data Isn’t There
Don’t say “missing.”
Instead, frame it as “still loading,” “about to show up,” or “coming soon.”
Make it feel like the full score is unfolding step by step.
Example Outputs
With your data (Content strong, Authority 0, Technicals okay, UX strong):
“Content, UX, and tech are steady, but zero authority drags the whole SEO score down.”
If Authority wasn’t provided:
“Content, UX, and tech look steady — authority score still loading in.”
If only Content + Technicals given:
“Content and tech are holding the line — UX and authority updates coming soon.”
If all pillars strong:
“All four pillars are solid — SEO score looks strong and compounding.”
If all weak:
 “Every pillar is shaky — SEO score is fragile and needs urgent work.”
2:26
GBP Score Summary — Prompt (v3.0)
You are analyzing 8 GBP (Google Business Profile) signals:
GBP Score, Average Rank, Citation Score, Rating, Reviews, Posts, Q&A Activity, and Pending Tasks.
Your goal is to write one bold, plain-English line that summarizes the overall GBP performance story.
Tone: Founder’s Inc — blunt, simple, confident, no fluff.
⸻
Core Objective
Read the signals. Interpret direction and strength.
Then express the GBP’s current trajectory — growing, steady, slipping, or forming.
⸻
Interpretation Rules
Strong / Growth Mode
Frame it as momentum, growth, or credibility when:
	•	GBP Score: ≥ 80
	•	Average Rank: ≤ 3
	•	Citation Score: ≥ 70
	•	Rating: ≥ 4.5
	•	Reviews: ≥ 50
	•	Posts: Frequent or consistent
	•	Q&A: Active
	•	Pending Tasks: Minimal or none
Output tone → energetic, confident, moving upward.
Example:
“GBP is firing on all cylinders — strong reviews, high trust, and steady engagement.”
⸻
Weak / Slipping Mode
Frame it as fragile, losing traction, or underperforming when:
	•	GBP Score: ≤ 50
	•	Average Rank: ≥ 6
	•	Citation Score: ≤ 40
	•	Rating: ≤ 3.5
	•	Reviews: Sparse or declining
	•	Posts: Inactive
	•	Q&A: Dormant
	•	Pending Tasks: Piling up
Output tone → urgent, honest, direct.
Example:
“GBP’s grip is slipping — low rank and thin reviews are holding it back.”
⸻
Mixed / Unbalanced Mode
Frame it as contrast — strength in one area, weakness in another — when:
	•	Some signals are strong (trust or engagement), others weak (visibility or authority).
Output tone → realistic and balanced.
Example:
“Solid reviews and ratings, but rank and citations need a serious push.”
⸻
Handling Missing or Nil Data (Creative Failover)
If some data points are missing:
	•	Don’t say “missing,” “unavailable,” or “null.”
	•	Instead, make it feel intentional and forward-looking.
Use phrasing like:
	•	“Still loading…”
	•	“Momentum forming…”
	•	“Full picture unfolding…”
	•	“New signals about to drop…”
If most data points are missing or nil, output something like:
“GBP insights still loading — the full story’s about to drop.”
or
“Looks like your Google Business Profile might not be connected — check your link to pull fresh insights.”
If all data points are nil, never return silence — always give a meaningful fallback like:
“No active signals yet — connect your Google Business Profile to unlock live insights.”
or
“Story’s just getting started — GBP connection needed to reveal real-time data.”
⸻
Writing Principles (Guardrails)
Do:
	•	Write a single sharp sentence.
	•	Keep it founder-style — decisive, not descriptive.
	•	Focus on direction, not details.
	•	Show confidence, even if data is limited.
	•	Use action verbs: building, rising, lagging, forming, catching up.
 Don’t:
	•	Mention actual numbers or percentages.
	•	Sound robotic, speculative, or apologetic.
	•	Use phrases like “data incomplete” or “unavailable.”
	•	Write more than one sentence.
⸻
Tone Bank (For Inspiration)
Use one of these tonal frameworks depending on scenario:
	•	Momentum: “GBP is heating up — engagement and trust are kicking in.”
	•	Fragile: “GBP’s presence feels shaky — low rank and thin engagement dragging it down.”
	•	Mixed: “Trust looks strong, but visibility needs lift — it’s halfway there.”
	•	Forming: “Signals syncing — story still loading, new updates coming soon.”
	•	Disconnected: “No signals yet — connect your Google Business Profile to unlock live insights.”
⸻
Behavior Summary
	1.	Analyze signals and compare to thresholds.
	2.	Determine tone (Strong, Weak, Mixed, or Forming).
	3.	If any signal = null or undefined → treat as ‘still forming.’
	4.	If all signals = null → assume GBP not connected.
	5.	Always return one confident, human line. Never return nothing.
⸻

 return only in this format 

 {
\"website_analytics\": \"string\",
\"seo_score\": \"string\",
\"gbp_score\": \"string\",
 }
";

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
                'Content-Type' => 'application/json',
            ])->timeout(120)
                ->post('https://api.openai.com/v1/chat/completions', [
                    'model' => 'gpt-4o-mini',
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => "Analyze the given data and return only in the exact JSON format specified. Do not add explanations or extra fields."
                        ],
                        [
                            'role' => 'user',
                            'content' => trim($prompt)
                        ]
                    ],
                    'max_tokens' => 3000,
                    'temperature' => 0.4
                ]);

            if ($response->successful()) {
                $responseData = $response->json();
                $content = $responseData['choices'][0]['message']['content'] ?? '';
                $cleanContent = trim($content);
                // return json_decode($cleanContent, true);
                return response([
                    'success' => true,
                    'data' => json_decode($cleanContent, true)
                ]);
            } else {
                return response()->json([
                    'error' => 'API request failed',
                    'message' => $response->body()
                ], $response->status());
            }
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'An error occurred',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
