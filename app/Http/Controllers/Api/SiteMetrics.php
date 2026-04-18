<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class SiteMetrics extends Controller
{
    // All. Sites
    // Site Explorer
    public function siteExplorer(Request $request)
    {
        $entries = [
            [
                "domain"        => "nomorewrinkles.ca",
                "country"       => "United States",
                "flag"          => "https://flagcdn.com/us.svg",
                "favicon"       => "https://t1.gstatic.com/faviconV2?client=SOCIAL&type=FAVICON&url=https://nomorewrinkles.ca&size=64",
                "domainPower"   => 21,
                "backlinks"     => 183,
                "orgKeywords"   => 30,
                "orgTraffic"    => 0,
                "paidKeywords"  => 0,
                "paidTraffic"   => 0,
            ],
            [
                "domain"        => "shevonspencerealtor.com",
                "country"       => "United States",
                "flag"          => "https://flagcdn.com/us.svg",
                "favicon"       => "https://t1.gstatic.com/faviconV2?client=SOCIAL&type=FAVICON&url=https://shevonspencerealtor.com&size=64",
                "domainPower"   => 3,
                "backlinks"     => 110,
                "orgKeywords"   => 0,
                "orgTraffic"    => 0,
                "paidKeywords"  => 0,
                "paidTraffic"   => 0,
            ],
        ];

        return response()->json([
            'message' => 'List of Site Explorer entries',
            'data'    => $entries,
        ], 200);
    }

    // ------ Pages -------
    // Organic Pages
    public function organicPages(Request $request)
    {
        $pages = [
            [
                'url'             => 'https://www.nomorewrinkles.ca/reveal-your-true-glow-the-art-of-laser-hair-removal',
                'organicKeywords' => 12,
                'paidKeywords'    => 0,
                'traffic'         => '5.4%',
                'backlinksCount'  => 8,
            ],
            [
                'url'             => 'https://www.nomorewrinkles.ca/anti-aging-serums-unveiled',
                'organicKeywords' => 8,
                'paidKeywords'    => 0,
                'traffic'         => '3.1%',
                'backlinksCount'  => 5,
            ],
        ];

        return response()->json([
            'message' => 'List of organic pages',
            'data'    => $pages,
        ], 200);
    }

    // Paid pages
    public function paidPages(Request $request)
    {
        $pages = [
            [
                'url'         => 'https://www.example.com/spring-sale',
                'traffic'     => '3.3%',
                'adsKeywords' => 7,
                'backlinks'   => 0,
            ],
            [
                'url'         => 'https://www.example.com/launch-offer',
                'traffic'     => '1.8%',
                'adsKeywords' => 12,
                'backlinks'   => 2,
            ],
        ];

        return response()->json([
            'message' => 'List of paid pages',
            'data'    => $pages,
        ], 200);
    }

    // Position Changes
    public function organicPositionChanges(Request $request)
    {
        $stats = [
            'allPositionChanges' => 299,
            'traffic'            => '165.2K',
            'improved'           => 144,
            'declined'           => 155,
        ];

        $rows = [
            [
                'keyword'             => 'podium',
                'searchIntent'        => 'N',
                'previousPosition'    => 2,
                'currentPosition'     => 2,
                'positionChange'      => 0,
                'serpFeaturesCount'   => 1,
                'traffic'             => '2.3k',
                'monthlySearchVolume' => '90.5K',
                'cpc'                 => '$5.2',
                'keywordDifficulty'   => 72,
                'url'                 => 'https://podium.com/',
                'serpFeatureIcon'     => 'comment-dots',
            ],
            [
                'keyword'             => 'how to add admin to facebook page',
                'searchIntent'        => 'I',
                'previousPosition'    => null,
                'currentPosition'     => 1,
                'positionChange'      => 'new',
                'serpFeaturesCount'   => 0,
                'traffic'             => '1.3k',
                'monthlySearchVolume' => '5.4K',
                'cpc'                 => '$0',
                'keywordDifficulty'   => 38,
                'url'                 => 'https://www.podium.com/article/how-to-add-admin',
                'serpFeatureIcon'     => null,
            ],
        ];

        return response()->json([
            'message' => 'List of organic position changes',
            'stats'   => $stats,
            'data'    => $rows,
        ], 200);
    }

    // ----- BackLinks
    // Stats Overview
    public function backlinksStats(Request $request)
    {
        $stats = [
            'backlinks'        => '286.2K',
            'referringDomains' => '12.2K',
            'referringIps'     => '10.6K',
        ];

        $chart = [
            [
                'period'         => 'Nov 25 2024',
                'newLinks'       => 1200,
                'newRefDomains'  => 45,
                'lostRefDomains' => 20,
                'lostLinks'      => 300,
            ],
            [
                'period'         => 'Dec 09 2024',
                'newLinks'       => 2300,
                'newRefDomains'  => 60,
                'lostRefDomains' => 25,
                'lostLinks'      => 410,
            ],
            [
                'period'         => 'Apr 21 - 28, 2025',
                'newLinks'       => 3506,
                'newRefDomains'  => 78,
                'lostRefDomains' => 34,
                'lostLinks'      => 842,
            ],
        ];

        return response()->json([
            'message' => 'Backlinks overview',
            'stats'   => $stats,
            'chart'   => $chart,
        ], 200);
    }

    // Backlinks List
    public function backlinksList(Request $request)
    {
        $data = [
            [
                'dp'       => 47,
                'source'   => [
                    'pageTitle' => 'Instatus – Get a quick & beautiful status page!',
                    'url'       => 'https://instatus.com/',
                    'meta'      => 'Mobile friendly',
                ],
                'extLinks' => 15,
                'intLinks' => 33,
                'target'   => [
                    'url'        => 'https://podium.com/',
                    'anchorType' => 'Text',
                ],
                'firstSeen' => '2024-08-23',
                'lastSeen'  => '2025-06-30',
            ],
            [
                'dp'       => null,
                'source'   => [
                    'pageTitle' => "The Bedding Conference – The Bedding Industry's Premier Event",
                    'url'       => 'https://www.beddingconference.com/',
                    'meta'      => 'EN | Mobile friendly',
                ],
                'extLinks' => 31,
                'intLinks' => 23,
                'target'   => [
                    'url'        => 'https://podium.com/',
                    'anchorType' => 'Lost',
                ],
                'firstSeen' => '2024-05-09',
                'lastSeen'  => '2025-01-30',
            ],
        ];

        return response()->json([
            'message' => 'List of backlinks',
            'data'    => $data,
        ], 200);
    }

    // -------------- Keywords ----------------

    // Organic Keywords
    public function metricsOrganicKeywords(Request $request)
    {
        $stats = [
            'organicKeywords'    => 1,
            'organicTraffic'     => '0',
            'organicTrafficCost' => '$0',
        ];

        $rows = [
            [
                'keyword'             => 'laser hair removal burlington ontario',
                'searchIntent'        => 'C',
                'prevPosition'        => null,
                'currPosition'        => 68,
                'difference'          => null,
                'serpFeatureCount'    => 1,
                'traffic'             => 0,
                'monthlySearchVolume' => 90,
                'cpc'                 => 0,
                'keywordDifficulty'   => 22,
                'url'                 => 'https://www.nomorewrinkles.ca/reveal-your-true-glow-the-art-of-laser-hair-removal',
                'serpFeatureTypes'    => 2,
            ],
            [
                'keyword'             => 'how to add admin to facebook page',
                'searchIntent'        => 'I',
                'prevPosition'        => null,
                'currPosition'        => 1,
                'difference'          => 'new',
                'serpFeatureCount'    => 0,
                'traffic'             => 1.3,
                'monthlySearchVolume' => 5.4,
                'cpc'                 => 0,
                'keywordDifficulty'   => 38,
                'url'                 => 'https://www.podium.com/article/how-to-add-admin',
                'serpFeatureTypes'    => 0,
            ],
        ];

        return response()->json([
            'message' => 'Organic keywords stats',
            'stats'   => $stats,
            'data'    => $rows,
        ], 200);
    }

    // Subdomains
    public function organicSubdomains(Request $request)
    {
        $stats = [
            'total' => 1,
        ];

        $data = [
            [
                'subdomain'    => 'www.nomorewrinkles.ca',
                'trafficShare' => '0%',
                'keywords'     => 1,
            ],
        ];

        return response()->json([
            'message' => 'List of organic subdomains',
            'stats'   => $stats,
            'data'    => $data,
        ], 200);
    }

    // Competitors
    public function competitorResults(Request $request)
    {
        $stats = [
            "competitors" => 30406,
            "keywords"    => 1289430,
            "traffic"     => "1.5M",
            "trafficCost" => "$3.2M",
        ];

        $rows = [
            [
                'domain'                => 'text-em-all.com',
                'domainUrl'             => '#',
                'competitionLevel'      => '14%',
                'competitionLevelLabel' => '14%',
                'commonKeywords'        => '1K',
                'seKeywords'            => '24K',
                'traffic'               => '42K',
                'trafficCost'           => '$479K',
            ],
            [
                'domain'                => 'slicktext.com',
                'domainUrl'             => '#',
                'competitionLevel'      => '11%',
                'competitionLevelLabel' => '11%',
                'commonKeywords'        => '2K',
                'seKeywords'            => '29K',
                'traffic'               => '72K',
                'trafficCost'           => '$224K',
            ],
        ];

        return response()->json([
            'message' => 'Domain competition rows',
            'stats'   => $stats,
            'data'    => $rows,
        ], 200);
    }

    private function calculateMenuSeoScore(array $results): array
    {
        $withSub = 0;
        $without = 0;

        foreach ($results as $menu) {
            if (!empty($menu['has_submenu'])) {
                $withSub++;
            } else {
                $without++;
            }
        }

        // New rule: if at least one submenu exists → 2 points, else 0
        $final = ($withSub > 0) ? 2.0 : 0.0;

        return [
            // kept for compatibility/inspection (not used for scoring now)
            'hierarchy_score'         => 0.0,
            'consistency_score'       => 0.0,

            // useful breakdown
            'menus_with_submenus'     => $withSub,
            'menus_without_submenus'  => $without,

            // actual score (0–2)
            'final_score'             => $final,
        ];
    }

    private function getGoogleIndexCountViaSerpApi(string $domain): array
    {
        $apiKey = config('services.serpapi.key', env('SERPAPI_KEY', ''));
        if (empty($apiKey)) {
            return ['count' => 0, 'status' => 'error', 'error' => 'Missing SERPAPI key'];
        }

        $q = "site:$domain";
        $cacheKey = 'sm:serpapi:index:' . md5($q . '|' . $apiKey);
        return Cache::remember($cacheKey, now()->addDay(), function () use ($q, $apiKey) {
            try {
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

                // Prefer Google's reported total_results (commented in your code). Fallback to count of organic results.
                $total = (int) data_get($json, 'search_information.total_results', 0);
                if ($total === 0) {
                    $total = (int) count(data_get($json, 'organic_results', []));
                }

                return [
                    'count'   => $total,
                    'status'  => 'ok',
                    'payload' => [
                        'query'  => $q,
                        'source' => 'serpapi',
                    ],
                ];
            } catch (\Throwable $e) {
                return ['count' => 0, 'status' => 'error', 'error' => $e->getMessage()];
            }
        });
    }

    /**
     * Call DataForSEO OnPage API and return the onpage_score (0–100)
     */
    private function fetchOnPageScore(string $url): ?float
    {
        $login    = env('DATAFORSEO_LOGIN');
        $password = env('DATAFORSEO_PASSWORD');

        if (empty($login) || empty($password)) {
            return null; // credentials missing
        }

        $cacheKey = 'sm:dataforseo:onpage:' . md5($url . '|' . $login);
        return Cache::remember($cacheKey, now()->addHours(12), function () use ($login, $password) {
            try {
                $response = Http::withHeaders([
                    'Authorization' => 'Basic ' . base64_encode($login . ':' . $password),
                    'Content-Type'  => 'application/json',
                ])->post(
                    'https://api.dataforseo.com/v3/on_page/instant_pages',
                    [
                        [
                            "url"               => "https://example.com",   // ✅ Must be absolute
                            "enable_javascript" => true
                        ]
                    ]
                );

                if (!$response->successful()) {
                    return null;
                }

                $json = $response->json();
                return data_get($json, 'tasks.0.result.0.items.0.onpage_score');
            } catch (\Throwable $e) {
                return null;
            }
        });
    }

    private function fetchWebsiteContentReviewScore(string $url): ?int
    {
        $apiKey = env('OPENAI_API_KEY2');

        if (empty($apiKey)) {
            return null; // no key configured
        }

        $prompt = "Role: Act as a senior SEO expert with 10+ years of experience auditing websites across multiple industries. "
            ."Be strict and unbiased in your evaluation.\n"
            ."Task: Analyze the full content of the provided URL {$url} from an SEO and content optimization perspective.\n"
            ."Instructions:\n"
            ."1. Meta Elements (Weight: 10 points)\n"
            ."• Review the meta title and meta description.\n"
            ."• Check if they are relevant to the page content, use target keywords naturally, and are optimized for CTR.\n"
            ."• Score out of 10.\n"
            ."2. Tone & Relevance (Weight: 10 points)\n"
            ."• Read the headings and body content.\n"
            ."• Identify the tone and judge if it is appropriate for the business type.\n"
            ."• Score out of 10.\n"
            ."3. Keyword Analysis & Usage (Weight: 10 points)\n"
            ."• Evaluate keyword usage, coverage of related terms, and natural placement.\n"
            ."• Score out of 10.\n"
            ."4. Final Scoring (Out of 30)\n"
            ."Present the final output clearly with a line starting with 'Total Score: X/30'.";

        $cacheKey = 'sm:openai:website-review:' . md5($url . '|' . substr($prompt, 0, 100));
        return Cache::remember($cacheKey, now()->addDay(), function () use ($apiKey, $prompt) {
            try {
                $response = Http::withHeaders([
                    'Authorization' => "Bearer {$apiKey}",
                    'Content-Type'  => 'application/json',
                ])->timeout(60)->post('https://api.openai.com/v1/responses', [
                    'model' => 'o4-mini',
                    'input' => $prompt,
                ]);

                if (!$response->successful()) {
                    return null;
                }

                $rawText = data_get($response->json(), 'output.1.content.0.text', '');

                if (preg_match('/Total Score:\s*(\d+)\s*\/\s*30/i', $rawText, $m)) {
                    return (int) $m[1]; // e.g. returns 17
                }

                return null;
            } catch (\Throwable $e) {
                return null;
            }
        });
    }

    public function overview(Request $request)
    {
        // -------------------- Scores --------------------
        $RobotsScore                = 0; //10
        $SitemapScore               = 0; //10
        // h1,h2,h3 these all three holds 10m points collactively
        $H1                         = 0; //3.34
        $H2                         = 0; //3.33
        $H3                         = 0; //3.33
        $Onpagecontentrelevance     = 0; //10
        $Backlinkscount             = 0; //10
        $DomainAuthority            = 0; //8
        $PageAuthority              = 0; //8
        $SpamScore                  = 0; // agr less than 1% hy to 7 score ni to 0
        $SchemaScore                = 0;
        $SSLCertificate             = 0; //agr valid to 3
        $HeaderFooterparameterchecks= 0; //2
        $KnowledgeGraph             = 0; //2
        $IndexScore                 = 0; //2
        $Imageoptimization          = 0; //2
        $URLSlug                    = 0; //2
        $MenuStructure              = 0; //2
        $SocialMediaLinks           = 0; //2
        $AMPSpeedMobileOptimization = 0; //5

        try {
            $baseWebsite = $request->website ?? "https://demo2.myaiosamplewebs.com";
            $bertKeyword = trim((string) $request->input('keyword', ''));
            $forceRefresh = (bool) $request->boolean('force_refresh', false);

            // ---- TTL presets ----
            $ttl15m = now()->addMinutes(15);
            $ttl30m = now()->addMinutes(30);
            $ttl6h  = now()->addHours(6);
            $ttl12h = now()->addHours(12);
            $ttl24h = now()->addDay();

            // ---- Top-level cache for the whole overview (fast path) ----
            $finalCacheKey = 'sm:overview:' . md5($baseWebsite . '|' . $bertKeyword);
            if (!$forceRefresh) {
                $cachedFinal = Cache::get($finalCacheKey);
                if ($cachedFinal) {
                    return response()->json($cachedFinal, 200);
                }
            }
            while (!$bertKeyword) {
                $generateKeyowordWithAi = $this->generateKeyWordsWithOfDoamin($baseWebsite);
                $data = $generateKeyowordWithAi->getData(true);

                $resultString = $data['result'] ?? null;
                $jsonEncodedData = $resultString ? json_decode($resultString, true) : [];

                $primaryKeywords = $jsonEncodedData['primary_keywords'] ?? [];

                if (!empty($primaryKeywords)) {
                    $bertKeyword = $primaryKeywords[0] ?? null;
                }
            }
            // dd($baseWebsite);

            // -------------------- BERT Relevance Score (SEO Review Tools) — added --------------------
            $bertDetails = [
                'endpoint' => 'https://api.seoreviewtools.com/bert-score/',
                'url'      => $baseWebsite,
                'keyword'  => null,
                'status'   => 'skipped',
                'score'    => null,
                'points'   => 0,
                'label'    => null,
                'raw'      => null,
                'error'    => null,
            ];

            $bertApiKey = config('services.seoreviewtools.key', env('SEO_REVIEW_TOOLS_KEY', '87384oelj-dglk3943-85dogki34t5pog'));

            if (!empty($bertApiKey) && !empty($bertKeyword)) {
                $bertDetails['keyword'] = $bertKeyword;

                $bertCacheKey = 'sm:bert:' . md5($baseWebsite . '|' . $bertKeyword . '|' . $bertApiKey);
                $bertDetails = Cache::remember($bertCacheKey, $ttl24h, function () use ($baseWebsite, $bertKeyword, $bertApiKey, $bertDetails) {
                    try {
                        $bertResp = Http::timeout(25)->get('https://api.seoreviewtools.com/bert-score/', [
                            'url'     => $baseWebsite,
                            'keyword' => $bertKeyword,
                            'key'     => $bertApiKey,
                        ]);

                        if ($bertResp->ok()) {
                            $bj = $bertResp->json();

                            if (($bj['status'] ?? null) === 'ok') {
                                $inner = $bj['data']['data'] ?? [];
                                $score = isset($inner['BERT score']) ? (float) $inner['BERT score'] : null;
                                $label = $inner['label'] ?? null;

                                if ($score !== null) {
                                    $points = (int) floor(max(0.0, min(1.0, $score)) * 10.0);

                                    $bertDetails['status'] = 'ok';
                                    $bertDetails['score']  = $score;
                                    $bertDetails['points'] = $points;
                                    $bertDetails['label']  = $label;
                                } else {
                                    $bertDetails['status'] = 'error';
                                    $bertDetails['error']  = 'BERT score missing in response.';
                                }

                                $bertDetails['raw'] = [
                                    'tool'    => $bj['data']['tool name'] ?? null,
                                    'keyword' => $bj['data']['keyword'] ?? null,
                                    'data'    => $inner,
                                ];
                                if (isset($bertDetails['raw']['data']['content'])) {
                                    unset($bertDetails['raw']['data']['content']);
                                }
                            } else {
                                $bertDetails['status'] = 'error';
                                $bertDetails['error']  = $bj['error message'] ?? 'API returned non-ok status';
                                $bertDetails['raw']    = $bj;
                            }
                        } else {
                            $bertDetails['status'] = 'error';
                            $bertDetails['error']  = 'HTTP ' . $bertResp->status();
                        }
                    } catch (\Throwable $e) {
                        $bertDetails['status'] = 'error';
                        $bertDetails['error']  = $e->getMessage();
                    }
                    return $bertDetails;
                });

                // Map to your variable
                if (($bertDetails['status'] ?? '') === 'ok' && isset($bertDetails['points'])) {
                    $Onpagecontentrelevance = (int) $bertDetails['points'];
                }
            } else {
                $bertDetails['status']  = 'skipped';
                $bertDetails['error']   = empty($bertKeyword)
                    ? 'Missing request keyword (use ?keyword=your+phrase).'
                    : 'Missing SEO Review Tools API key.';
            }
            // -------------------- end BERT Relevance Score (SEO Review Tools) --------------------

            // -------------------- 1. Robots.txt --------------------
            $robotsUrl  = $baseWebsite . "/wp-json/myaio/v1/get-robots?api_key=your_secret_api_key";
            $robotsResp = Cache::remember('sm:robots:' . md5($robotsUrl), $ttl12h, function () use ($robotsUrl) {
                try {
                    $r = Http::get($robotsUrl);
                    return $r->ok() ? $r->json() : [];
                } catch (\Throwable $e) {
                    return [];
                }
            });

            $robotsMatchDetails = [
                'Disallow'  => [],
                'Allow'     => [],
                'Sitemaps'  => [],
                'Structure' => 'missing',
            ];

            if (!empty($robotsResp['content'])) {
                $RobotsScore += 5; // robots.txt found
                $robotsTxt    = $robotsResp['content'];

                // Parse lines into directives (case-insensitive; trims; ignores comments)
                $lines      = preg_split('/\r\n|\r|\n/', $robotsTxt);
                $directives = [];
                foreach ($lines as $line) {
                    $line = trim($line);
                    if ($line === '' || Str::startsWith(ltrim($line), '#')) {
                        continue;
                    }
                    // Support "Sitemap", "SiteMap", etc.
                    if (preg_match('/^(User-agent|Disallow|Allow|Sitemap)\s*:\s*(.*)$/i', $line, $m)) {
                        $key                = strtolower($m[1]);
                        $val                = trim($m[2]);
                        $directives[$key][] = $val;
                    }
                }

                // Expected rules (from your new structure)
                $expectedDisallow = [
                    '/wp-admin/',
                    '/wp-includes/',
                    '/readme.html',
                    '/license.txt',
                    '/?s=',
                    '/search/',
                    '/feed/',
                    '/comments/feed/',
                    '/tag/',
                    '/author/',
                    '/archives/',
                ];
                $expectedAllow = [
                    '/wp-admin/admin-ajax.php',
                    '/*.css$',     // Google/major bots support wildcards
                    '/*.js$',
                    '/wp-content/uploads/',
                ];

                // Check Disallow rules
                $disallowFound = 0;
                foreach ($expectedDisallow as $rule) {
                    $exists = !empty($directives['disallow']) && collect($directives['disallow'])->contains(function ($v) use ($rule) {
                        // case-insensitive, exact match on value
                        return strcasecmp($v, $rule) === 0;
                    });
                    $robotsMatchDetails['Disallow'][$rule] = $exists ? 'match' : 'missing';
                    if ($exists) {
                        $disallowFound++;
                    }
                }

                // Check Allow rules (wildcards allowed)
                $allowFound = 0;
                foreach ($expectedAllow as $rule) {
                    $exists = !empty($directives['allow']) && collect($directives['allow'])->contains(function ($v) use ($rule) {
                        return strcasecmp($v, $rule) === 0;
                    });
                    $robotsMatchDetails['Allow'][$rule] = $exists ? 'match' : 'missing';
                    if ($exists) {
                        $allowFound++;
                    }
                }

                // Check Sitemap(s) — accept any "Sitemap:" line that has a URL
                $sitemaps = $directives['sitemap'] ?? [];
                // record them
                foreach ($sitemaps as $sm) {
                    $robotsMatchDetails['Sitemaps'][] = $sm;
                }
                $hasSitemapUrl = collect($sitemaps)->contains(function ($v) {
                    return Str::startsWith(strtolower($v), ['http://', 'https://']);
                });

                // Structure bonus: all expected Disallow & Allow present + at least one Sitemap URL
                $structureMatches = ($disallowFound === count($expectedDisallow))
                    && ($allowFound === count($expectedAllow))
                    && $hasSitemapUrl;

                if ($structureMatches) {
                    $RobotsScore += 10;
                    $robotsMatchDetails['Structure'] = 'fully matched';
                } else {
                    $robotsMatchDetails['Structure'] = 'partial';
                }
            }

            // -------------------- 2. Sitemap --------------------
            $sitemapUrl  = $baseWebsite . "/wp-json/myaio/v1/check-sitemap?key=your_secret_api_key";
            $sitemapBody = Cache::remember('sm:sitemap:' . md5($sitemapUrl), $ttl6h, function () use ($sitemapUrl) {
                try {
                    $r = Http::get($sitemapUrl);
                    return $r->successful() ? $r->body() : null;
                } catch (\Throwable $e) {
                    return null;
                }
            });

            $sitemapMatchDetails = [];
            $totalSiteMapUrlCount = 0;

            if (!is_null($sitemapBody)) {
                $body = trim($sitemapBody);

                // Try JSON first (API may return {"available": false})
                $json = json_decode($body, true);

                if (json_last_error() === JSON_ERROR_NONE) {
                    $sitemapMatchDetails['jsonResponse'] = $json;
                    if (!empty($json['available']) && $json['available'] === true) {
                        $SitemapScore += 5; // found
                        $totalSiteMapUrlCount = (int) ($sitemapMatchDetails['jsonResponse']['total_url_count'] ?? 0);
                        $sitemapMatchDetails['Structure'] = "valid (from API)";
                    } else {
                        $sitemapMatchDetails['Structure'] = "not found (from API)";
                    }
                } elseif (Str::startsWith($body, '<')) {
                    // XML response
                    $xml = @simplexml_load_string($body);
                    if ($xml && $xml->getName() === "urlset") {
                        $SitemapScore += 5; // found
                        $urlCount  = 0;
                        $validUrls = 0;

                        foreach ($xml->url as $u) {
                            $urlCount++;
                            $loc        = (string) $u->loc;
                            $lastmod    = (string) $u->lastmod;
                            $changefreq = (string) $u->changefreq;
                            $priority   = (string) $u->priority;

                            $sitemapMatchDetails['urlset'][] = [
                                'loc'        => $loc,
                                'lastmod'    => $lastmod,
                                'changefreq' => $changefreq,
                                'priority'   => $priority,
                            ];

                            // Check required fields present
                            if (!empty($loc) && !empty($lastmod) && !empty($changefreq) && !empty($priority)) {
                                $validUrls++;
                            }
                        }

                        // If all <url> entries are valid → award structure points
                        if ($urlCount > 0 && $urlCount === $validUrls) {
                            $SitemapScore += 10;
                            $sitemapMatchDetails['Structure'] = "fully matched";
                        } else {
                            $sitemapMatchDetails['Structure'] = "partial (some <url> missing fields)";
                        }
                    } else {
                        $sitemapMatchDetails['error'] = "Invalid XML sitemap format";
                    }
                } else {
                    $sitemapMatchDetails['error'] = "Invalid sitemap response format (not JSON or XML)";
                }
            } else {
                $totalSiteMapUrlCount = 0;
            }

            // -------------------- 3. Schema Markup --------------------
            $schemaUrl  = $baseWebsite . "/wp-json/myaio/v1/generate-schema";
            $schemaBody = Cache::remember('sm:schema:' . md5($schemaUrl), $ttl12h, function () use ($schemaUrl) {
                try {
                    $r = Http::get($schemaUrl);
                    return $r->successful() ? $r->body() : null;
                } catch (\Throwable $e) {
                    return null;
                }
            });

            $schemaMatchDetails = [];
            if (!is_null($schemaBody)) {
                $schemaArr = json_decode($schemaBody, true);

                if (json_last_error() === JSON_ERROR_NONE && !empty($schemaArr['count']) && $schemaArr['count'] > 0) {
                    $SchemaScore += 2.5; // schema found

                    $schemas = $schemaArr['schemas'];
                    $matched = false;    // did we find a LocalBusiness that matches the sample?

                    // Helpers
                    $has = function (array $arr, string $key) {
                        return array_key_exists($key, $arr) && $arr[$key] !== '' && $arr[$key] !== null;
                    };
                    $get = function (array $arr, string $key, $default = null) {
                        return array_key_exists($key, $arr) ? $arr[$key] : $default;
                    };

                    foreach ($schemas as $idx => $schema) {
                        // Handle @type being string or array
                        $type  = $schema['@type'] ?? null;
                        $types = is_array($type) ? $type : [$type];

                        if (!in_array('LocalBusiness', $types, true)) {
                            continue; // skip non-LocalBusiness
                        }

                        // Start collecting per-field match info
                        $detail = [
                            '@context'                  => 'missing',
                            '@type'                     => 'missing',
                            'name'                      => 'missing',
                            'description'               => 'missing',
                            'url'                       => 'missing',
                            'logo'                      => 'missing',
                            'image'                     => 'missing',
                            'telephone'                 => 'missing',
                            'priceRange'                => 'missing',
                            'address'                   => [
                                'streetAddress'   => 'missing',
                                'addressLocality' => 'missing',
                                'addressRegion'   => 'missing',
                                'postalCode'      => 'missing',
                                'addressCountry'  => 'missing',
                            ],
                            'geo'                       => [
                                'latitude'  => 'missing',
                                'longitude' => 'missing',
                            ],
                            'openingHoursSpecification' => 'missing',
                            'sameAs'                    => 'missing',
                            // Optional-but-in-sample
                            'aggregateRating'           => [
                                'ratingValue' => 'missing',
                                'reviewCount' => 'missing',
                            ],
                            'serviceArea'               => [
                                'geo' => [
                                    'geoMidpoint' => [
                                        'latitude'  => 'missing',
                                        'longitude' => 'missing',
                                    ],
                                    'geoRadius' => 'missing',
                                ],
                            ],
                            'areaServed'                => [
                                'name' => 'missing',
                            ],
                            'Structure'                 => 'partial',
                        ];

                        // Top-level basics
                        if ($has($schema, '@context')) {
                            $detail['@context'] = 'match';
                        }
                        if (in_array('LocalBusiness', $types, true)) {
                            $detail['@type'] = 'match';
                        }
                        foreach (['name', 'description', 'url', 'logo', 'image', 'telephone', 'priceRange'] as $k) {
                            if ($has($schema, $k)) {
                                $detail[$k] = 'match';
                            }
                        }

                        // Address block
                        $address = $get($schema, 'address', []);
                        if (is_array($address)) {
                            foreach (['streetAddress', 'addressLocality', 'addressRegion', 'postalCode', 'addressCountry'] as $k) {
                                if ($has($address, $k)) {
                                    $detail['address'][$k] = 'match';
                                }
                            }
                        }

                        // Geo: allow either top-level "geo" OR serviceArea.geo.geoMidpoint
                        $geo   = $get($schema, 'geo', []);
                        $latOk = false;
                        $lngOk = false;
                        if (is_array($geo)) {
                            if ($has($geo, 'latitude')) {
                                $detail['geo']['latitude'] = 'match';
                                $latOk                      = true;
                            }
                            if ($has($geo, 'longitude')) {
                                $detail['geo']['longitude'] = 'match';
                                $lngOk                      = true;
                            }
                        }
                        // Fallback via serviceArea -> geo -> geoMidpoint
                        $serviceArea = $get($schema, 'serviceArea', []);
                        if ((!$latOk || !$lngOk) && is_array($serviceArea)) {
                            $saGeo = $get($serviceArea, 'geo', []);
                            if (is_array($saGeo)) {
                                $mid = $get($saGeo, 'geoMidpoint', []);
                                if (is_array($mid)) {
                                    if ($has($mid, 'latitude')) {
                                        $detail['serviceArea']['geo']['geoMidpoint']['latitude'] = 'match';
                                        $latOk                                                      = true;
                                    }
                                    if ($has($mid, 'longitude')) {
                                        $detail['serviceArea']['geo']['geoMidpoint']['longitude'] = 'match';
                                        $lngOk                                                      = true;
                                    }
                                }
                                if ($has($saGeo, 'geoRadius')) {
                                    $detail['serviceArea']['geo']['geoRadius'] = 'match';
                                }
                            }
                        }

                        // Opening hours: array with objects having dayOfWeek + opens + closes
                        $ohs   = $get($schema, 'openingHoursSpecification', []);
                        $ohsOk = false;
                        if (is_array($ohs) && count($ohs) > 0) {
                            foreach ($ohs as $row) {
                                if (
                                    is_array($row)
                                    && $has($row, 'dayOfWeek')
                                    && $has($row, 'opens')
                                    && $has($row, 'closes')
                                ) {
                                    $ohsOk = true;
                                    break;
                                }
                            }
                        }
                        if ($ohsOk) {
                            $detail['openingHoursSpecification'] = 'match';
                        }

                        // sameAs must be a non-empty array
                        $sameAs = $get($schema, 'sameAs', []);
                        if (is_array($sameAs) && count($sameAs) > 0) {
                            $detail['sameAs'] = 'match';
                        }

                        // Optional: AggregateRating
                        $agg = $get($schema, 'aggregateRating', []);
                        if (is_array($agg)) {
                            if ($has($agg, 'ratingValue')) {
                                $detail['aggregateRating']['ratingValue'] = 'match';
                            }
                            if ($has($agg, 'reviewCount')) {
                                $detail['aggregateRating']['reviewCount'] = 'match';
                            }
                        }

                        // Optional: areaServed
                        $areaServed = $get($schema, 'areaServed', []);
                        if (is_array($areaServed)) {
                            if ($has($areaServed, 'name')) {
                                $detail['areaServed']['name'] = 'match';
                            }
                        }

                        // Decide if schema fully matches the provided LocalBusiness sample
                        $requiredTop = ['@context', '@type', 'name', 'description', 'url', 'logo', 'image', 'telephone', 'priceRange', 'sameAs'];
                        $topOk       = true;
                        foreach ($requiredTop as $k) {
                            if (($detail[$k] ?? 'missing') !== 'match') {
                                $topOk = false;
                                break;
                            }
                        }
                        $addressOk = true;
                        foreach (['streetAddress', 'addressLocality', 'addressRegion', 'postalCode', 'addressCountry'] as $k) {
                            if ($detail['address'][$k] !== 'match') {
                                $addressOk = false;
                                break;
                            }
                        }
                        $geoOk = ($detail['geo']['latitude'] === 'match' && $detail['geo']['longitude'] === 'match')
                            || (
                                $detail['serviceArea']['geo']['geoMidpoint']['latitude'] === 'match'
                                && $detail['serviceArea']['geo']['geoMidpoint']['longitude'] === 'match'
                            );

                        // Optional-but-present-in-sample we’ll require too for a “full match”:
                        $aggOk         = ($detail['aggregateRating']['ratingValue'] === 'match'
                            && $detail['aggregateRating']['reviewCount'] === 'match');
                        $ohsRequiredOk = ($detail['openingHoursSpecification'] === 'match');

                        if ($topOk && $addressOk && $geoOk && $ohsRequiredOk && $aggOk) {
                            $SchemaScore        += 5; // full LocalBusiness sample matched
                            $detail['Structure'] = 'fully matched';
                            $matched             = true;
                        } else {
                            $detail['Structure'] = 'partial';
                        }

                        // store the first LocalBusiness we evaluated
                        $schemaMatchDetails['LocalBusiness'] = $detail;

                        // if ($matched) break;
                    }

                    if (!$matched && empty($schemaMatchDetails['LocalBusiness'])) {
                        $schemaMatchDetails['note'] = 'No LocalBusiness schema found.';
                    } elseif (!$matched) {
                        $schemaMatchDetails['note'] = 'LocalBusiness schema present but does not fully match the sample.';
                    }
                }
            }

            // --------------------   SSL verification   -----------------------
            $sslurl = $baseWebsite . "/wp-json/myaio/v1/ssl-audit?key=your_secret_api_key";
            $sslverificationArr = Cache::remember('sm:ssl:' . md5($sslurl), $ttl24h, function () use ($sslurl) {
                try {
                    $r = Http::get($sslurl);
                    return $r->successful() ? $r->json() : null;
                } catch (\Throwable $e) {
                    return null;
                }
            });

            $sslverificationDetails = [];
            $SSLCertificate         = 0; // default

            if (is_array($sslverificationArr)) {
                $sslverificationDetails = $sslverificationArr;
                $certValid = $sslverificationArr['certificate']['valid'] ?? false;
                $httpsOk   = $sslverificationArr['https']['final']['ok'] ?? false;

                if ($certValid && $httpsOk) {
                    $SSLCertificate = 3; // SSL works fine -> 3 points
                } else {
                    $SSLCertificate = 0; // SSL missing/invalid
                }
            }

            // --------------------   Headings (H1/H2/H3) verification   --------------------
            $headingsUrl  = $baseWebsite . "/wp-json/myaio/v1/heading-audit?key=your_secret_api_key&url=" . $baseWebsite;
            $headingsArr = Cache::remember('sm:headings:' . md5($headingsUrl), $ttl6h, function () use ($headingsUrl) {
                try {
                    $r = Http::get($headingsUrl);
                    return $r->successful() ? $r->json() : null;
                } catch (\Throwable $e) {
                    return null;
                }
            });

            $HeadingsScore   = 0.0;  // out of 10.00
            $headingsDetails = [];

            if (is_array($headingsArr)) {
                $headingsDetails = $headingsArr;

                $h1Found = $headingsArr['summary']['h1'] ?? false;
                $h2Found = $headingsArr['summary']['h2'] ?? false;
                $h3Found = $headingsArr['summary']['h3'] ?? false;

                if ($h1Found) {
                    $HeadingsScore += 3.34;
                }
                if ($h2Found) {
                    $HeadingsScore += 3.33;
                }
                if ($h3Found) {
                    $HeadingsScore += 3.33;
                }

                $HeadingsScore = round($HeadingsScore, 2);
            } else {
                $headingsDetails['error'] = 'Headings API not reachable';
            }

            // --------------Backlinks do follow and no follow    --------------
            $payload = $request->all();
            $payload = [
                "id"     => "123",
                "method" => "SerpstatBacklinksProcedure.getSummaryV2",
                "params" => [
                    "query"      => $baseWebsite,
                    "searchType" => "domain",
                ],
            ];

            $serpstatUrl = 'https://api.serpstat.com/v4/?token=ca9f081a522c703dba7845af3aa9cf6c#SerpstatBacklinksProcedure.getSummaryV2';
            $serpstatResp = Cache::remember('sm:serpstat:summary:' . md5($baseWebsite), $ttl12h, function () use ($serpstatUrl, $payload) {
                try {
                    $r = Http::withHeaders([
                        'Accept'       => 'application/json',
                        'Content-Type' => 'application/json',
                    ])->post($serpstatUrl, $payload);
                    return $r->json();
                } catch (\Throwable $e) {
                    return [];
                }
            });

            $response = $serpstatResp;

            // ---- Backlinks score (your new formula) ------------------------
            $summary         = $response['result']['data'] ?? $response; // handle nested/flat shapes
            $totalBacklinks  = (int)($summary['backlinks'] ?? 0);
            $nofollow        = (int)($summary['nofollow_backlinks'] ?? 0);
            $dofollow        = max(0, $totalBacklinks - $nofollow);      // Dofollow = total - nofollow

            $backlinksCountCheck = $dofollow + $nofollow;

            $dofollowPercent = $totalBacklinks > 0 ? ($dofollow / $totalBacklinks) * 100 : 0;
            $dofollowPercent = round($dofollowPercent, 2);

            $Backlinkscount = 0;
            if ($dofollowPercent > 80) {
                $Backlinkscount = 10;
            } elseif ($dofollowPercent > 60) {
                $Backlinkscount = 8;
            } elseif ($dofollowPercent > 40) {
                $Backlinkscount = 6;
            } elseif ($dofollowPercent >= 1) {
                $Backlinkscount = 4;
            }

            $backlinksBreakdown = [
                'total_backlinks'      => $totalBacklinks,
                'nofollow_backlinks'   => $nofollow,
                'dofollow_backlinks'   => $dofollow,
                'computed_total_check' => $backlinksCountCheck,
                'dofollow_percent'     => $dofollowPercent,
                'points'               => $Backlinkscount,
            ];

            // --------------------  Social Media Links  --------------------
            $socialUrl   = $baseWebsite . "/wp-json/myaio/v1/get-social-links?api_key=your_secret_api_key";
            $socialJson  = Cache::remember('sm:social:' . md5($socialUrl), $ttl24h, function () use ($socialUrl) {
                try {
                    $r = Http::get($socialUrl);
                    return $r->successful() ? $r->json() : null;
                } catch (\Throwable $e) {
                    return null;
                }
            });

            $socialLinksDetails = [
                'endpoint'      => $socialUrl,
                'platform_count'=> 0,
                'total_links'   => 0,
                'social_links'  => [],
                'note'          => null,
            ];

            if (is_array($socialJson)) {
                $totalLinks = (int) ($socialJson['total_links'] ?? 0);

                $socialLinksDetails['platform_count'] = (int)($socialJson['platform_count'] ?? 0);
                $socialLinksDetails['total_links']    = $totalLinks;
                $socialLinksDetails['social_links']   = $socialJson['social_links'] ?? [];

                $SocialMediaLinks = $totalLinks > 0 ? 2 : 0;
            } else {
                $socialLinksDetails['note'] = 'Social links API not reachable';
            }

            // --------------------  URL Slug Score (Title–Slug Mismatch)  --------------------
            $slugApi    = $baseWebsite . "/wp-json/myaio/v1/title-slug-mismatch?api_key=your_secret_api_key";
            $slugPayload= Cache::remember('sm:slug:' . md5($slugApi), $ttl12h, function () use ($slugApi) {
                try {
                    $r = Http::get($slugApi);
                    return $r->successful() ? $r->json() : null;
                } catch (\Throwable $e) {
                    return null;
                }
            });

            $URLSlug = 0; // default
            $urlSlugDetails = [
                'endpoint'    => $slugApi,
                'checked'     => 0,
                'allPerfect'  => false,
                'failedCount' => 0,
                'items'       => [],
                'note'        => null,
            ];

            if (is_array($slugPayload)) {
                $results    = $slugPayload['results'] ?? [];
                $allPerfect = true;
                $checked    = 0;
                $failed     = 0;
                $items      = [];

                foreach ($results as $row) {
                    $scoreStr = (string) ($row['match_score'] ?? '');
                    $isPerfect = false;

                    if (preg_match('/^(\d+)\/(\d+)$/', $scoreStr, $m)) {
                        $num   = (int) $m[1];
                        $den   = (int) $m[2];
                        $isPerfect = ($num === $den);
                    }

                    if (!$isPerfect) {
                        $allPerfect = false;
                        $failed++;
                    }

                    $items[] = [
                        'url'         => $row['url']  ?? null,
                        'slug'        => $row['slug'] ?? null,
                        'match_score' => $scoreStr,
                        'perfect'     => $isPerfect,
                    ];
                    $checked++;
                }

                $URLSlug = ($checked > 0 && $allPerfect) ? 2 : 0;

                $urlSlugDetails['checked']    = $checked;
                $urlSlugDetails['allPerfect'] = $allPerfect;
                $urlSlugDetails['failedCount']= $failed;
                $urlSlugDetails['items']      = $items;
            } else {
                $urlSlugDetails['note'] = 'title-slug-mismatch API not reachable';
            }

            // --------------------  Menu Structure (Hierarchy & Consistency)  --------------------
            $menuApi  = $baseWebsite . "/wp-json/myaio/v1/menu-structure-check?api_key=your_secret_api_key";
            $menuPayload = Cache::remember('sm:menu:' . md5($menuApi), $ttl24h, function () use ($menuApi) {
                try {
                    $r = Http::get($menuApi);
                    return $r->successful() ? $r->json() : null;
                } catch (\Throwable $e) {
                    return null;
                }
            });

            $MenuStructure = 0; // default
            $menuDetails = [
                'endpoint'  => $menuApi,
                'raw'       => null,
                'breakdown' => [
                    'menus_with_submenus'    => 0,
                    'menus_without_submenus' => 0,
                ],
                'note'      => null,
            ];

            if (is_array($menuPayload)) {
                $results = $menuPayload['results'] ?? [];

                $calc = $this->calculateMenuSeoScore($results);
                $MenuStructure = $calc['final_score']; // out of 2

                $menuDetails['raw'] = $results;
                $menuDetails['breakdown']['menus_with_submenus']    = $calc['menus_with_submenus'];
                $menuDetails['breakdown']['menus_without_submenus'] = $calc['menus_without_submenus'];
            } else {
                $menuDetails['note'] = 'menu-structure-check API not reachable';
            }

            // -------------------- Moz URL Metrics (DA / PA / Spam Score) --------------------
            $mozBasicToken = config('services.moz.basic_token', env('MOZ_V2_BASIC_TOKEN', ''));
            $hostOnly      = parse_url($baseWebsite, PHP_URL_HOST);
            if (!$hostOnly) {
                $hostOnly = preg_replace('#^https?://#', '', rtrim($baseWebsite, '/'));
            }

            $mozDA = 0.0;
            $mozPA = 0.0;
            $mozSpam = -1; // -1 indicates “no score”
            $mozDebug = null;

            try {
                if (!empty($mozBasicToken)) {
                    $mozCacheKey = 'sm:moz:metrics:' . md5($hostOnly . '|' . $mozBasicToken);
                    $mozBody = Cache::remember($mozCacheKey, $ttl24h, function () use ($mozBasicToken, $hostOnly) {
                        $mozResp = Http::withHeaders([
                                'Authorization' => 'Basic ' . $mozBasicToken,
                                'Accept'        => 'application/json',
                            ])
                            ->asJson()
                            ->post('https://lsapi.seomoz.com/v2/url_metrics', [
                                'targets' => [$hostOnly],
                            ]);

                        return $mozResp->ok() ? $mozResp->json() : null;
                    });

                    if ($mozBody) {
                        $mozDebug = $mozBody; // keep a copy for details
                        $first = $mozBody['results'][0] ?? [];
                        $mozDA   = (float) ($first['domain_authority'] ?? 0);
                        $mozPA   = (float) ($first['page_authority']   ?? 0);
                        $mozSpam = (float) ($first['spam_score']        ?? -1);
                    }
                }
            } catch (\Throwable $e) {
                // leave defaults if Moz is unreachable
            }

            // --------- Convert Moz metrics to your point system (kept same thresholds) ---------
            $DomainAuthorityScore = ($mozDA < 10) ? 5 : 8;

            if     ($mozPA < 5)  { $PageAuthorityScore = 0; }
            elseif ($mozPA < 10) { $PageAuthorityScore = 5; }
            else                 { $PageAuthorityScore = 8; }

            $SpamScore = $mozSpam <= 1 ? 7 : 0;

            // ---------- Google Index count via SerpAPI ----------
            $indexDetails = [
                'domain' => $baseWebsite,
                'query'  => "site:$baseWebsite",
            ];
            $serpIdx = $this->getGoogleIndexCountViaSerpApi($baseWebsite);

            $IndexPages = (int) ($serpIdx['count'] ?? 0);

            $indexDetails['count']  = $IndexPages;
            $indexDetails['status'] = $serpIdx['status'] ?? 'error';
            if (!empty($serpIdx['error'])) {
                $indexDetails['error'] = $serpIdx['error'];
            }
            if (!empty($totalSiteMapUrlCount) && $totalSiteMapUrlCount > 0) {
                $indexScore = ($IndexPages / $totalSiteMapUrlCount) * 2;
            } else {
                $indexScore = 0;
            }

            // --------------------  AMP status (Active? 5 : 0)  --------------------
            $AMPSpeedMobileOptimization = 0; // 5 if AMP active, else 0

            $ampUrl  = $baseWebsite . "/wp-json/myaio/v1/is-amp-active?api_key=your_secret_api_key";
            $ampJson = Cache::remember('sm:amp:' . md5($ampUrl), $ttl12h, function () use ($ampUrl) {
                try {
                    $r = Http::timeout(10)->get($ampUrl);
                    return $r->successful() ? $r->json() : null;
                } catch (\Throwable $e) {
                    return null;
                }
            });

            $ampDetails = [
                'endpoint'   => $ampUrl,
                'amp_status' => 'unknown',
                'raw'        => null,
                'note'       => null,
            ];

            if (is_array($ampJson)) {
                $ampDetails['raw'] = $ampJson;
                $status = strtolower((string)($ampJson['amp_status'] ?? ''));
                $ampDetails['amp_status'] = $status !== '' ? $status : 'unknown';
                $AMPSpeedMobileOptimization = ($status === 'active') ? 5 : 0;
            } else {
                $ampDetails['note'] = 'AMP API not reachable';
                $AMPSpeedMobileOptimization = 0;
            }

            // -------------------- Knowledge Graph check (cached) --------------------
            $kgUrl = $baseWebsite . "/wp-json/myaio/v1/check-knowledge-graph?api_key=your_secret_api_key";

            $kgDetails = [
                'endpoint' => $kgUrl,
                'status'   => 'unknown',
                'points'   => 0,
                'raw'      => null,
                'error'    => null,
            ];

            try {
                $cacheTtl = $ttl24h;
                $kgKey = 'sm:kg:' . md5($kgUrl);
                $kg = Cache::remember($kgKey, $cacheTtl, function () use ($kgUrl) {
                    try {
                        $r = Http::timeout(15)->get($kgUrl);
                        if ($r->ok()) {
                            return $r->json();
                        }
                        return ['error' => 'HTTP ' . $r->status()];
                    } catch (\Throwable $e) {
                        return ['error' => $e->getMessage()];
                    }
                });

                $kgDetails['raw'] = $kg;

                $statusStr = strtolower((string) ($kg['knowledge_graph'] ?? ''));
                if (in_array($statusStr, ['found', 'present', 'ok', 'true', '1'], true)) {
                    $KnowledgeGraph = 2;
                    $kgDetails['status'] = 'found';
                    $kgDetails['points'] = 2;
                } else {
                    $KnowledgeGraph = 0;
                    $kgDetails['status'] = $statusStr !== '' ? $statusStr : 'not_found';
                    $kgDetails['points'] = 0;
                }
            } catch (\Throwable $e) {
                $KnowledgeGraph = 0;
                $kgDetails['status'] = 'error';
                $kgDetails['error']  = $e->getMessage();
            }
            // -------------------- end Knowledge Graph --------------------

            // ---------- On-Page Score (DataForSEO) ----------
            $onPageScoreRaw = $this->fetchOnPageScore($baseWebsite); // 0–100 or null

            $onPageScoreWeighted = 0;
            if (is_numeric($onPageScoreRaw)) {
                $onPageScoreWeighted = round(($onPageScoreRaw / 100) * 60, 2);
            }

            // ----------Website-content-review Score (OpenAI) ----------
            $websiteContentScore = $this->fetchWebsiteContentReviewScore($baseWebsite);
            $gptArticlesScore = 10;

            $totalAuditScore = 0;
            if ($onPageScoreWeighted !== null)        $totalAuditScore += $onPageScoreWeighted;
            if ($websiteContentScore !== null)$totalAuditScore += $websiteContentScore;
            $totalAuditScore += $gptArticlesScore; // always add 10

            $totalscore = $RobotsScore + $SitemapScore + $SchemaScore + $SSLCertificate + $HeadingsScore + $Backlinkscount + $DomainAuthorityScore + $PageAuthorityScore + $SocialMediaLinks + $URLSlug + $MenuStructure + $SpamScore + $indexScore + $AMPSpeedMobileOptimization + $KnowledgeGraph + $Onpagecontentrelevance + 2 + 2;

            // -------------------- Assemble Result --------------------
            $result = [
                'status'  => true,
                'message' => 'Audit completed successfully',
                'onPageScoreWeighted' => $onPageScoreWeighted,
                'scores' => [
                    'RobotsTxtScore' => $RobotsScore,
                    'SitemapScore'   => $SitemapScore,
                    'SchemaScore'    => $SchemaScore,
                    'SSLCertificate' => $SSLCertificate,
                    'HeadingsScore'  => $HeadingsScore,
                    'Backlinkscount' => $Backlinkscount,
                    'DomainAuthority'=> $DomainAuthorityScore,
                    'PageAuthority'  => $PageAuthorityScore,
                    'SocialMediaLinks'=> $SocialMediaLinks,
                    'URLSlug'        => $URLSlug,
                    'MenuStructure'   => $MenuStructure,
                    'SpamScore'     => $SpamScore,
                    'IndexScore' => $indexScore,
                    'AMPSpeedMobileOptimization' => $AMPSpeedMobileOptimization,
                    'KnowledgeGraph' => $KnowledgeGraph,

                    // --- added: BERT relevance mapped to 0–10 (does not change TotalScore) ---
                    'Onpagecontentrelevance' => $Onpagecontentrelevance,
                ],
                'details' => [
                    'RobotsTxt' => $robotsMatchDetails,
                    'Sitemap'   => $sitemapMatchDetails,
                    'Schema'    => $schemaMatchDetails,
                    'backlinks' => $backlinksBreakdown,
                    'Social media link' => $socialLinksDetails,
                    'url_slug'     => $urlSlugDetails,
                    'menu_structure'   => $menuDetails,
                    'MozUrlMetrics' => [
                        'target'            => $hostOnly,
                        'domain_authority'  => $mozDA,
                        'page_authority'    => $mozPA,
                        'spam_score'        => $mozSpam,
                        'raw'               => $mozDebug, // remove if you don’t want the full payload
                    ],
                ],
                // --- added: BERT details ---
                'BERTRelevance' => $bertDetails,
                'KnowledgeGraph' => $kgDetails,
                'Indexing' => $indexDetails,
                'AMP' => $ampDetails,
                'scores_meta' => [
                    'note' => 'BERT relevance uses ?keyword= to run and maps 0.1→1 … 1.0→10. TotalScore not changed per instruction.',
                ],
                'TotalScore'     => $totalscore,
                'Total Audit score' => $totalAuditScore,
                'overallScore'  => round(($totalscore * 0.60) + ($totalAuditScore * 0.40), 2),
            ];

            // Store final aggregation briefly to avoid recomputing everything (force with ?force_refresh=1)
            Cache::put($finalCacheKey, $result, $ttl30m);

            return response()->json($result, 200);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Error during audit',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
    





public function generateKeyWordsWithOfDoamin($baseWebsite)
{
    try {

        $prompt = <<<EOD
            Analyze the entire content of this URL: {$baseWebsite}.
            Check and evaluate all of the following behind the scenes (do not show the analysis, only output keywords):
            1. Headings & Structure – Extract from H1, H2, H3, and title tags.
            2. Body Content – Scan for recurring phrases, topic emphasis, and context.
            3. Meta Data – If available, check meta title, meta description, and alt tags.
            4. Tone & Style – Detect if the content is educational, commercial, promotional, persuasive, etc., and align keywords accordingly.
            5. Niche Relevance – Identify the industry/vertical and filter keywords that fit the niche.
            6. Semantic Analysis – Include LSI (latent semantic indexing) and contextually related terms.
            7. Search Intent Mapping – Align keywords with user intent (informational, commercial, transactional).
            8. Entity Recognition – Extract brand names, product names, services, locations, or people as targetable terms.
            9. Keyword Density & Frequency – Prioritize terms that appear frequently in natural contexts.
            10. Long-Tail Opportunities – Detect natural phrases or question-based terms that could serve as long-tail keywords.
            11. Competitive Keyword Potential – Spot terms that strengthen topical authority within the niche.
            Output only: A clean, concise list of the most probable targeted keywords (primary, secondary, long-tail). Do not include any explanation, scores, or commentary — only the keywords.”*
            {
            "prompt": "Analyze the entire content of this URL: [www.podium.com]. Perform the following checks behind the scenes (do not display the analysis itself):
            1. Extract headings and structure (H1, H2, H3, title tags).
            2. Scan body content for recurring phrases, emphasis, and context.
            3. Review meta data (meta title, meta description, alt tags if available).
            4. Detect tone and style (educational, commercial, promotional, persuasive, etc.).
            5. Identify niche relevance (industry/vertical-specific terms).
            6. Run semantic analysis for LSI and contextually related terms.
            7. Map keywords to search intent (informational, commercial, transactional).
            8. Extract entities (brand names, product names, services, locations, people).
            9. Consider keyword density and frequency.
            10. Detect long-tail keyword opportunities (phrases, questions).
            11. Spot competitive keyword potential to strengthen topical authority.
            Output only: A valid JSON object with the following structure:
            {
                \"primary_keywords\": [\"...\"],
                \"secondary_keywords\": [\"...\"],
                \"long_tail_keywords\": [\"...\"]
            }"
            }
        EOD;
        
        $openai = $this->callOpenAI($prompt);
        if ($openai['ok'] && !empty($openai['content'])) {
            return response()->json([
                'success'  => true,
                'code'     => 200,
                'result'   => $openai['content'],
            ], 200);
        }

        return response()->json([
            'error'   => 'Both providers failed.',
            'details' => [
                'openai_error' => $openai['error'] ?? null,
            ],
            'code'    => 502,
        ], 502);

    } catch (ValidationException $e) {
        return response()->json([
            'error'   => 'Validation failed.',
            'details' => $e->errors(),
            'code'    => 422,
        ], 422);

    } catch (Throwable $e) {
        return response()->json([
            'error'   => 'Internal server error.',
            'message' => $e->getMessage(),
            'code'    => 500,
        ], 500);
    }
}


  private function callOpenAI(string $prompt): array
    {
        try {
            $apiKey = env('OPENAI_API_KEY2');
            if (!$apiKey) {
                return ['ok' => false, 'error' => 'Missing OPENAI_API_KEY'];
            }

            $model = env('OPENAI_MODEL', 'o4-mini');

            $response = Http::withHeaders([
                    'Authorization' => "Bearer {$apiKey}",
                    'Content-Type'  => 'application/json',
                ])
                ->retry(3, 1500, throw: false)
                ->connectTimeout(15)
                ->timeout(180)
                ->post('https://api.openai.com/v1/chat/completions', [
                    'model'      => $model,
                    'messages'   => [
                        ['role' => 'user',   'content' => $prompt],
                    ],
                    // 'max_tokens' => (int) env('OPENAI_MAX_TOKENS', 10),
                    // 'temperature'=> (float) env('OPENAI_TEMPERATURE', 0.7),
                ]);

            if ($response->failed()) {
                return [
                    'ok'    => false,
                    'error' => [
                        'status' => $response->status(),
                        'body'   => $response->json() ?: $response->body(),
                    ],
                ];
            }

            $body    = $response->json();
            $content = data_get($body, 'choices.0.message.content');

            if (!is_string($content) || trim($content) === '') {
                return ['ok' => false, 'error' => 'OpenAI: empty content'];
            }

            return ['ok' => true, 'content' => $content];

        } catch (Throwable $e) {
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

}
