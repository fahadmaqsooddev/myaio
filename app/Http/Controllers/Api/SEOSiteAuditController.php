<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SeoIssue;
use App\Models\Project;
use App\Models\SeoPageScore;
use App\Models\SeoScore;
use App\Models\SiteAuditOverview;
use App\Models\SiteAuditPageExplorer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use PhpOffice\PhpSpreadsheet\Shared\Trend\Trend;

class SEOSiteAuditController extends Controller
{
    public function auditedSites(Request $request)
    {
        $project_id = $request->project_id;


        $seo_issues = SeoIssue::where('project_id', $project_id)->get();
        $pages = SeoPageScore::where('project_id', $project_id)->get();
        $seo_score = SeoScore::where('project_id', $project_id)
            ->selectRaw('DATE(created_at) as date, MAX(site_health) as site_health')
            ->where('project_id', $project_id)
            ->groupBy('created_at')
            ->orderBy('created_at', 'desc')
            ->get();
        if ($seo_score->isEmpty()) {
            return response()->json([
                'message'  => 'Crawler is in process',
            ], 400);
        }

        // Group by date only (not full timestamp)
        $grouped = $seo_issues->groupBy(function ($item) {
            return $item->created_at->toDateString();
        });

        // Group by date only (not full timestamp)
        $pages_grouped = $pages->groupBy(function ($item) {
            return $item->created_at->toDateString();
        });
        $pagesGroupedCounts = $pages_grouped->map->count();


        $groupedCounts = $grouped->map->count();

        $latestDate = $grouped->keys()->max();


        $project = Project::where('id', $project_id)->first();

        if (! $project) {
            return response()->json([
                'success' => false,
                'message' => 'Project not found',
            ], 404);
        }

        $apiKey = config('services.serpapi.key', env('SERPAPI_KEY', ''));
        if (empty($apiKey)) {
            return ['count' => 0, 'status' => 'error', 'error' => 'Missing SERPAPI key'];
        }
        // Build the query
        $q = "site:$project->url";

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
            return rtrim(strtolower($item['link']), '/');
        }, $results);


        $index_pages = $pages->filter(function ($row) use ($links) {
            // normalize both before compare
            $url = rtrim(strtolower($row->url), '/');
            return in_array($url, $links);
        })->values();

        $recent_issues_count = $grouped[$latestDate]->count();
        $recent_issues = $grouped[$latestDate];

        return response()->json([
            'message' => 'Audited sites',
            'data'    => [
                // 'audited'  => $auditedData,
                // 'projects' => $projects,
                'grouped_issues_counts' => $groupedCounts,
                'grouped_pages_counts' => $pagesGroupedCounts,
                'recent_issues_count' => $recent_issues_count,
                'site_health' => $seo_score,
                'index_pages_count'     => $index_pages->count(),

            ],
        ], 200);
    }

    // ------------ Page Explorer -------------
    public function pageExplorer(Request $request)
    {
        if (!$request->projectId) {
            return response()->json([
                "success" => false,
                "message" => "Project Id is required.",
            ], 500);
        }

        $seo_score = SeoScore::where('project_id', $request->projectId)->where('status_for_job', true)->latest()->first();
        $data = SiteAuditPageExplorer::where('project_id', $request->projectId)->whereDate('created_at', $seo_score->created_at->toDateString())->get();
        if ($data->isEmpty()) {
            return response()->json([
                "success" => false,
                "message" => "No results found in DB.",
            ], 204);
        }

        return response()->json([
            'message' => 'List of Page Explorer entries',
            'data'    => $data,
        ], 200);
    }

    public function liveMonitoring(Request $request)
    {
        // top of liveMonitoring()


        $site = rtrim($request->input('url', ''), '/');
        if (!$site) {
            return response()->json(['message' => 'Missing url'], 422);
        }

        $key      = 'lm:baseline:' . md5($site);

        $reset = filter_var($request->query('reset', false), FILTER_VALIDATE_BOOLEAN);
        if ($reset) {
            Cache::forget($key);
        }

        $apiKey   = config('services.myaio.crawler_key', 'your_secret_api_key');

        // ---- 1) Pull current snapshots from plugin ----
        $endpoints = [
            'page-content-details' => $site . '/wp-json/myaio/v1/page-content-details?key=' . $apiKey,
            'seo-summary'          => $site . '/wp-json/myaio/v1/seo-summary?key=' . $apiKey,
            'open-graph-data'      => $site . '/wp-json/myaio/v1/open-graph-data?key=' . $apiKey,
            'twitter-card-data'    => $site . '/wp-json/myaio/v1/twitter-card-data?key=' . $apiKey,
            'check-sitemap'        => $site . '/wp-json/myaio/v1/check-sitemap?key=' . $apiKey, // returns sitemap & containment
        ];

        $snap = [
            'taken_at'  => now()->toIso8601String(),
            'site'      => $site,
            'sources'   => $endpoints,
            'pages'     => [],   // keyed by URL
            'seoFlags'  => [],   // meta-description flags keyed by URL
            'og'        => [],   // OG tags keyed by URL
            'twitter'   => [],   // Twitter tags keyed by URL
            'sitemap'   => [],   // containment keyed by URL (true/false or group)
        ];

        // Helpers to GET and fail softly
        $fetch = function (string $url) {
            try {
                $r = Http::timeout(120)->get($url);
                if ($r->successful()) return $r->json();
            } catch (\Throwable $e) {
            }
            return null;
        };

        // page-content-details → title, headings, content hash
        if ($pcd = $fetch($endpoints['page-content-details'])) {
            foreach ($pcd['results'] ?? [] as $row) {
                $url = $row['url'] ?? null;
                if (!$url) continue;
                $snap['pages'][$url] = [
                    'title'    => (string)($row['title'] ?? ''),
                    'h1'       => collect($row['headings'] ?? [])->firstWhere('tag', 'h1')['text'] ?? null,
                    'contentH' => md5((string)($row['content'] ?? '')), // cheap content fingerprint
                ];
            }
        }

        // seo-summary → meta description presence
        if ($ss = $fetch($endpoints['seo-summary'])) {
            foreach ($ss['data'] ?? [] as $row) {
                $url = $row['url'] ?? null;
                if (!$url) continue;
                $snap['seoFlags'][$url] = [
                    'has_meta_description' => (bool)($row['has_meta_description'] ?? false),
                ];
            }
        }

        // open-graph-data
        if ($og = $fetch($endpoints['open-graph-data'])) {
            foreach ($og['results'] ?? [] as $row) {
                $url = $row['url'] ?? null;
                if (!$url) continue;
                // store only stable fields to compare
                $snap['og'][$url] = [
                    'og:title'       => $row['og:title']    ?? null,
                    'og:description' => $row['og:description'] ?? null,
                    'og:image'       => $row['og:image']    ?? null,
                ];
            }
        }

        // twitter-card-data
        if ($tw = $fetch($endpoints['twitter-card-data'])) {
            foreach ($tw['results'] ?? [] as $row) {
                $url = $row['url'] ?? null;
                if (!$url) continue;
                $snap['twitter'][$url] = [
                    'twitter:title'       => $row['twitter:title']       ?? null,
                    'twitter:description' => $row['twitter:description'] ?? null,
                    'twitter:image'       => $row['twitter:image']       ?? null,
                ];
            }
        }

        // check-sitemap → whether URL appears in sitemap
        if ($cs = $fetch($endpoints['check-sitemap'])) {
            // Expect something like: ['in_sitemap' => ['url' => true/false, ...]]
            foreach (($cs['in_sitemap'] ?? []) as $url => $in) {
                $snap['sitemap'][$url] = (bool)$in;
            }
        }

        // ---- 2) Baseline bootstrapping ----
        $baseline = Cache::get($key);
        if (!$baseline) {
            Cache::put($key, $snap, now()->addDays(7)); // keep a week; your call
            return response()->json([
                'message' => 'Live monitoring baseline created',
                'data'    => [],
                'meta'    => [
                    'site'     => $site,
                    'baseline' => true,
                    'sources'  => $endpoints,
                ],
            ], 200);
        }

        // ---- 3) Diff current snapshot vs baseline → events ----
        $events = [];
        $push = function ($type, $msg, $urls) use (&$events) {
            $events[] = [
                'id'       => Str::uuid()->toString(),
                'type'     => $type,              // 'warning' | 'info'
                'message'  => $msg,
                'detected' => now()->toDateString(),
                'affected' => count($urls),
                'urls'     => array_values($urls),
                'reverted' => null,
            ];
        };

        // helper: changed set between arrays for a URL map
        $changed = function ($old, $new) {
            $diff = [];
            foreach ($new as $url => $val) {
                $prev = $old[$url] ?? null;
                if ($prev !== $val) $diff[$url] = $url;
            }
            return $diff;
        };

        // Title change
        $titleOld = collect($baseline['pages'] ?? [])->mapWithKeys(fn($v, $u) => [$u => $v['title'] ?? null])->all();
        $titleNew = collect($snap['pages'])->mapWithKeys(fn($v, $u) => [$u => $v['title'] ?? null])->all();
        $titleChanged = $changed($titleOld, $titleNew);
        if ($titleChanged) $push('warning', 'Page title changed', $titleChanged);

        // H1 change
        $h1Old = collect($baseline['pages'] ?? [])->mapWithKeys(fn($v, $u) => [$u => $v['h1'] ?? null])->all();
        $h1New = collect($snap['pages'])->mapWithKeys(fn($v, $u) => [$u => $v['h1'] ?? null])->all();
        $h1Changed = $changed($h1Old, $h1New);
        if ($h1Changed) $push('warning', 'Page H1 heading changed', $h1Changed);

        // Meta description presence changed (added/removed)
        $mdOld = collect($baseline['seoFlags'] ?? [])->mapWithKeys(fn($v, $u) => [$u => (bool)($v['has_meta_description'] ?? false)])->all();
        $mdNew = collect($snap['seoFlags'])->mapWithKeys(fn($v, $u) => [$u => (bool)($v['has_meta_description'] ?? false)])->all();
        $mdChanged = $changed($mdOld, $mdNew);
        if ($mdChanged) $push('warning', 'Page meta description changed', $mdChanged);

        // Open Graph changed (any key)
        $ogOld = collect($baseline['og'] ?? [])->mapWithKeys(fn($v, $u) => [$u => md5(json_encode($v))])->all();
        $ogNew = collect($snap['og'])->mapWithKeys(fn($v, $u) => [$u => md5(json_encode($v))])->all();
        $ogChanged = $changed($ogOld, $ogNew);
        if ($ogChanged) $push('warning', 'Page og meta changed', $ogChanged);

        // Twitter Card changed (any key)
        $twOld = collect($baseline['twitter'] ?? [])->mapWithKeys(fn($v, $u) => [$u => md5(json_encode($v))])->all();
        $twNew = collect($snap['twitter'])->mapWithKeys(fn($v, $u) => [$u => md5(json_encode($v))])->all();
        $twChanged = $changed($twOld, $twNew);
        if ($twChanged) $push('warning', 'Page twitter meta changed', $twChanged);

        // Sitemap containment changed
        $smOld = $baseline['sitemap'] ?? [];
        $smNew = $snap['sitemap'] ?? [];
        $smChanged = $changed($smOld, $smNew);
        if ($smChanged) $push('warning', 'Page sitemap containment changed', $smChanged);

        // Optional: detect “content changed” using content hash (useful but noisy)
        // $contentOld = collect($baseline['pages'] ?? [])->mapWithKeys(fn($v,$u)=>[$u => $v['contentH'] ?? null])->all();
        // $contentNew = collect($snap['pages'])->mapWithKeys(fn($v,$u)=>[$u => $v['contentH'] ?? null])->all();
        // $contentChanged = $changed($contentOld, $contentNew);
        // if ($contentChanged) $push('info', 'Page body content changed', $contentChanged);

        // ---- 4) Persist the new snapshot as the latest baseline ----
        Cache::put($key, $snap, now()->addDays(7));

        return response()->json([
            'message' => 'List of live monitored data',
            'data'    => $events,
            'meta'    => [
                'site'     => $site,
                'baseline' => false,
                'sources'  => $endpoints,
            ],
        ], 200);
    }


    // -------------- Email Alerts -----------------
    public function emailAlerts(Request $request)
    {
        $data = [
            'activeCount'       => 23,
            'totalCount'        => 75,
            'statusMessage'     => 'Email alerts are being sent daily',
            'notificationCards' => [
                [
                    'title'       => 'Issues Overview Report',
                    'description' => 'The total number of newly discovered issues across the entire audited website.',
                    'icon'        => 'file-lines',
                    'enabled'     => false,
                    'recipients'  => ['type' => 'none'],
                ],
                [
                    'title'       => 'First Site Audit is Complete',
                    'description' => 'Receive an email notification when the first audit of any new website is ready.',
                    'icon'        => 'chart-bar',
                    'enabled'     => true,
                    'recipients'  => ['type' => 'avatar', 'initials' => 'CE'],
                ],
                [
                    'title'       => 'Individual alert for each issue',
                    'description' => 'Receive individual emails for each new issue discovered on the audited website.',
                    'icon'        => 'chart-bar',
                    'enabled'     => false,
                    'recipients'  => ['type' => 'mixed'],
                    'issues'      => [
                        [
                            'name'       => 'H1 tag missing or empty',
                            'enabled'    => true,
                            'recipients' => ['type' => 'none'],
                        ],
                        [
                            'name'       => 'H2 tag missing or empty',
                            'enabled'    => false,
                            'recipients' => ['type' => 'none'],
                        ],
                        [
                            'name'       => 'Title tag missing or empty',
                            'enabled'    => true,
                            'recipients' => ['type' => 'none'],
                        ],
                    ],
                ],
            ],
        ];

        return response()->json([
            'message' => 'Email alerts',
            'data'    => $data,
        ], 200);
    }

    // ------------ Domain Level -------------
    public function domainLevel_11(Request $request)
    {

        $site = rtrim($request->input('url', ''), '/');
        if (!$site) {
            return response()->json(['message' => 'Missing url'], 422);
        }

        $apiKey   = config('services.myaio.crawler_key', 'your_secret_api_key');

        // ---- 1) Pull current snapshots from plugin ----
        $endpoints = [
            'page_insights' => $site . '/wp-json/myaio/v1/psi?key=' . $apiKey,
            'robots_txt' => $site . '/wp-json/myaio/v1/get-robots?api_key=' . $apiKey,
            'check_sitemap' => $site . '/wp-json/myaio/v1/check-sitemap?api_key=' . $apiKey

        ];


        // Helpers to GET and fail softly
        $fetch = function (string $url) {
            try {
                $r = Http::timeout(120)->get($url);
                if ($r->successful()) return $r->json();
            } catch (\Throwable $e) {
            }
            return null;
        };

        // page-insights-details → title, headings, content hash
        if ($psid = $fetch($endpoints['page_insights'])) {

            $FCP = $psid['results']['mobile']['raw']['lighthouseResult']['audits']['first-contentful-paint']['displayValue'];
            $LCP = $psid['results']['mobile']['raw']['lighthouseResult']['audits']['largest-contentful-paint']['displayValue'];
            $TBT = $psid['results']['mobile']['raw']['lighthouseResult']['audits']['total-blocking-time']['displayValue'];
            $CLS = $psid['results']['mobile']['raw']['lighthouseResult']['audits']['cumulative-layout-shift']['displayValue'];
            $SI = $psid['results']['mobile']['raw']['lighthouseResult']['audits']['speed-index']['displayValue'];


            $core_web_vitals = [
                [
                    'first_contentful_paint' => $FCP,
                    'largest_contentful_paint' => $LCP,
                    'total_blocking_time' => $TBT,
                    'cumulative-layout-shift' => $CLS,
                    'speed_index' => $SI,
                ]

            ];
        }
        if ($rtd = $fetch($endpoints['robots_txt'])) {


            $robots = [
                [
                    'title'            => 'Robots.txt',
                    'canonicalUrl'     => $rtd['path'],
                    'sitemapReference' => $rtd['content'],
                ]

            ];
        }
        if ($smd = $fetch($endpoints['check_sitemap'])) {


            $sitmaps = [
                [
                    'title'      => 'XML Sitemaps',
                    'actionText' => 'View XML Sitemaps',
                    'available' => $smd['available'],

                    'stats'      => [
                        ['label' => 'Sitemap Indexes', 'value' => '0'],
                        ['label' => 'Sitemaps',         'value' => '1'],
                        ['label' => 'Sitemap URLs',     'value' => '0'],
                    ],
                ]

            ];
        }
        $payload = [
            'domainData' => [
                'icon'         => 'https://dashboard.myaio.com/icons/indexability.svg',
                'title'        => 'Domain',
                'canonicalUrl' => 'https://allcitycloset.com',
                'httpsStatus'  => [
                    'available' => true,
                    'text'      => 'Available',
                ],
            ],

            'sitemapData' => [],

            'robotsData' => $robots,

            'cruxData' => [
                'icon'          => 'https://dashboard.myaio.com/icons/content-icon.svg',
                'title'         => 'Chrome User Experience Report',
                'noDataMessage' => 'No CRUX data from Google at this time due to insufficient traffic',
            ],

            'domainIssues' => [
                [
                    'id'          => 1,
                    'category'    => 'Sitemap XML',
                    'description' => 'Domain contains inaccessible sitemaps',
                    'count'       => 70,
                    'iconBg'      => 'rgba(244, 67, 67, 0.1)',
                    'iconColor'   => 'rgb(244, 67, 67)',
                    'severity'    => 'error',
                ],
                [
                    'id'          => 2,
                    'category'    => 'Robots TXT',
                    'description' => 'Robots.txt references inaccessible sitemaps',
                    'count'       => 20,
                    'iconBg'      => 'rgba(244, 67, 67, 0.1)',
                    'iconColor'   => 'rgb(244, 67, 67)',
                    'severity'    => 'error',
                ],
                [
                    'id'          => 3,
                    'category'    => 'Domain',
                    'description' => 'Content Security Policy is missing',
                    'count'       => 10,
                    'iconBg'      => 'rgba(244, 67, 67, 0.1)',
                    'iconColor'   => 'rgb(244, 67, 67)',
                    'severity'    => 'error',
                ],
            ],

            'compliantIssues' => [
                [
                    'id'       => 1,
                    'category' => 'Psi Issues',
                    'iconBg'   => 'rgba(31, 172, 71, 0.1)',
                    'iconColor' => 'rgb(31, 172, 71)',
                    'severity' => 'success',
                ],
            ],
            'core_web_vitals' => $core_web_vitals
        ];

        return response()->json([
            'message' => 'Domain audit data',
            'data'    => $payload,

        ], 200);
    }



    private function buildDomainSignals(string $site): array
    {
        $host      = parse_url($site, PHP_URL_HOST) ?: '';
        $rootHttps = "https://{$host}";
        $rootHttp  = "http://{$host}";
        $timeout   = 15;

        $http = fn() => Http::timeout($timeout)
            ->withHeaders([
                'User-Agent' => 'MyAIO-Domain-Audit/1.0',
                'Accept-Encoding' => 'gzip, br, deflate',
            ])
            ->withOptions(['allow_redirects' => ['track_redirects' => true]]);

        $safeHead = function (string $url) use ($http) {
            try {
                return $http()->head($url);
            } catch (\Throwable $e) {
                return null;
            }
        };
        $safeGet = function (string $url) use ($http) {
            try {
                return $http()->get($url);
            } catch (\Throwable $e) {
                return null;
            }
        };
        $finalUrl = function ($resp, string $fallback) {
            if (!$resp) return $fallback;
            $hist = $resp->header('X-Guzzle-Redirect-History') ?? [];
            if (is_string($hist)) $hist = [$hist];
            return count($hist) ? end($hist) : $fallback;
        };
        $norm = fn(string $u) => rtrim(strtolower($u), '/');

        // --- Checks ---
        // 1) Favicon present?
        $faviconOk = false;
        foreach (['/favicon.ico', '/favicon.png', '/favicon.svg'] as $f) {
            $r = $safeHead($rootHttps . $f) ?: $safeHead($rootHttp . $f);
            if ($r && $r->status() < 400) {
                $faviconOk = true;
                break;
            }
        }

        // 2) Soft 404?
        $rand    = '/__aio_' . Str::random(10) . '__';
        $softRes = $safeGet($rootHttps . $rand) ?: $safeGet($rootHttp . $rand);
        $soft404 = $softRes && $softRes->status() === 200;

        // 3) SSL valid?
        $sslRes   = $safeHead($rootHttps) ?: $safeGet($rootHttps);
        $sslValid = $sslRes && $sslRes->status() < 400;

        // 4) Compression?
        $homeResp      = $safeGet($rootHttps) ?: $safeGet($rootHttp);
        $encoding      = $homeResp ? strtolower((string)($homeResp->header('Content-Encoding')[0] ?? '')) : '';
        $compressionOk = in_array($encoding, ['gzip', 'br', 'deflate'], true);

        // 5) HTTP → HTTPS?
        $httpResp     = $safeGet($rootHttp);
        $httpToHttps  = false;
        if ($httpResp) {
            $end = $finalUrl($httpResp, $rootHttp);
            $httpToHttps = Str::startsWith($end, 'https://');
        }

        // 6) CSP present?
        $cspPresent = $homeResp ? $homeResp->hasHeader('Content-Security-Policy') : false;

        // 7) Protocol/WWW variants canonicalize?
        $variants = [$rootHttps, $rootHttp, "https://www.{$host}", "http://www.{$host}"];
        $finals   = [];
        foreach ($variants as $v) {
            $r = $safeGet($v);
            $finals[] = $norm($finalUrl($r, $v));
        }
        $variantCanonicalOk = (count(array_unique($finals)) === 1);

        // --- Map to your schema ---
        $issues = [];
        $compliant = [];

        $addIssue = function ($id, $desc, $count = 1) use (&$issues) {
            $issues[] = [
                'id'        => $id,
                'category'  => 'Domain',
                'description' => $desc,
                'count'     => $count,
                'iconBg'    => 'rgba(244, 67, 67, 0.1)',
                'iconColor' => 'rgb(244, 67, 67)',
                'severity'  => 'error',
            ];
        };
        $addCompliant = function ($id, $label) use (&$compliant) {
            $compliant[] = [
                'id'        => $id,
                'category'  => $label,
                'iconBg'    => 'rgba(31, 172, 71, 0.1)',
                'iconColor' => 'rgb(31, 172, 71)',
                'severity'  => 'success',
            ];
        };

        // Website is missing favicons
        $faviconOk ? $addCompliant(301, 'Favicon present') : $addIssue(301, 'Website is missing favicons', 20);

        // Soft 404's present
        $soft404 ? $addIssue(302, "Soft 404's present", 15) : $addCompliant(302, 'No soft 404s detected');

        // SSL certificate valid
        $sslValid ? $addCompliant(303, 'SSL certificate valid') : $addIssue(303, 'SSL certificate not valid or HTTPS down');

        // Server compression enabled
        $compressionOk ? $addCompliant(304, 'Server compression enabled') : $addIssue(304, 'Server compression not enabled');

        // HTTP redirects to HTTPS protocol
        $httpToHttps ? $addCompliant(305, 'HTTP redirects to HTTPS') : $addIssue(305, 'HTTP does not redirect to HTTPS');

        // Content Security Policy is present
        $cspPresent ? $addCompliant(306, 'Content Security Policy is present') : $addIssue(306, 'Content Security Policy is missing');

        // Protocol/WWW variants redirect to the same place
        $variantCanonicalOk ? $addCompliant(307, 'Protocol/WWW variants unified') : $addIssue(307, 'Protocol/WWW variants do not resolve to the same URL');

        return [
            'issues'          => $issues,
            'compliant'       => $compliant,
            'issuesFound'     => count($issues),
            'compliantCount'  => count($compliant),
        ];
    }

    public function domainLevel(Request $request)
    {
        set_time_limit(300);
        ini_set('max_execution_time', 300);
        $request->validate(['url' => 'required|url']);
        $site   = rtrim($request->input('url'), '/');
        $apiKey = config('services.myaio.crawler_key', 'your_secret_api_key');

        $endpoints = [
            'page_insights' => $site . '/wp-json/myaio/v1/psi?key=' . $apiKey,
            'robots_txt'    => $site . '/wp-json/myaio/v1/robots-txt?key=' . $apiKey,
            'check_sitemap' => $site . '/wp-json/myaio/v1/check-sitemap?key=' . $apiKey,
        ];

        $fetch = function (string $url) {
            try {
                $r = Http::timeout(120)->get($url);
                if ($r->successful()) return $r->json();
            } catch (\Throwable $e) {
            }
            return null;
        };

        // ---------- Core Web Vitals (keep your earlier logic/variable) ----------
        $core_web_vitals = $core_web_vitals ?? [[
            'first_contentful_paint'   => ['display' => null, 'value_ms' => null],
            'largest_contentful_paint' => ['display' => null, 'value_ms' => null],
            'total_blocking_time'      => ['display' => null, 'value_ms' => null],
            'cumulative_layout_shift'  => ['display' => null, 'value'    => null],
            'speed_index'              => ['display' => null, 'value_ms' => null],
            'first_contentful_paint_mobile'   => ['display' => null, 'value_ms' => null],
            'largest_contentful_paint_mobile' => ['display' => null, 'value_ms' => null],
            'total_blocking_time_mobile'      => ['display' => null, 'value_ms' => null],
            'cumulative_layout_shift_mobile'  => ['display' => null, 'value'    => null],
            'speed_index_mobile'              => ['display' => null, 'value_ms' => null],
        ]];

        if ($psid = $fetch($endpoints['page_insights'])) {
            $audits_mobile = Arr::get($psid, 'results.mobile.raw.lighthouseResult.audits', []);
            $audits_desktop = Arr::get($psid, 'results.desktop.raw.lighthouseResult.audits', []);
            $core_web_vitals = [[
                'first_contentful_paint'   => ['display' => Arr::get($audits_desktop, 'first-contentful-paint.displayValue'),   'value_ms' => Arr::get($audits_desktop, 'first-contentful-paint.numericValue')],
                'largest_contentful_paint' => ['display' => Arr::get($audits_desktop, 'largest-contentful-paint.displayValue'), 'value_ms' => Arr::get($audits_desktop, 'largest-contentful-paint.numericValue')],
                'total_blocking_time'      => ['display' => Arr::get($audits_desktop, 'total-blocking-time.displayValue'),      'value_ms' => Arr::get($audits_desktop, 'total-blocking-time.numericValue')],
                'cumulative_layout_shift'  => ['display' => Arr::get($audits_desktop, 'cumulative-layout-shift.displayValue'),  'value'    => Arr::get($audits_desktop, 'cumulative-layout-shift.numericValue')],
                'speed_index'              => ['display' => Arr::get($audits_desktop, 'speed-index.displayValue'),              'value_ms' => Arr::get($audits_desktop, 'speed-index.numericValue')],

                'first_contentful_paint_mobile'   => ['display' => Arr::get($audits_mobile, 'first-contentful-paint.displayValue'),   'value_ms' => Arr::get($audits_mobile, 'first-contentful-paint.numericValue')],
                'largest_contentful_paint_mobile' => ['display' => Arr::get($audits_mobile, 'largest-contentful-paint.displayValue'), 'value_ms' => Arr::get($audits_mobile, 'largest-contentful-paint.numericValue')],
                'total_blocking_time_mobile'      => ['display' => Arr::get($audits_mobile, 'total-blocking-time.displayValue'),      'value_ms' => Arr::get($audits_mobile, 'total-blocking-time.numericValue')],
                'cumulative_layout_shift_mobile'  => ['display' => Arr::get($audits_mobile, 'cumulative-layout-shift.displayValue'),  'value'    => Arr::get($audits_mobile, 'cumulative-layout-shift.numericValue')],
                'speed_index_mobile'              => ['display' => Arr::get($audits_mobile, 'speed-index.displayValue'),              'value_ms' => Arr::get($audits_mobile, 'speed-index.numericValue')],
            ]];
        }

        // ---------- Robots.txt ----------
        $robotsData = [
            'title'            => 'Robots.txt',
            'actionText'       => 'View Robots.txt',
            'iconBg'           => 'rgba(127, 84, 173, 0.1)',
            'iconColor'        => 'rgb(127, 84, 173)',
            'canonicalUrl'     => $site . '/robots.txt',
            'sitemapReference' => null,
            'content'          => null,
        ];
        if ($rtd = $fetch($endpoints['robots_txt'])) {
            // Expected shape: { path: ".../robots.txt", content: "User-agent: * ..." }
            $robotsData['canonicalUrl']     = Arr::get($rtd, 'path', $robotsData['canonicalUrl']);
            $robotsData['content']          = Arr::get($rtd, 'content');
            $robotsData['sitemapReference'] = Arr::first(
                preg_grep('/^sitemap:/i', preg_split('/\r\n|\r|\n/', (string) Arr::get($rtd, 'content', ''), -1, PREG_SPLIT_NO_EMPTY))
            ) ?: null;
        }

        // ---------- Sitemaps (from /check-sitemap) ----------
        $sitemapData = [
            'title'      => 'XML Sitemaps',
            'actionText' => 'View XML Sitemaps',
            'iconBg'     => 'rgba(31, 172, 71, 0.1)',
            'iconColor'  => 'rgb(31, 172, 71)',
            'available'  => false,
            'canonical'  => $site . '/sitemap.xml',
            'stats'      => [
                ['label' => 'Sitemap Indexes', 'value' => 0],
                ['label' => 'Sitemaps',        'value' => 0],
                ['label' => 'Sitemap URLs',    'value' => 0],
            ],
            'files'      => [],   // list of sitemap files w/ url_count
            'checked'    => [],   // what was probed
            // NEW: passthrough fields (preserve existing structure; these are optional extras)
            'message'                => null,
            'previous_sitemap_url'   => null,
            'last_modified'          => null,
            'previous_last_modified' => null,
            'unique_url_count'       => null,
            'folder_children_count'  => null,
            'folder_children_samples' => [],
        ];

        if ($smd = $fetch($endpoints['check_sitemap'])) {
            $available   = (bool) Arr::get($smd, 'available', false);
            $files       = (array) Arr::get($smd, 'sitemaps_found', []);
            $totalUrls   = (int) Arr::get($smd, 'total_url_count', 0);
            $filesCount  = (int) Arr::get($smd, 'sitemap_files_count', 0);
            $indexCount  = collect($files)->where('type', 'sitemapindex')->count(); // keep if plugin ever returns this
            $checked     = (array) Arr::get($smd, 'checked', []);
            $canonical   = Arr::get($smd, 'sitemap_url', $sitemapData['canonical']);

            $sitemapData['available'] = $available;
            $sitemapData['canonical'] = $canonical;
            $sitemapData['stats'] = [
                ['label' => 'Sitemap Indexes', 'value' => $indexCount],   // usually 0 for flat Yoast-like folders
                ['label' => 'Sitemaps',        'value' => $filesCount],
                ['label' => 'Sitemap URLs',    'value' => $totalUrls],
            ];
            $sitemapData['files']   = array_map(function ($f) {
                return [
                    'url'       => Arr::get($f, 'url'),
                    'type'      => Arr::get($f, 'type'),
                    'url_count' => Arr::get($f, 'url_count'),
                ];
            }, $files);
            $sitemapData['checked'] = $checked;
            // ---- NEW: passthrough extras (do not alter existing structure) ----
            $sitemapData['message']                 = Arr::get($smd, 'message');
            $sitemapData['previous_sitemap_url']    = Arr::get($smd, 'previous_sitemap_url');
            $sitemapData['last_modified']           = Arr::get($smd, 'last_modified');
            $sitemapData['previous_last_modified']  = Arr::get($smd, 'previous_last_modified');
            $sitemapData['unique_url_count']        = Arr::get($smd, 'unique_url_count');
            $sitemapData['folder_children_count']   = Arr::get($smd, 'folder_children_count');
            $sitemapData['folder_children_samples'] = (array) Arr::get($smd, 'folder_children_samples', []);

            // Keep the raw payload if useful later
            $raw_data = $smd;
        }
        // dd($raw_data);
        // ---------- Derive Sitemap XML issues for domainIssues ----------
        $inaccessible = 0;
        $empty        = 0;

        foreach ($sitemapData['files'] as $f) {
            $url  = $f['url'] ?? null;
            $type = $f['type'] ?? null;

            if (!$url) {
                $inaccessible++;
                continue;
            }

            // HEAD check for accessibility
            try {
                $head = Http::timeout(120)->head($url);
                if (!$head->successful()) {
                    $inaccessible++;
                    continue;
                }
            } catch (\Throwable $e) {
                $inaccessible++;
                continue;
            }

            // Empty only applies to urlset (leaf) sitemaps
            if ($type === 'urlset') {
                $count = is_numeric($f['url_count']) ? (int) $f['url_count'] : null;
                if ($count === null || $count === 0) $empty++;
            }
        }

        // Compose the issue row
        $smTotalProblems = ($sitemapData['available'] ? 0 : 1) + $inaccessible + $empty;

        $domainSitemapIssue = [
            'id'          => 1,
            'category'    => 'Sitemap XML',
            'description' => $sitemapData['available']
                ? "Sitemaps issues: {$inaccessible} inaccessible, {$empty} empty"
                : 'No sitemap found at the expected locations',
            'count'       => $smTotalProblems,
            'iconBg'      => 'rgba(244, 67, 67, 0.1)',
            'iconColor'   => 'rgb(244, 67, 67)',
            'severity'    => $smTotalProblems > 0 ? 'error' : 'success',
        ];
        // --- ROBOTS.TXT ISSUES (for domainIssues row) ---
        $rbInaccessible = 0;
        $rbEmpty        = 0;
        $rbNoSitemapRef = 0;
        $rbMismatch     = 0;
        $rbBlockAll     = 0;

        $descBits = [];

        // 2) Empty / missing content
        if (empty($robotsData['content'])) {
            $rbEmpty++;
            $descBits[] = 'robots.txt is empty';
        }

        // 3) Missing Sitemap reference (only flag if your site actually has a sitemap)
        $hasSitemap = (bool) Arr::get($smd, 'available', false);
        $declaredSitemapUrl = null;
        if (!empty($robotsData['content'])) {
            if (preg_match('/^\s*sitemap\s*:\s*(\S+)/im', $robotsData['content'], $m)) {
                $declaredSitemapUrl = $m[1];
            }
        }
        if ($hasSitemap && !$declaredSitemapUrl) {
            $rbNoSitemapRef++;
            $descBits[] = 'robots.txt missing Sitemap reference';
        }

        // 4) Mismatch between robots “Sitemap:” and detected sitemap URL
        $detectedSitemapUrl = Arr::get($smd, 'sitemap_url');
        if ($declaredSitemapUrl && $detectedSitemapUrl) {
            // compare hosts + path loosely
            $declHost = parse_url($declaredSitemapUrl, PHP_URL_HOST);
            $detHost  = parse_url($detectedSitemapUrl, PHP_URL_HOST);
            if (!Str::is($detHost, $declHost)) {
                $rbMismatch++;
                $descBits[] = 'Sitemap host differs from detected sitemap';
            }
        }
        // 5) Overly broad blocking (Disallow: /) for all user agents
        if (!empty($robotsData['content']) && preg_match('/User-agent:\s*\*\s*[\s\S]*?Disallow:\s*\/\b/i', $robotsData['content'])) {
            $rbBlockAll++;
            $descBits[] = 'robots.txt blocks all crawling for *';
        }

        $robotsProblems = $rbInaccessible + $rbEmpty + $rbNoSitemapRef + $rbMismatch + $rbBlockAll;

        $robotsIssueRow = [
            'id'          => 2,
            'category'    => 'Robots TXT',
            'description' => $robotsProblems
                ? $descBits
                : 'robots.txt looks OK',
            'count'       => $robotsProblems,
            'iconBg'      => $robotsProblems ? 'rgba(244, 67, 67, 0.1)' : 'rgba(31,172,71,0.1)',
            'iconColor'   => $robotsProblems ? 'rgb(244, 67, 67)'       : 'rgb(31, 172, 71)',
            'severity'    => $robotsProblems ? 'error' : 'success',
        ];

        //_______Domain Errors_________
        $domainSignals = $this->buildDomainSignals($site);
        // ---- Merge Logic ----
        $domain_issues_array = [];
        $i = 0;
        $count_issues = 0;
        $domain_issue_signals = array_values($domainSignals['issues']);
        foreach ($domain_issue_signals as $x) {
            $domain_issues_array[$i] = $x['description'];
            $count_issues = $count_issues + $x['count'];
            $i++;
        }
        $merged = [
            "id" => 3, // or you can use Str::uuid() if you want a unique ID
            "category" => "Domain",
            // "description" => implode(", ", $domain_issues_array),
            "description" => $domain_issues_array,
            "count" => $count_issues, // total number of merged elements
            // "severity" => $issues[0]['severity'] ?? 'error',
        ];
        // ---------- Final payload ----------
        $payload = [
            'domainData' => [
                'icon'         => 'https://dashboard.myaio.com/icons/indexability.svg',
                'title'        => 'Domain',
                'canonicalUrl' => $site,
                'httpsStatus'  => [
                    'available' => Str::startsWith($site, 'https://'),
                    'text'      => Str::startsWith($site, 'https://') ? 'Available' : 'Not available',
                ],
            ],
            'sitemapData'     => $sitemapData,
            'robotsData'      => $robotsData,
            'domainIssues'    => array_values(array_filter([
                $domainSitemapIssue,
                $robotsIssueRow,
                $merged,
                // …plus your Robots/Domain issues you build elsewhere
            ])),
            'domainIssues_details'    => array_values($domainSignals['issues']),
            'compliantIssues' => array_values($domainSignals['compliant']),
            'core_web_vitals' => $core_web_vitals,
        ];

        return response()->json([
            'message' => 'Domain audit data',
            'data'    => $payload,
            'meta'    => [
                'sources' => $endpoints,
                'domain_summary' => [
                    'issues_found'     => $domainSignals['issuesFound'],
                    'compliant_count'  => $domainSignals['compliantCount'],
                ],
            ]
        ], 200);
    }
}
