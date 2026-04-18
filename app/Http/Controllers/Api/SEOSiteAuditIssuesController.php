<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SeoIssue;
use App\Models\SeoPageScore;
use App\Models\SeoScore;
use App\Models\SiteAuditOverview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

class SEOSiteAuditIssuesController extends Controller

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
            $data = SeoPageElementIssue::where('project_id', $projectId)->get();

            if ($data->isEmpty()) {
                return response()->json([
                    "success" => false,
                    "message" => "No results found in DB.",
                ], 204);
            }

            // Group by element_type
            $grouped = $data->groupBy('element_type');

            $issues = [

                // TITLE TAGS
                "titleTags" => $grouped->get('titleTags', collect())->map(function ($row) {
                    return [
                        "status"        => empty($row->text) ? "false" : "true",
                        "pageUrl"       => $row->page_url,
                        "originalTitle" => $row->text,
                        "titleLength"   => $row->title_length,
                        "suggestedFix"  => "",
                    ];
                })->values(),

                // META DESCRIPTION
                "metaDescription" => $grouped->get('metaDescription', collect())->map(function ($row) {
                    return [
                        "status"          => empty($row->text) ? "false" : "true",
                        "pageUrl"         => $row->page_url,
                        "originalMeta"    => $row->text,
                        "metaLength"      => $row->meta_description_length,
                        "suggestedFix"    => "",
                    ];
                })->values(),

                // IMAGE ALT TEXT
                "missingImageAltText" => $grouped->get('missingImageAltText', collect())->map(function ($row) {
                    return [
                        "status"       => "⚠️",
                        "imageUrl"     => $row->text,
                        "pageUrl"      => $row->page_url,
                        "suggestedFix" => "",
                    ];
                })->values(),

                // HEADINGS
                "missingHeadings" => $grouped->get('missingHeadings', collect())->map(function ($row) {
                    return [
                        "status"       => empty($row->text) ? "false" : "true",
                        "pageUrl"      => $row->page_url,
                        "headingType"  => strtoupper($row->subtype ?? ''),
                        "headingText"  => $row->text,
                        "headingLength" => $row->heading_length,
                        "suggestedFix" => "",
                    ];
                })->values(),

                // LINKS (dummy placeholder since you didn’t store links yet)
                "issuesWithLinks" => collect([]),
            ];

            // If specific type requested
            if ($type && isset($issues[$type])) {
                if ($type !== "issuesWithLinks") {
                    return GPTPromptsType::seo_issues_ai_fixes($type, $issues[$type]);
                }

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
    //====================================  total affected pages start ====================================
    //====================================  total affected pages start ====================================
    //====================================  total affected pages start ====================================
    private function computeTotalAffectedPages(
        array $crawlerPages,
        \Illuminate\Support\Collection $ogMetaIssues,
        \Illuminate\Support\Collection $twitterMetaIssues,
        \Illuminate\Support\Collection $schemaIssues,
        \Illuminate\Support\Collection $missingImageAlt,
        \Illuminate\Support\Collection $missingHeadings,
        \Illuminate\Support\Collection $titleTags,
        \Illuminate\Support\Collection $metaDescription,
    ): array {
        $affected = collect();

        // 1) From crawler: any native issue flags the page
        foreach ($crawlerPages as $pg) {
            $url = (string)($pg['url'] ?? '');
            if ($url === '') {
                continue;
            }
            if (!empty($pg['issues'])) {
                $affected->push($url);
                continue;
            }
            // also consider bare missing title/description if your crawler lists fields but no issues
            if (empty($pg['title']) || empty($pg['meta_description'])) {
                $affected->push($url);
            }
            // missing image alts from crawler are pushed separately below
        }

        // 2) Open Graph: if there are ANY problems recorded
        $ogMetaIssues->each(function ($row) use ($affected) {
            if (!empty($row['issues'] ?? [])) {
                $affected->push((string)($row['pageUrl'] ?? ''));
            }
        });

        // 3) Twitter Cards
        $twitterMetaIssues->each(function ($row) use ($affected) {
            if (!empty($row['issues'] ?? [])) {
                $affected->push((string)($row['pageUrl'] ?? ''));
            }
        });

        // 4) Schema (we flagged either “Missing recommended …” or “Schema present”)
        $schemaIssues->each(function ($row) use ($affected) {
            $issues = $row['issues'] ?? [];
            // count only when there’s an actual problem
            if (in_array('Missing recommended schema markup types', $issues, true)) {
                $affected->push((string)($row['pageUrl'] ?? ''));
            }
        });

        // 5) Derived buckets we built
        $missingImageAlt->each(fn($r) => $affected->push((string)($r['pageUrl'] ?? '')));

        // headings: only when status === 'false' (missing/empty)
        $missingHeadings->each(function ($r) use ($affected) {
            if (($r['status'] ?? 'true') === 'false') {
                $affected->push((string)($r['pageUrl'] ?? ''));
            }
        });

        // title/meta: only when status === 'false'
        $titleTags->each(function ($r) use ($affected) {
            if (($r['status'] ?? 'true') === 'false') {
                $affected->push((string)($r['pageUrl'] ?? ''));
            }
        });
        $metaDescription->each(function ($r) use ($affected) {
            if (($r['status'] ?? 'true') === 'false') {
                $affected->push((string)($r['pageUrl'] ?? ''));
            }
        });

        $urls = $affected->filter()->unique()->values()->all();
        // “total” is total crawled pages you passed in
        $total = count($crawlerPages);

        return [
            'affected' => count($urls),
            'total'    => $total,
            'urls'     => $urls,
        ];
    }




    //====================================  total affected pages end ====================================
    //====================================  total affected pages end ====================================
    //====================================  total affected pages end ====================================


    //====================================  Top 10% important pages affected start ====================================
    //====================================  Top 10% important pages affected start ====================================
    //====================================  Top 10% important pages affected start ====================================
    private function buildTopImportantWithIssues(array $perPageScore, array $affectedUrls): array
    {
        // Sort by score DESC and pick top 10%
        $sorted = $perPageScore;
        usort($sorted, fn($a, $b) => ($b['score'] <=> $a['score']));

        $total   = count($sorted);
        $topN    = max(1, (int)ceil($total * 0.10));
        $top     = array_slice($sorted, 0, $topN);
        $affectedSet = array_flip($affectedUrls);

        $items = array_map(function ($row) use ($affectedSet) {
            $url = (string)($row['url'] ?? '');
            return [
                'url'        => $url,
                'score'      => (int)($row['score'] ?? 0),
                'isAffected' => isset($affectedSet[$url]),
            ];
        }, $top);

        $importantUrls        = array_values(array_map(fn($i) => $i['url'], $items));
        $affectedImportant    = array_values(array_map(fn($i) => $i['url'], array_filter($items, fn($i) => $i['isAffected'])));
        $affectedImportantCnt = count($affectedImportant);

        return [
            'totalImportant'        => $topN,
            'affectedImportant'     => $affectedImportantCnt,
            'importantUrls'         => $importantUrls,
            'affectedImportantUrls' => $affectedImportant,
            'items'                 => $items, // includes url, score, isAffected (for row rendering)
        ];
    }
    //====================================  Top 10% important pages affected end ====================================
    //====================================  Top 10% important pages affected end ====================================
    //====================================  Top 10% important pages affected end ====================================
    private function get_crawl_site_resp($domain_to_crawl)
    {

        $crawlerKey = config('services.myaio.crawler_key', 'your_secret_api_key');
        $endpoint   = rtrim($domain_to_crawl, '/') . '/wp-json/myaio/v1/crawl-site?key=' . $crawlerKey;
        try {
            // $response = Http::timeout(60)->get($endpoint, $query);
            $response = Http::timeout(120)->get($endpoint);
            if ($response->failed()) {
                return response()->json([
                    'message'  => 'Failed to fetch data from crawler',
                    'error'    => $response->body(),
                    'endpoint' => $endpoint,
                ], 502);
            }
            $payload = $response->json();
            return $payload;
        } catch (\Throwable $e) {
            return response()->json([
                'message'  => 'Exception occurred while calling crawler',
                'error'    => $e->getMessage(),
                'endpoint' => $endpoint,
            ], 500);
        }
    }

    private function get_og_meta_resp(string $domain): array
    {
        $crawlerKey = config('services.myaio.crawler_key', 'your_secret_api_key');
        $endpoint   = rtrim($domain, '/') . '/wp-json/myaio/v1/open-graph-data?key=' . $crawlerKey;

        try {
            $resp = Http::timeout(120)->acceptJson()->get($endpoint)->throw();
            return $resp->json() ?? [];
        } catch (\Throwable $e) {
            throw new \RuntimeException("OG meta request failed: {$e->getMessage()}", 0, $e);
        }
    }


    private function get_twitter_card_resp(string $domain): array
    {
        $key      = config('services.myaio.crawler_key', 'your_secret_api_key');
        $endpoint = rtrim($domain, '/') . '/wp-json/myaio/v1/twitter-card-data?key=' . $key;

        try {
            $resp = Http::timeout(120)->acceptJson()->get($endpoint)->throw();
            return $resp->json() ?? [];
        } catch (\Throwable $e) {
            throw new \RuntimeException("Twitter cards request failed: {$e->getMessage()}", 0, $e);
        }
    }
    private function buildTwitterMetaIssues(array $twResults): \Illuminate\Support\Collection
    {
        $allowedTypes = ['summary', 'summary_large_image', 'app', 'player'];

        return collect($twResults)->map(function ($row) use ($allowedTypes) {
            $url   = (string) data_get($row, 'url', '');
            $type  = (string) data_get($row, 'type', '');

            $card  = trim((string) data_get($row, 'twitter_card', ''));
            $title = trim((string) data_get($row, 'twitter_title', ''));
            $desc  = trim((string) data_get($row, 'twitter_description', ''));
            $image = trim((string) data_get($row, 'twitter_image', ''));
            $site  = trim((string) data_get($row, 'twitter_site', ''));

            $tLen  = mb_strlen($title);
            $dLen  = mb_strlen($desc);

            $issues = [];

            // site
            if ($site === '') {
                $issues[] = 'Twitter Cards Siteproperty tag missing or empty.';
            }

            // description
            if ($desc === '') {
                $issues[] = 'Twitter Cards Description tag missing or empty.';
            } elseif ($dLen > 125) {
                $issues[] = 'Twitter Cards Description too long.';
            }

            // title
            if ($title === '') {
                $issues[] = 'Twitter Cards Title tag missing or empty.';
            } elseif ($tLen > 55) {
                $issues[] = 'Twitter Cards Title too long.';
            }

            // card type
            if ($card === '') {
                $issues[] = 'Twitter Cards Type tag missing or empty.';
            } elseif (!in_array(mb_strtolower($card), $allowedTypes, true)) {
                $issues[] = 'Twitter type is invalid (expect summary, summary_large_image, app, or player).';
            }

            // image
            if ($image === '') {
                $issues[] = 'Twitter Cards Image tag missing or empty.';
            }

            // status: ✅ none; ⚠️ only length/type value issues; ❌ any "missing/empty"
            $hasMissing = collect($issues)->contains(fn($i) => str_contains($i, 'missing or empty'));
            $status     = $hasMissing ? 'false' : (empty($issues) ? 'true' : '⚠️');

            $suggested = '';
            if ($hasMissing || !empty($issues)) {
                $suggested =
                    'Add/repair Twitter card tags: ' .
                    'twitter:card (summary/summary_large_image/app/player), ' .
                    'twitter:title ≤ 55 chars, ' .
                    'twitter:description ≤ 125 chars, ' .
                    'twitter:image (absolute URL), twitter:site (@handle).';
            }

            return [
                'status'                  => $status,
                'pageUrl'                 => $url,
                'type'                    => $type,
                'twitterCard'             => $card,
                'twitterTitle'            => $title,
                'twitterTitleLength'      => $tLen,
                'twitterDescription'      => $desc,
                'twitterDescriptionLength' => $dLen,
                'twitterImage'            => $image,
                'twitterSite'             => $site,
                'issues'                  => $issues,
                'suggestedFix'            => $suggested,
            ];
        })->values();
    }

    //==================================================  Schema Issues Start  ==================================================


    private function get_schema_resp(string $domain): array
    {
        $key      = config('services.myaio.crawler_key', 'your_secret_api_key');
        $endpoint = rtrim($domain, '/') . '/wp-json/myaio/v1/generate-schema';

        try {
            $resp = Http::post($endpoint, [
                "api_key" => $key,
                //'key2' => 'value2',
            ]);
            //$resp = Http::timeout(60)->acceptJson()->post($endpoint)->throw();
            return $resp->json() ?? [];
        } catch (\Throwable $e) {
            throw new \RuntimeException("Schema request failed: {$e->getMessage()}", 0, $e);
        }
    }
    private function buildSchemaIssues(array $schemaResp): \Illuminate\Support\Collection
    {
        $schemas = data_get($schemaResp, 'schemas', []);
        return collect($schemas)->map(function ($row) {
            $url   = data_get($row, 'mainEntityOfPage.@id', '');
            $desc  = trim((string) data_get($row, 'description', ''));
            $author = trim((string) data_get($row, 'author.name', ''));

            $issues = [];
            if ($desc === '' || $author === '') {
                $issues[] = 'Missing recommended schema markup types';
            } else {
                $issues[] = 'Schema present';
            }

            return [
                'pageUrl'     => $url,
                'headline'    => data_get($row, 'headline', ''),
                'schemaType'  => data_get($row, '@type', ''),
                'description' => $desc,
                'author'      => $author,
                'issues'      => $issues,
            ];
        })->values();
    }


    //==================================================  Schema Issues End    ==================================================

    //==================================================  Score Page start    ==================================================
    private function scorePage(array $page): array
    {
        // Base out of 1000, subtract penalties.
        $score = 1000;
        $cats  = [
            'psi'        => false,
            'title'      => false,
            'uniqueness' => false,
            'schema'     => false,
            'og'         => false,
            'twitter'    => false,
            'domain'     => false,
        ];

        // --- From crawler payload (you already have these fields) ---
        $issues = $page['issues'] ?? [];

        // Title
        if (in_array('Missing title tag', $issues, true)) {
            $score -= 60;
            $cats['title'] = true;
        }
        if (str_starts_with($page['type'] ?? '', 'post') && ($page['title_length'] ?? 0) > 60) {
            $score -= 10;
            $cats['title'] = true;
        }

        // Meta description
        if (in_array('Missing meta description', $issues, true) || empty($page['meta_description'])) {
            $score -= 40;
            $cats['title'] = true;
        }

        // Headings
        foreach ($issues as $i) {
            if (preg_match('/^Missing h[234] tag$/i', $i)) {
                $score -= 10;
                $cats['title'] = true;
            }
            if (preg_match('/^H[23] text too long:/', $i)) {
                $score -= 5;
                $cats['title'] = true;
            }
        }

        // Images missing alt
        $missingAlt = count($page['images_missing_alt'] ?? []);
        if ($missingAlt > 0) {
            $score -= min(10 * $missingAlt, 80); // cap the penalty
            $cats['uniqueness'] = true;
        }

        // Domain-level (placeholder hook if you add domain checks)
        // $cats['domain'] = true; $score -= 0;

        // Never below zero / above 1000
        $score = max(0, min(1000, $score));

        return [$score, $cats];
    }


    private function buildIssuesHeader(array $pages, ?array $og = null, ?array $twitter = null, ?array $schema = null): array
    {
        // Build maps by URL for quick lookup
        $ogByUrl      = collect($og['results'] ?? [])->keyBy('url')->toArray();
        $twByUrl      = collect($twitter['results'] ?? [])->keyBy('url')->toArray();
        $schemaByUrl  = collect($schema['schemas'] ?? [])->keyBy(fn($s) => $s['mainEntityOfPage']['@id'] ?? '')->toArray();

        $perPageScore = [];
        $categoryHits = ['psi' => 0, 'title' => 0, 'uniqueness' => 0, 'schema' => 0, 'og' => 0, 'twitter' => 0, 'domain' => 0];

        foreach ($pages as $pg) {
            [$score, $cats] = $this->scorePage($pg);

            // enrich with plugin signals if present
            $url = $pg['url'] ?? '';
            // $this->applyOgSignals($ogByUrl, $url, $score, $cats);
            // $this->applyTwitterSignals($twByUrl, $url, $score, $cats);
            // $this->applySchemaSignals($schemaByUrl, $url, $score, $cats);

            foreach ($cats as $k => $hit) if ($hit) $categoryHits[$k]++;

            $perPageScore[] = [
                'url'   => $url,
                'score' => $score,
            ];
        }

        // Segment health = sum of per-page scores (to resemble values like 885/868).
        // Entire Website
        $entireHealth = array_sum(array_column($perPageScore, 'score'));
        $entirePages  = count($perPageScore);

        // Top 10% Important Pages (simple heuristic = top 10% by score;
        // if you have your own "important" list, plug it in here)
        $sorted = $perPageScore;
        usort($sorted, fn($a, $b) => $b['score'] <=> $a['score']);
        $topN   = max(1, (int)ceil($entirePages * 0.10));
        $top10  = array_slice($sorted, 0, $topN);
        $topHealth = array_sum(array_column($top10, 'score'));

        return [
            'header' => [
                'crawled_pages' => $entirePages,
                // If you have a true “total pages” from plugin/sitemap, pass it in.
                // Otherwise fallback to crawled count.
                'total_pages'   => $entirePages,
                'segments' => [
                    [
                        'name'          => 'Entire Website',
                        'pages'         => $entirePages,
                        'segmentHealth' => $entireHealth, // e.g., 885
                    ],
                    [
                        'name'          => 'Top 10% Important Pages',
                        'pages'         => count($top10),
                        'segmentHealth' => $topHealth,     // e.g., 868
                    ],
                ],
                'affected_pages_per_category' => [
                    // mirror your UI’s left-nav list
                    ['category' => 'PSI Issues',   'pages' => $categoryHits['psi']],
                    ['category' => 'Page Title',   'pages' => $categoryHits['title']],
                    ['category' => 'Uniqueness',   'pages' => $categoryHits['uniqueness']],
                    ['category' => 'Schema',       'pages' => $categoryHits['schema']],
                    ['category' => 'OG Meta',      'pages' => $categoryHits['og']],
                    ['category' => 'Twitter Meta', 'pages' => $categoryHits['twitter']],
                    ['category' => 'Domain',       'pages' => $categoryHits['domain']],
                ],
            ],
            'per_page' => $perPageScore, // keep if you want to graph later
        ];
    }








    //==================================================  Score Page End      ==================================================





    public function generateSeoIssuesFromCrawler(Request $request)
    {
        $request->validate([
            'url'      => 'required|url',
            'page'     => 'sometimes|integer|min:1',
            'per_page' => 'sometimes|integer|min:1|max:200',
        ]);
        $siteUrl = $request->url;

        //$crawlerData = $request->input('results', []); // pass crawler results here
        try {
            $crawlResp = $this->get_crawl_site_resp($siteUrl);   // existing helper (make sure it returns array)
            $ogResp    = $this->get_og_meta_resp($siteUrl);      // NEW
            $twResp   = $this->get_twitter_card_resp($siteUrl);
            // fetch schema data
            $schemaResp = $this->get_schema_resp($siteUrl);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch data.',
                'error'   => $e->getMessage(),
            ], 502);
        }
        //==================  ==================  ==================
        $pages = \Illuminate\Support\Arr::get($crawlResp, 'results', []);
        if (empty($pages)) {
            return response()->json(['success' => false, 'message' => 'No crawler data'], 422);
        }
        $summary = $this->buildIssuesHeader($pages);
        //==================  ==================  ==================

        $crawlerData = collect(data_get($crawlResp, 'results', []));
        $ogRows    = collect(data_get($ogResp, 'results', []));
        $twRows   = data_get($twResp, 'results', []);
        $twitterMetaIssues = $this->buildTwitterMetaIssues($twRows);
        $schemaIssues = $this->buildSchemaIssues($schemaResp);
        //$twitterMetaPaged = collect($twitterMetaIssues)->forPage($page, $perPage)->values();
        if ($crawlerData->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No crawler data provided.',
            ], 422);
        }
        $crawlByUrl = $crawlerData->keyBy('url');
        $ogByUrl    = $ogRows->keyBy('url');

        // Map crawler payload into your schema
        $titleTags = collect();
        $metaDescription = collect();
        $missingImageAltText = collect();
        $missingHeadings = collect();

        foreach ($crawlerData as $page) {
            $url   = $page['url'] ?? '';
            $title = $page['title'] ?? '';
            $meta  = $page['meta_description'] ?? '';

            // --- Title Tags ---
            $titleTags->push([
                "status"        => empty($title) ? "false" : "true",
                "pageUrl"       => $url,
                "originalTitle" => $title,
                "titleLength"   => $page['title_length'] ?? null,
                "suggestedFix"  => "",
            ]);

            // --- Meta Description ---
            $metaDescription->push([
                "status"          => empty($meta) ? "false" : "true",
                "pageUrl"         => $url,
                "originalMeta"    => $meta,
                "metaLength"      => $page['meta_description_length'] ?? null,
                "suggestedFix"    => "",
            ]);

            // --- Missing Image Alt ---
            foreach ($page['images_missing_alt'] ?? [] as $imgUrl) {
                $missingImageAltText->push([
                    "status"       => "⚠️",
                    "imageUrl"     => $imgUrl,
                    "pageUrl"      => $url,
                    "suggestedFix" => "",
                ]);
            }

            // --- Headings ---
            foreach (['h1', 'h2', 'h3', 'h4'] as $hx) {
                foreach ($page['headings'][$hx] ?? [] as $heading) {
                    $missingHeadings->push([
                        "status"        => empty($heading['text']) ? "false" : "true",
                        "pageUrl"       => $url,
                        "headingType"   => strtoupper($hx),
                        "headingText"   => $heading['text'] ?? '',
                        "headingLength" => $heading['length'] ?? null,
                        "suggestedFix"  => "",
                    ]);
                }
            }
        }
        // ===================================OG-Meta     Start============================================================
        $ogMetaIssues = $crawlByUrl->map(function ($page) use ($ogByUrl) {
            $url   = data_get($page, 'url', '');
            $type  = data_get($page, 'type', '');

            $og    = $ogByUrl->get($url, []);
            $ogT   = trim((string) data_get($og, 'og_title', ''));
            $ogD   = trim((string) data_get($og, 'og_description', ''));
            $ogU   = trim((string) data_get($og, 'og_url', ''));

            $tLen  = mb_strlen($ogT);
            $dLen  = mb_strlen($ogD);

            // Determine issues
            $problems = [];

            if ($ogT === '') {
                $problems[] = 'Missing og:title';
            } elseif ($tLen < 20) {
                $problems[] = "og:title too short ($tLen)";
            } elseif ($tLen > 60) {
                $problems[] = "og:title too long ($tLen)";
            }

            if ($ogD === '') {
                $problems[] = 'Missing og:description';
            } elseif ($dLen < 70) {
                $problems[] = "og:description too short ($dLen)";
            } elseif ($dLen > 180) {
                $problems[] = "og:description too long ($dLen)";
            }

            if ($ogU === '') {
                $problems[] = 'Missing og:url';
            } else {
                // simple host check
                try {
                    $hostPage = parse_url($url, PHP_URL_HOST);
                    $hostOg   = parse_url($ogU, PHP_URL_HOST);
                    if ($hostPage && $hostOg && mb_strtolower($hostPage) !== mb_strtolower($hostOg)) {
                        $problems[] = "og:url points to different host ($hostOg)";
                    }
                } catch (\Throwable $e) {
                    $problems[] = 'og:url parse error';
                }
            }

            // status: ✅ if no problems, ⚠️ if only soft issues, ❌ if missing fields
            $hasMissing = collect($problems)->contains(fn($p) => str_starts_with($p, 'Missing'));
            $status     = $hasMissing ? 'false' : (empty($problems) ? 'true' : 'true');

            // crude suggested fix
            $suggested = '';
            if ($hasMissing || !empty($problems)) {
                $suggested = "Add complete OG tags. Title ~35–60 chars, description ~110–160 chars, and set og:url to this page’s URL.";
            }

            return [
                'status'               => $status,
                'pageUrl'              => $url,
                'type'                 => $type,
                'ogTitle'              => $ogT,
                'ogTitleLength'        => $tLen,
                'ogDescription'        => $ogD,
                'ogDescriptionLength'  => $dLen,
                'ogUrl'                => $ogU,
                'issues'               => $problems,
                'suggestedFix'         => $suggested,
            ];
        })->values();

        // ===================================OG-Meta      End=============================================================
        $schemaSummary = [
            'present'  => $schemaIssues->where(fn($r) => in_array('Schema present', $r['issues']))->count(),
            'missing'  => $schemaIssues->where(fn($r) => in_array('Missing recommended schema markup types', $r['issues']))->count(),
            'affected_pages_total' => $schemaIssues->filter(fn($r) => !empty($r['issues']))->count(),
        ];
        // ===================================Top 10% Important Start=============================================================

        // --- build top 10% URL list from summary['per_page'] ---
        $per = $summary['per_page'] ?? [];
        usort($per, fn($a, $b) => $b['score'] <=> $a['score']);
        $topN = max(1, (int) ceil(count($per) * 0.10));
        $top10Urls = array_map(fn($r) => $r['url'], array_slice($per, 0, $topN));

        // helper to filter collections by URL field
        $filterByUrls = function ($collection, $urlKey = 'pageUrl') use ($top10Urls) {
            return collect($collection)->filter(
                fn($row) => in_array((string) data_get($row, $urlKey, ''), $top10Urls, true)
            )->values();
        };
        // ===================================Top 10% Important End=============================================================

        $issues = [
            "titleTags"          => $titleTags->values(),
            "metaDescription"    => $metaDescription->values(),
            "missingImageAltText" => $missingImageAltText->values(),
            "missingHeadings"    => $missingHeadings->values(),
            "issuesWithLinks"    => collect([]), // placeholder
            'ogMeta' => $ogMetaIssues,
            'twitterMeta' => $twitterMetaIssues,   // 
            'schema'          => $schemaIssues,
        ];

        // ===================================Top 10% Important Start=============================================================

        // --- build TOP 10% scoped data ---
        $issuesTop10 = [
            "titleTags"           => $filterByUrls($issues["titleTags"]),
            "metaDescription"     => $filterByUrls($issues["metaDescription"]),
            "missingImageAltText" => $filterByUrls($issues["missingImageAltText"]),
            "missingHeadings"     => $filterByUrls($issues["missingHeadings"]),
            "issuesWithLinks"     => collect([]),
            "ogMeta"              => $filterByUrls($issues["ogMeta"]),
            "twitterMeta"         => $filterByUrls($issues["twitterMeta"]),
            "schema"              => $filterByUrls($issues["schema"]),
        ];

        // optional: schema summary for top 10
        $schemaSummaryTop10 = [
            'present' => $issuesTop10['schema']->where(fn($r) => in_array('Schema present', $r['issues'], true))->count(),
            'missing' => $issuesTop10['schema']->where(fn($r) => in_array('Missing recommended schema markup types', $r['issues'], true))->count(),
            'affected_pages_total' => $issuesTop10['schema']->filter(fn($r) => !empty($r['issues']))->count(),
        ];

        // optional: total affected pages (unique pageUrl count) for top 10
        $totalAffectedPagesTop10 = collect([
            $issuesTop10['titleTags'],
            $issuesTop10['metaDescription'],
            $issuesTop10['missingImageAltText'],
            $issuesTop10['missingHeadings'],
            $issuesTop10['ogMeta'],
            $issuesTop10['twitterMeta'],
            $issuesTop10['schema'],
        ])->flatten(1)
            ->pluck('pageUrl')
            ->filter()
            ->unique()
            ->count();
        // ===================================Top 10% Important End  =============================================================

        $affectedSummary = $this->computeTotalAffectedPages(
            $pages,
            $ogMetaIssues,
            $twitterMetaIssues,
            $schemaIssues,
            $missingImageAltText,
            $missingHeadings,
            $titleTags,
            $metaDescription,
        );

        // (optional) also surface it in the header block so the UI can show “X affected pages out of Y”
        $summary['header']['affected_pages_total'] = $affectedSummary['affected'];
        $summary['header']['total_pages']          = $affectedSummary['total'];

        // NEW: section for Top 10% important pages WITH issues
        $topImportantSection = $this->buildTopImportantWithIssues(
            $summary['per_page'],           // your per-page scores
            $affectedSummary['urls'] ?? []  // distinct affected URLs
        );

        return response()->json([
            "success" => true,
            "data"    => $issues,
            "dataTop10"      => $issuesTop10,
            "schemaSummary" => $schemaSummary,
            "schemaSummaryTop10" => $schemaSummaryTop10,   // optional
            'headerData'    => $summary['header'],
            //include this if you want detail for charts:
            'per_page' => $summary['per_page'],
            'affectedPages' => $affectedSummary, // { affected, total, urls[] }
            "top10_urls"     => $top10Urls,
            "totalAffectedPagesTop10" => $totalAffectedPagesTop10, // optional
            'topImportant'   => $topImportantSection,
        ], 200);
    }
}
