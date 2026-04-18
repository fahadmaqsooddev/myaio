<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KrtSite;
use App\Models\KrtSiteKeyword;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use App\Models\HistoricalPosition;
use App\Models\SiteKeyword;
use App\Models\HistoricalTraffic;
use App\Models\KeywordRankHistory;
use App\Models\KeywordTracking;
use App\Models\CompetitorVisibility;
use Carbon\Carbon;

class KeywordsRankController extends Controller
{
    public function addKRTSites(Request $request)
    {
        $validated = $request->validate([
            'website' => 'required|string|max:255',
            'type' => 'required|in:domain,targetpage',
            'google_business' => 'nullable|string|max:255',
            'name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'language' => 'required|string|max:50',
            'location' => 'nullable|string|max:150',
            'country_code' => 'nullable|string|max:5',
            'refresh_interval' => 'required|in:daily,weekly,monthly',
        ]);

        $site = KrtSite::create(array_merge($validated, [
            'user_id' => Auth::id(),
        ]));

        return response()->json([
            'message' => 'Site added successfully',
            'data' => $site
        ], 201);
    }


    public function getKRTSites()
    {
        $userId = auth()->user()->id;

        $sites = KrtSite::where('user_id', $userId)
            ->orderBy('id','desc')
            ->get();


            // 🔹 Get all site IDs first
        $siteIds = $sites->pluck('id');

        // 🔹 Fetch tracked keyword counts per site
        $trackedCounts = DB::table('krt_site_keywords')
        ->select('site_id', DB::raw('COUNT(*) as total_tracked_keywords'))
        ->whereIn('site_id', $siteIds)
        ->where('tracked', 1)
        ->groupBy('site_id')
        ->pluck('total_tracked_keywords', 'site_id');

          // 🔹 Fetch latest updated_at timestamp per site
        $latestUpdated = DB::table('krt_site_keywords')
            ->select('site_id', DB::raw('MAX(updated_at) as latest_updated_at'))
            ->whereIn('site_id', $siteIds)
            ->groupBy('site_id')
            ->pluck('latest_updated_at', 'site_id');

        $sites = $sites->map(function ($site) use ($trackedCounts,$latestUpdated) {
                // 🔹 Aggregate historical positions (last 30 days)
                $historicalPositions = HistoricalPosition::where('site_id', $site->id)
                    ->selectRaw('
                        date,
                        SUM(pos_1) as pos_1,
                        SUM(pos_2_3) as pos_2_3,
                        SUM(pos_4_10) as pos_4_10,
                        SUM(pos_11_20) as pos_11_20,
                        SUM(pos_21_50) as pos_21_50,
                        SUM(pos_51_100) as pos_51_100
                    ')
                    ->groupBy('date')
                    ->orderBy('date', 'desc')
                    ->take(30)
                    ->get();

                $latest = $historicalPositions->first();

                $avgPosition = null;
                $avgPositionDelta = 0;

                if ($latest) {
                    $totalKeywords = $latest->pos_1 + $latest->pos_2_3 + $latest->pos_4_10 +
                                    $latest->pos_11_20 + $latest->pos_21_50 + $latest->pos_51_100;

                    Log::info("Latest positions summary", [
                        'site_id' => $site->id,
                        'date' => $latest->date,
                        'pos_1' => $latest->pos_1,
                        'pos_2_3' => $latest->pos_2_3,
                        'pos_4_10' => $latest->pos_4_10,
                        'pos_11_20' => $latest->pos_11_20,
                        'pos_21_50' => $latest->pos_21_50,
                        'pos_51_100' => $latest->pos_51_100,
                        'totalKeywords' => $totalKeywords,
                    ]);

                    if ($totalKeywords > 0) {
                        $weightedSum =
                            ($latest->pos_1 * 1) +
                            ($latest->pos_2_3 * 2.5) +
                            ($latest->pos_4_10 * 7) +
                            ($latest->pos_11_20 * 15) +
                            ($latest->pos_21_50 * 35) +
                            ($latest->pos_51_100 * 75);

                        $avgPosition = round($weightedSum / $totalKeywords, 1);

                      Log::info("Weighted sum details", [
                            'site_id' => $site->id,
                            'pos_1' => $latest->pos_1 . " * 1 = " . ($latest->pos_1 * 1),
                            'pos_2_3' => $latest->pos_2_3 . " * 2.5 = " . ($latest->pos_2_3 * 2.5),
                            'pos_4_10' => $latest->pos_4_10 . " * 7 = " . ($latest->pos_4_10 * 7),
                            'pos_11_20' => $latest->pos_11_20 . " * 15 = " . ($latest->pos_11_20 * 15),
                            'pos_21_50' => $latest->pos_21_50 . " * 35 = " . ($latest->pos_21_50 * 35),
                            'pos_51_100' => $latest->pos_51_100 . " * 75 = " . ($latest->pos_51_100 * 75),
                            'weightedSum' => $weightedSum,
                        ]);

                        Log::info("Calculated avgPosition", [
                            'site_id' => $site->id,
                            'avgPosition' => $avgPosition,
                        ]);
                    }

                    // Compare to previous day
                    $previous = $historicalPositions->skip(1)->first();
                    if ($previous) {
                        $prevTotal = $previous->pos_1 + $previous->pos_2_3 + $previous->pos_4_10 +
                                    $previous->pos_11_20 + $previous->pos_21_50 + $previous->pos_51_100;

                        if ($prevTotal > 0) {
                            $prevWeighted =
                                ($previous->pos_1 * 1) +
                                ($previous->pos_2_3 * 2.5) +
                                ($previous->pos_4_10 * 7) +
                                ($previous->pos_11_20 * 15) +
                                ($previous->pos_21_50 * 35) +
                                ($previous->pos_51_100 * 75);

                            $prevAvg = round($prevWeighted / $prevTotal, 1);
                            $avgPositionDelta = $avgPosition - $prevAvg;
                        }
                    }
                }

                // 🔹 Aggregate historical traffic (monthly)
                $historicalTraffic = HistoricalTraffic::where('site_id', $site->id)
                    ->selectRaw('
                        year,
                        month,
                        search_volume as search_volume,
                        SUM(estimated_daily) as estimated_daily,
                        AVG(competition) as avg_competition,
                        AVG(cpc) as avg_cpc
                    ')
                    ->groupBy('year', 'month')
                    ->orderByRaw('year desc, month desc')
                    ->take(12) // last 12 months
                    ->get();

                // 🔹 Calculate average traffic from historicalTraffic
                $avgTraffic = $historicalTraffic->avg('estimated_daily') ?? 0;

                // 🔹 Keyword movements (up/down)
                $keywordMovements = DB::table('keyword_rank_history as today')
                    ->join('keyword_rank_history as prev', function ($join) {
                        $join->on('today.keyword_id', '=', 'prev.keyword_id')
                            ->on('today.site_id', '=', 'prev.site_id')
                            ->whereRaw('prev.date = (
                                SELECT MAX(date) 
                                FROM keyword_rank_history 
                                WHERE keyword_id = today.keyword_id 
                                AND site_id = today.site_id 
                                AND date < today.date
                            )');
                    })
                    ->select(
                        'today.site_id',
                        'today.date',
                        DB::raw('SUM(CASE WHEN today.rank_absolute < prev.rank_absolute THEN 1 ELSE 0 END) as keywords_up'),
                        DB::raw('SUM(CASE WHEN today.rank_absolute > prev.rank_absolute THEN 1 ELSE 0 END) as keywords_down')
                    )
                    ->groupBy('today.site_id', 'today.date')
                    ->orderBy('today.date', 'desc')
                    ->get()
                    ->groupBy('site_id');
                    $latestTrafficEntry = $historicalTraffic->first();
                    $latestSearchVolume = $latestTrafficEntry->search_volume ?? 0;
                    $trackedCount = (int) ($trackedCounts[$site->id] ?? 0);
                    $latestUpdatedAt = $latestUpdated[$site->id] ?? null;
                    // ✅ Convert timestamp to human-readable format
                    $latestUpdatedHuman = $latestUpdatedAt ? Carbon::parse($latestUpdatedAt)->diffForHumans() : '';
                return [
                    'id' => $site->id,
                    'name' => $site->name ?? $site->website,
                    'domain' => $site->website,
                    'country' => $site->country_code,
                    'website' => $site->website,
                    'description' => $site->description,
                    'business_address' => $site->google_business,
                    'language' => $site->language,
                    'refresh_interval' => $site->refresh_interval,
                    'latestSearchVolume' => (int) $latestSearchVolume,
                    'favicon' => "https://www.google.com/s2/favicons?domain=" . parse_url($site->website, PHP_URL_HOST),
                    'avgPosition' => $avgPosition ?? 0,
                    'avgPositionDelta' => $avgPositionDelta,
                    'avgTraffic' => round($avgTraffic, 1), // ✅ return average traffic
                    'historicalPositions' => $historicalPositions,
                    'historicalTraffic'   => $historicalTraffic,
                    'keywordMovements'    => $keywordMovements[$site->id] ?? [],
                    'total_tracked_keywords' => $trackedCount, // ✅ New field,
                    'latest_keyword_update' => $latestUpdatedHuman, // ✅ Human-readable format
                ];
            });

        return response()->json(['data' => $sites]);
    }

    public function deleteKRTSites(Request $request, $id)
    {
        // ✅ Merge route param into request for validation
        $request->merge(['id' => $id]);

        // ✅ Validate
        $request->validate([
            'id' => 'required|integer|exists:krt_sites,id',
        ], [
            'id.required' => 'The site ID is required.',
            'id.integer'  => 'The site ID must be a valid number.',
            'id.exists'   => 'The specified site does not exist.',
        ]);

        // ✅ Ensure the user owns the site
        $userId = Auth::id();
        $site = KrtSite::where('id', $id)
            ->where('user_id', $userId)
            ->first();

        if (!$site) {
            return response()->json([
                'status'  => 'error',
                'message' => 'You are not authorized to delete this site or it does not exist.'
            ], 403);
        }

        // ✅ Delete the site
        $site->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Site deleted successfully.'
        ], 200);
    }




    public function updateKRTSites(Request $request, $id)
    {
        $request->validate([
            'name'             => 'nullable|string|max:255',
            'description'      => 'nullable|string',
            'language'         => 'required|string|max:50',
            'refresh_interval' => 'required|string|in:daily,weekly,monthly',
        ]);

        $site = KrtSite::where('id', $id)->where('user_id', auth()->id())->firstOrFail();
        $site->update([
            'name'             => $request->name,
            'description'      => $request->description,
            'language'         => $request->language,
            'refresh_interval' => $request->refresh_interval,
        ]);

        return response()->json([
            'message' => 'Site updated successfully',
            'data'    => $site
        ]);
    }


        public function getKeywordsAndPositions(Request $request)
        {
            ini_set('max_execution_time', 600);

            $url = $request->input('website', 'expedia.com');
            $location_code = $request->input('location_code', 2840);

            $username = env('DATAFORSEO_LOGIN');
            $password = env('DATAFORSEO_PASSWORD');

            // Step 1: Fetch keywords for site
            $payload = [[
                "target" => $url,
                "location_code" => $location_code,
            ]];

            $keywordsResponse = Http::withBasicAuth($username, $password)
                ->timeout(180) // prevent endless hang
                ->post("https://api.dataforseo.com/v3/keywords_data/google_ads/keywords_for_site/live", $payload);

            if (!$keywordsResponse->successful()) {
                Log::error("❌ Keyword API failed", [
                    'payload' => $payload,
                    'response' => $keywordsResponse->json()
                ]);

                return response()->json([
                    'error' => 'Failed to fetch keywords',
                    'details' => $keywordsResponse->json()
                ], $keywordsResponse->status());
            }

            $keywordsData = $keywordsResponse->json();
            $keywords = collect($keywordsData['tasks'][0]['result'] ?? [])
                ->take(5) // limit keywords to avoid overload
                ->pluck('keyword')
                ->values();

            if ($keywords->isEmpty()) {
                return response()->json(['message' => 'No keywords found']);
            }

            // Step 2: Prepare SERP payloads
            $serpPayloads = $keywords->map(function ($keyword) use ($url, $location_code) {
                return [[
                    "language_code" => "en",
                    "location_code" => $location_code,
                    "keyword" => $keyword,
                    "target" => $url,
                    "calculate_rectangles" => true
                ]];
            });

            // Step 3: Send requests in parallel
            $responses = Http::pool(function ($pool) use ($serpPayloads, $username, $password) {
                return $serpPayloads->map(function ($payload) use ($pool, $username, $password) {
                    return $pool->withBasicAuth($username, $password)
                        ->timeout(60)
                        ->post("https://api.dataforseo.com/v3/serp/google/organic/live/advanced", $payload);
                });
            });

            // Step 4: Collect results
            $results = [];
            foreach ($responses as $i => $res) {
                $keyword = $keywords[$i];

                if ($res->successful()) {
                    $data = $res->json();
                    $item = $data['tasks'][0]['result'][0]['items'][0] ?? null;

                    $results[] = [
                        "keyword"  => $keyword,
                        "position" => $item['rank_absolute'] ?? null,
                        "title"    => $item['title'] ?? null,
                        "url"      => $item['url'] ?? null,
                    ];
                } else {
                    $results[] = [
                        "keyword" => $keyword,
                        "position" => null,
                        "error" => "Failed to fetch SERP"
                    ];
                }
            }

            return response()->json($results);
        }

        public function addKRTSitesKeyword(Request $request)
        {
            set_time_limit(600);
            $validated = $request->validate([
                // Selected (tracked) keywords
                'keywords' => 'required|array',
                'keywords.*.id' => 'nullable|integer',
                'keywords.*.site_id' => 'required|integer|exists:krt_sites,id',
                'keywords.*.keyword' => 'required|string',
                'keywords.*.position' => 'nullable|integer',
                'keywords.*.url' => 'nullable|string',
                'keywords.*.device' => 'nullable|string|in:desktop,mobile',
                'keywords.*.location' => 'nullable|string',
                'keywords.*.country_code' => 'nullable|string|size:2',
                'keywords.*.tracked' => 'boolean',

                // All keywords (tracked + untracked)
                'all_keywords' => 'required|array',
                'all_keywords.*.site_id' => 'required|integer|exists:krt_sites,id',
                'all_keywords.*.keyword' => 'required|string',
                'all_keywords.*.position' => 'nullable|integer',
                'all_keywords.*.url' => 'nullable|string',
                'all_keywords.*.device' => 'nullable|string|in:desktop,mobile',
                'all_keywords.*.location' => 'nullable|string',
                'all_keywords.*.country_code' => 'nullable|string|size:2',
                'all_keywords.*.tracked' => 'nullable|boolean',
            ]);

            $results = [];

            try {
                
                $isUpdate = collect($validated['keywords'])->contains(fn($kw) => !empty($kw['id']));

                if (!$isUpdate) {
                    foreach ($validated['all_keywords'] as $kw) {
                        SiteKeyword::create([
                            'site_id'      => $kw['site_id'],
                            'keyword'      => $kw['keyword'],
                            'position'     => $kw['position'] ?? null,
                            'url'          => $kw['url'] ?? null,
                            'device'       => $kw['device'] ?? 'desktop',
                            'location'     => $kw['location'] ?? 'United States',
                            'country_code' => $kw['country_code'] ?? 'US',
                            'tracked'      => $kw['tracked'] ?? false,
                        ]);
                    }
                }


                // 2️⃣ Save SELECTED (tracked) keywords in krt_site_keywords
                foreach ($validated['keywords'] as $kw) {
                    if (!empty($kw['id'])) {
                        // Update existing tracked keyword
                        KrtSiteKeyword::where('id', $kw['id'])->update([
                            'keyword'      => $kw['keyword'],
                            'position'     => $kw['position'] ?? null,
                            'url'          => $kw['url'] ?? null,
                            'device'       => $kw['device'] ?? 'desktop',
                            'location'     => $kw['location'] ?? 'United States',
                            'country_code' => $kw['country_code'] ?? 'US',
                            'tracked'      => $kw['tracked'] ?? false,
                        ]);
                    } else {
                        // Insert new tracked keyword
                        $krtKeyword = KrtSiteKeyword::create([
                            'site_id'      => $kw['site_id'],
                            'keyword'      => $kw['keyword'],
                            'position'     => $kw['position'] ?? null,
                            'url'          => $kw['url'] ?? null,
                            'device'       => $kw['device'] ?? 'desktop',
                            'location'     => $kw['location'] ?? 'United States',
                            'country_code' => $kw['country_code'] ?? 'US',
                            'tracked'      => true,
                        ]);

                        $keyword    = $kw['keyword'];
                        $url        = $kw['url'] ?? null;
                        $location   = $kw['location'] ?? 'United States';
                        $locationCode = 2840; // default US — adapt dynamically if needed

                        $intent       = $this->fetchSearchIntent($keyword);
                        $volume       = $this->fetchSearchVolume($keyword, $locationCode);
                        $serpData     = $this->fetchSerpPosition($keyword, $url, $locationCode);
                        $extras       = $this->fetchRankedKeywordInfo($url, $location);

                        $domain = parse_url($url, PHP_URL_HOST);
                        if (!$domain) {
                            $domain = strtolower(trim($url));
                            $domain = preg_replace('#^https?://#', '', $domain);
                        }

                        $searchVisibility = $this->fetchSearchVisibility(
                            $keyword,
                            $locationCode,
                            'en',
                            $domain
                        );

                        $ctr=$this->getCTRByRank($serpData['position']);
                        $estimatedTraffic = round($volume * $ctr);

                        /* ======================================================
                        *  🔹 Save into keyword_tracking
                        * ====================================================== */
                        KeywordTracking::create([
                            'site_id'           => $kw['site_id'],
                            'keyword_site_id'   => $krtKeyword->id,
                            'url'               => $url,
                            'date'              => now()->toDateString(),
                            'search_intent'     => $intent['label'] ?? null,
                            'starting_position' => $kw['position'] ?? null,
                            'current_position'  => $serpData['position'] ?? null,
                            'historical'        => json_encode($extras['monthly_searches'] ?? []),
                            'serp_features'     => json_encode($extras['serp_item_types'] ?? []),
                            'search_volume'     => $volume ?? 0,
                            'location'          => $location,
                            'estimated_traffic' => $estimatedTraffic,
                            'created_at'        => now(),
                            'updated_at'        => now(),
                        ]);

                        // ========== DataForSEO API Calls (Only for new keywords) ==========

                        // 3️⃣ Traffic Data
                        $responseTraffic = Http::withBasicAuth(env('DATAFORSEO_LOGIN'), env('DATAFORSEO_PASSWORD'))
                            ->timeout(60)
                            ->post("https://api.dataforseo.com/v3/dataforseo_labs/google/keywords_for_site/live", [[
                                "target"             => $kw['url'],
                                "language_code"      => "en",
                                "location_code"      => 2840,
                                "include_serp_info"  => true,
                                "include_subdomains" => true,
                                "limit"              => 3
                            ]]);

                        if ($responseTraffic->successful()) {
                            $items = $responseTraffic->json('tasks.0.result.0.items') ?? [];
                            foreach ($items as $item) {
                                $keywordInfo = $item['keyword_info'] ?? null;
                                if ($keywordInfo && isset($keywordInfo['monthly_searches'])) {
                                    foreach ($keywordInfo['monthly_searches'] as $ms) {
                                        HistoricalTraffic::updateOrCreate(
                                            [
                                                'site_id'    => $kw['site_id'],
                                                'keyword_id' => $krtKeyword->id,
                                                'year'       => $ms['year'],
                                                'month'      => $ms['month'],
                                            ],
                                            [
                                                'search_volume'   => $ms['search_volume'] ?? 0,
                                                'estimated_daily' => ceil(($ms['search_volume'] ?? 0) / 30),
                                                'competition'     => $keywordInfo['competition'] ?? 0,
                                                'cpc'             => $keywordInfo['cpc'] ?? 0,
                                                'currency'        => 'USD',
                                            ]
                                        );
                                    }
                                }
                            }
                        }

                        // 4️⃣ Rank Tracking (SERP)
                        $responseRank = Http::withBasicAuth(env('DATAFORSEO_LOGIN'), env('DATAFORSEO_PASSWORD'))
                            ->timeout(60)
                            ->post('https://api.dataforseo.com/v3/serp/google/organic/live/advanced', [[
                                "language_code" => "en",
                                "location_code" => 2840,
                                "keyword"       => $kw['keyword'],
                                "device"        => $kw['device'] ?? "desktop",
                                "target"        => parse_url($kw['url'] ?? '', PHP_URL_HOST)
                            ]]);

                        $rank = null;
                        if ($responseRank->successful()) {
                            $items = $responseRank->json('tasks.0.result.0.items') ?? [];
                            foreach ($items as $item) {
                                if (!empty($kw['url']) && str_contains($item['url'], $kw['url'])) {
                                    $rank = $item['rank_absolute'];

                                    KeywordRankHistory::updateOrCreate(
                                        [
                                            'site_id'    => $kw['site_id'],
                                            'keyword_id' => $krtKeyword->id,
                                            'date'       => now()->toDateString(),
                                        ],
                                        [
                                            'rank_group'    => $item['rank_group'] ?? null,
                                            'rank_absolute' => $item['rank_absolute'] ?? null,
                                            'url'           => $item['url'] ?? null,
                                            'domain'        => parse_url($item['url'], PHP_URL_HOST),
                                            'device'        => $kw['device'] ?? 'desktop',
                                            'location'      => $kw['location'] ?? 'United States',
                                            'country_code'  => $kw['country_code'] ?? 'US',
                                        ]
                                    );

                                    break;
                                }
                            }
                        }



                        Log::info('Kw Position: ' . $kw['position']);
                        Log::info('Rank Rank: ' . $rank);

                        //$finalRank = $kw['position'] ?? $rank;
                        $finalRank = $kw['position'];
                        // 5️⃣ Historical Positions (daily snapshot)
                        if ($finalRank) {

                            Log::info("Saving Historical Position", [
                                'site_id'    => $kw['site_id'],
                                'keyword_id' => $krtKeyword->id,
                                'rank'       => $finalRank,  // 👈 actual rank logged
                                'date'       => now()->toDateString(),
                                'bucket'     => match(true) {
                                    $finalRank === 1               => 'pos_1',
                                    $finalRank >= 2 && $finalRank <= 3  => 'pos_2_3',
                                    $finalRank >= 4 && $finalRank <= 10 => 'pos_4_10',
                                    $finalRank >= 11 && $finalRank <= 20 => 'pos_11_20',
                                    $finalRank >= 21 && $finalRank <= 50 => 'pos_21_50',
                                    $finalRank >= 51 && $finalRank <= 100 => 'pos_51_100',
                                    default => 'out_of_range'
                                }
                            ]);


                            HistoricalPosition::updateOrCreate(
                                [
                                    'site_id'    => $kw['site_id'],
                                    'keyword_id' => $krtKeyword->id,
                                    'date'       => now()->toDateString(),
                                ],
                                [
                                    'pos_1'      => ($finalRank === 1) ? 1 : 0,
                                    'pos_2_3'    => ($finalRank >= 2 && $finalRank <= 3) ? 1 : 0,
                                    'pos_4_10'   => ($finalRank >= 4 && $finalRank <= 10) ? 1 : 0,
                                    'pos_11_20'  => ($finalRank >= 11 && $finalRank <= 20) ? 1 : 0,
                                    'pos_21_50'  => ($finalRank >= 21 && $finalRank <= 50) ? 1 : 0,
                                    'pos_51_100' => ($finalRank >= 51 && $finalRank <= 100) ? 1 : 0,
                                ]
                            );
                        }


                        // 5️⃣ Calculate Keyword Tracking 
                        

                        $results[] = [
                            'krt_keyword'        => $krtKeyword,
                            'historical_traffic' => true,
                            'rank'               => $rank,
                        ];
                    }
                }
                return response()->json([
                    'message' => '✅ Keywords saved/updated successfully',
                    'data'    => $results
                ]);

            } catch (\Throwable $e) {
                return response()->json([
                    'message' => '❌ Failed to save keywords',
                    'error'   => $e->getMessage(),
                ], 500);
            }
        }

        public function getKRTSitesKeywords(Request $request)
        {
            $validated = $request->validate([
                'site_id' => 'required|integer|exists:krt_sites,id',
            ], [
                'site_id.required' => 'The site_id query parameter is required.',
                'site_id.integer'  => 'The site_id must be a valid number.',
                'site_id.exists'   => 'The specified site does not exist in the database.',
            ]);
            $siteId = $validated['site_id'];
            $keywords = KrtSiteKeyword::where('site_id', $siteId)->get();
            return response()->json([
                'status' => 'success',
                'data'   => $keywords
            ], 200);
        }


        public function updateKeywordTracking(Request $request, $id)
        {
            $keyword = KrtSiteKeyword::findOrFail($id);
            $keyword->tracked = $request->tracked;
            $keyword->save();

            return response()->json(['messsage' => '✅ Tracking status updated']);
        }

        public function deleteKeyword($id)
        {
            KrtSiteKeyword::where('id', $id)->delete();
            return response()->json(['message' => '🗑 Keyword deleted']);
        }

        public function getMetrics(Request $request)
        {
            $request->validate([
                'keywords' => 'required|array',
                'target'   => 'required|string',
                'location_code' => 'required|integer',
                'language_code' => 'required|string'
            ]);

            $username = env('DATAFORSEO_LOGIN');
            $password = env('DATAFORSEO_PASSWORD');

            $payload = [];

            foreach ($request->keywords as $keyword) {
                $payload[] = [
                    "language_code" => $request->language_code,
                    "location_code" => $request->location_code,
                    "keyword" => $keyword,
                    "target" => $request->target,
                    "device" => "desktop"
                ];
            }

            $response = Http::withBasicAuth($username, $password)
                ->post("https://api.dataforseo.com/v3/serp/google/organic/live/advanced", $payload);

            if (!$response->successful()) {
                return response()->json([
                    'error' => 'Failed to fetch SERP data',
                    'details' => $response->json()
                ], $response->status());
            }

            $results = [];
            $data = $response->json();

            foreach ($data['tasks'] as $task) {
                if (!empty($task['result'][0]['items'])) {
                    $item = $task['result'][0]['items'][0];
                    $results[] = [
                        "keyword" => $task['data']['keyword'],
                        "rank_absolute" => $item['rank_absolute'] ?? null,
                        "url" => $item['url'] ?? null,
                    ];
                }
            }

            // ✅ Metrics
            $trackedKeywords = count($results);
            $keywordsInTop10 = collect($results)->filter(fn($r) => $r['rank_absolute'] && $r['rank_absolute'] <= 10)->count();
            $avgPosition = round(collect($results)->filter(fn($r) => $r['rank_absolute'])->avg('rank_absolute'), 2);

            return response()->json([
                "tracked_keywords" => $trackedKeywords,
                "keywords_in_top_10" => $keywordsInTop10,
                "avg_position" => $avgPosition,
                "raw_results" => $results
            ]);
        }

       public function getSiteOverview($siteId)
        {
            // ✅ Find the latest date in historical_positions
            $latestDate = DB::table('historical_positions')
                ->where('site_id', $siteId)
                ->max('date');

            $keywordsInTop10 = 0;
            $avgPosition = 0;

            if ($latestDate) {
                $latestRow = DB::table('historical_positions')
                    ->select(
                        DB::raw("SUM(pos_1) as pos_1"),
                        DB::raw("SUM(pos_2_3) as pos_2_3"),
                        DB::raw("SUM(pos_4_10) as pos_4_10"),
                        DB::raw("SUM(pos_11_20) as pos_11_20"),
                        DB::raw("SUM(pos_21_50) as pos_21_50"),
                        DB::raw("SUM(pos_51_100) as pos_51_100")
                    )
                    ->where('site_id', $siteId)
                    ->where('date', $latestDate)
                    ->first();

                // ✅ Keywords in Top 10
                $keywordsInTop10 =
                    ($latestRow->pos_1 ?? 0) +
                    ($latestRow->pos_2_3 ?? 0) +
                    ($latestRow->pos_4_10 ?? 0);

                // ✅ Avg Position for latest date
                $totalKeywords =
                    ($latestRow->pos_1 ?? 0) +
                    ($latestRow->pos_2_3 ?? 0) +
                    ($latestRow->pos_4_10 ?? 0) +
                    ($latestRow->pos_11_20 ?? 0) +
                    ($latestRow->pos_21_50 ?? 0) +
                    ($latestRow->pos_51_100 ?? 0);

                if ($totalKeywords > 0) {
                    $avgPosition = (
                        ($latestRow->pos_1 * 1) +
                        ($latestRow->pos_2_3 * 2.5) +
                        ($latestRow->pos_4_10 * 7) +
                        ($latestRow->pos_11_20 * 15.5) +
                        ($latestRow->pos_21_50 * 35.5) +
                        ($latestRow->pos_51_100 * 75.5)
                    ) / $totalKeywords;
                }
            }

            // ✅ Tracked keyword count (from krt_site_keywords)
            $trackedKeywords = DB::table('krt_site_keywords')
                ->where('site_id', $siteId)
                ->where('tracked', 1)
                ->count();

            $metrics = [
                'tracked_keywords'   => $trackedKeywords,
                'keywords_in_top_10' => $keywordsInTop10,
                'avg_position'       => round($avgPosition, 2)
            ];

            // ✅ Historical positions with avg_position per date
            $historyRaw = DB::table('historical_positions')
                ->select(
                    'date',
                    DB::raw("SUM(pos_1) as pos_1"),
                    DB::raw("SUM(pos_2_3) as pos_2_3"),
                    DB::raw("SUM(pos_4_10) as pos_4_10"),
                    DB::raw("SUM(pos_11_20) as pos_11_20"),
                    DB::raw("SUM(pos_21_50) as pos_21_50"),
                    DB::raw("SUM(pos_51_100) as pos_51_100")
                )
                ->where('site_id', $siteId)
                ->groupBy('date')
                ->orderBy('date', 'asc')
                ->get();

            // Add avg_position per row
            $history = $historyRaw->map(function ($row) {
                $totalKeywords =
                    $row->pos_1 +
                    $row->pos_2_3 +
                    $row->pos_4_10 +
                    $row->pos_11_20 +
                    $row->pos_21_50 +
                    $row->pos_51_100;

                $avg = 0;
                if ($totalKeywords > 0) {
                    $avg = (
                        ($row->pos_1 * 1) +
                        ($row->pos_2_3 * 2.5) +
                        ($row->pos_4_10 * 7) +
                        ($row->pos_11_20 * 15.5) +
                        ($row->pos_21_50 * 35.5) +
                        ($row->pos_51_100 * 75.5)
                    ) / $totalKeywords;
                }

                return (object)[
                    'date'         => $row->date,
                    'pos_1'        => $row->pos_1,
                    'pos_2_3'      => $row->pos_2_3,
                    'pos_4_10'     => $row->pos_4_10,
                    'pos_11_20'    => $row->pos_11_20,
                    'pos_21_50'    => $row->pos_21_50,
                    'pos_51_100'   => $row->pos_51_100,
                    'avg_position' => round($avg, 2)
                ];
            });

            return response()->json([
                'metrics' => $metrics,
                'historical_positions' => $history
            ]);
        }

        public function getTop10KeywordsHistory($siteId)
        {
            $results = DB::table('krt_sites_keywords')
                ->select(
                    DB::raw("DATE(created_at) as date"),
                    DB::raw("SUM(CASE WHEN position <= 10 THEN 1 ELSE 0 END) as top_10_count")
                )
                ->where('site_id', $siteId)
                ->where('tracked', 1)
                ->groupBy(DB::raw("DATE(created_at)"))
                ->orderBy('date', 'asc')
                ->get();

            return response()->json($results);
        }

        public function getAvgPositionHistory($siteId)
        {
            $results = DB::table('krt_sites_keywords')
                ->select(
                    DB::raw("DATE(created_at) as date"),
                    DB::raw("AVG(position) as avg_position")
                )
                ->where('site_id', $siteId)
                ->where('tracked', 1)
                ->whereNotNull('position')
                ->groupBy(DB::raw("DATE(created_at)"))
                ->orderBy('date', 'asc')
                ->get();

            return response()->json($results);
        }

        public function getSiteDescription($id)
        {
            $userId = auth()->id();

            $site = KrtSite::where('id', $id)
                ->where('user_id', $userId)
                ->select('id', 'description','name')
                ->firstOrFail();

            return response()->json($site);
        }

        public function updateSiteDescription(Request $request, $id)
        {
            $userId = auth()->id();

            $request->validate([
                'description' => 'nullable|string|max:500',
            ]);

            $site = KrtSite::where('id', $id)
                ->where('user_id', $userId)
                ->firstOrFail();

            $site->update([
                'description' => $request->description,
            ]);

            return response()->json([
                'message' => '✅ Description updated successfully',
                'description' => $site->description
            ]);
        }

    /**
     * Fetch keywords by site_id (with related krt_sites data)
     */
        public function getKeywordsBySite($siteId)
        {
            $userId = auth()->id();

            $keywords = KrtSiteKeyword::with('site') // <-- eager load relation
                ->where('site_id', $siteId)
                ->where('tracked',1)
                ->whereHas('site', function ($query) use ($userId) {
                    $query->where('user_id', $userId);
                })
                ->get([
                    'id',
                    'site_id',
                    'keyword',
                    'position',
                    'url',
                    'device',
                    'location',
                    'country_code',
                    'search_volume',
                    'cpc',
                    'tracked',
                    'created_at',
                    'updated_at'
                ]);

            return response()->json([
                'status' => 'success',
                'site_id' => $siteId,
                'count' => $keywords->count(),
                'keywords' => $keywords
            ]);
        }
                
        public function getCompetitors(Request $request)
        {
            $request->validate([
                'site_id' => 'required|integer',
                'keywords' => 'required|array',
                'keywords.*.keyword' => 'required|string',
                'keywords.*.location_code' => 'required|integer',
                'keywords.*.language_code' => 'required|string',
            ]);

            $siteId = $request->input('site_id');
            $keywordsPayload = $request->input('keywords');
            $results = [];

            foreach ($keywordsPayload as $k) {
                // 👉 1. Check if we already have fresh data (within 7 days)
                $latestSnapshot = CompetitorVisibility::where('site_id', $siteId)
                    ->where('keyword', $k['keyword'])
                    ->orderByDesc('snapshot_date')
                    ->first();

                if ($latestSnapshot && Carbon::parse($latestSnapshot->snapshot_date)->gt(Carbon::now()->subDays(7))) {
                    $competitors = CompetitorVisibility::where('site_id', $siteId)
                        ->where('keyword', $k['keyword'])
                        ->get();
                    
                    $results[] = [
                        'keyword' => $k['keyword'],
                        'competitors' => $competitors,
                        'source' => 'database'
                    ];
                    continue;
                }

                try {
                    $response = Http::withBasicAuth(
                        config('services.dataforseo.login'),
                        config('services.dataforseo.password')
                    )->post('https://api.dataforseo.com/v3/dataforseo_labs/google/serp_competitors/live', [
                        [
                            'keywords' => [$k['keyword']], // must be array
                            'location_code' => $k['location_code'],
                            'language_code' => $k['language_code'],
                            'include_subdomains' => true,
                            'limit' => 100,
                        ]
                    ]);

                    $data = $response->json();
                    $competitors = $data['tasks'][0]['result'][0]['items'] ?? [];

                    foreach ($competitors as $c) {
                        CompetitorVisibility::updateOrCreate(
                            [
                                'site_id' => $siteId,
                                'keyword' => $k['keyword'],
                                'domain' => $c['domain'],
                                'snapshot_date' => Carbon::today()->toDateString(),
                            ],
                            [
                                'avg_position' => $c['avg_position'] ?? null,
                                'keywords_count' => $c['keywords_count'] ?? 0,
                                'visibility' => $c['visibility'] ?? 0,
                                'change_percentage' => null,
                            ]
                        );
                    }

                    $results[] = [
                        'keyword' => $k['keyword'],
                        'competitors' => $competitors,
                        'source' => 'api'
                    ];

                } catch (\Exception $e) {
                    $results[] = [
                        'keyword' => $k['keyword'],
                        'competitors' => [],
                        'error' => $e->getMessage(),
                    ];
                }
            }

            return response()->json([
                'status' => 'success',
                'count' => count($results),
                'data' => $results,
            ]);
        }


        private function getCTRByRank($rank)
        {
            if ($rank == 1) return 0.32;
            if ($rank == 2) return 0.25;
            if ($rank == 3) return 0.18;
            if ($rank == 4) return 0.12;
            if ($rank == 5) return 0.10;
            if ($rank <= 10) return 0.06;
            return 0.01;
        }


        public function getKeywordTrackerMetrics(Request $request)
        {
            $request->validate([
                'site_id' => 'required|integer|exists:krt_sites,id',
            ]);

            $siteId = $request->site_id;

            // ✅ Subquery for latest date per keyword_site_id
            $latestSub = DB::table('keyword_tracking as kt1')
                ->select('kt1.keyword_site_id', DB::raw('MAX(kt1.date) as latest_date'))
                ->groupBy('kt1.keyword_site_id');

            // ✅ Main query: only latest record per keyword_site_id
            $latestRecords = DB::table('keyword_tracking as kt')
                ->joinSub($latestSub, 'latest', function ($join) {
                    $join->on('kt.keyword_site_id', '=', 'latest.keyword_site_id')
                        ->on('kt.date', '=', 'latest.latest_date');
                })
                ->join('krt_site_keywords as kw', 'kw.id', '=', 'kt.keyword_site_id')
                ->where('kw.tracked', 1)
                ->where('kt.site_id', $siteId)
                ->orderBy('kt.date', 'desc')
                ->select('kt.*', 'kw.keyword', 'kw.url as keyword_url', 'kw.device')
                ->get();

            // ✅ Transform latest results
            $results = $latestRecords->map(function ($tracking) {
                return [
                    'keyword'           => $tracking->keyword,
                    'url'               => $tracking->url ?? $tracking->keyword_url,
                    'device'            => $tracking->device,
                    'starting_position' => $tracking->starting_position,
                    'position'          => $tracking->current_position,
                    'main_intent'       => $tracking->search_intent,
                    'search_volume'     => $tracking->search_volume,
                    'rank_group'        => $tracking->current_position,
                    'estimated_traffic' => $tracking->estimated_traffic,
                    'search_visibility' => $tracking->search_visibility ?? null,
                    'serp_item_types'   => json_decode($tracking->serp_features, true) ?? [],
                    'monthly_searches'  => json_decode($tracking->historical, true) ?? [],
                    'location'          => $tracking->location,
                    'date'              => $tracking->date,
                    'created_at'        => $tracking->created_at ?? null,
                ];
            });

            // ✅ Also fetch *all* records (not just latest)
            $latestResults = DB::table('keyword_tracking as kt')
                ->join('krt_site_keywords as kw', 'kw.id', '=', 'kt.keyword_site_id')
                ->where('kw.tracked', 1)
                ->where('kt.site_id', $siteId)
                ->orderBy('kt.date', 'desc')
                ->select('kt.*', 'kw.keyword', 'kw.url as keyword_url', 'kw.device')
                ->get()
                ->map(function ($tracking) {
                    return [
                        'keyword'           => $tracking->keyword,
                        'url'               => $tracking->url ?? $tracking->keyword_url,
                        'starting_position' => $tracking->starting_position,
                        'device'            => $tracking->device, // ✅ Added device
                        'position'          => $tracking->current_position,
                        'main_intent'       => $tracking->search_intent,
                        'search_volume'     => $tracking->search_volume,
                        'rank_group'        => $tracking->current_position,
                        'estimated_traffic' => $tracking->estimated_traffic,
                        'search_visibility' => $tracking->search_visibility ?? null,
                        'serp_item_types'   => json_decode($tracking->serp_features, true) ?? [],
                        'monthly_searches'  => json_decode($tracking->historical, true) ?? [],
                        'location'          => $tracking->location,
                        'date'              => $tracking->date,
                        'created_at'        => $tracking->created_at ?? null,
                    ];
                });

            // ✅ Return both
            return response()->json([
                'status'        => 'success',
                'data'          => $results,        // latest only
                'latestResults' => $latestResults,  // all records
            ]);
        }


        private function fetchSearchIntent(string $keyword): array
        {
            $response = Http::withBasicAuth(env('DATAFORSEO_LOGIN'), env('DATAFORSEO_PASSWORD'))
                ->withHeaders(['Content-Type' => 'application/json'])
                ->post('https://api.dataforseo.com/v3/dataforseo_labs/google/search_intent/live', [[
                    'language_code' => 'en',
                    'keywords' => [$keyword]
                ]]);

            $item = $response->json()['tasks'][0]['result'][0]['items'][0] ?? null;

            return [
                'label' => $item['keyword_intent']['label'] ?? null,
                'probability' => $item['keyword_intent']['probability'] ?? null,
                'secondary' => $item['secondary_keyword_intents'] ?? [],
            ];
        }

        private function fetchSearchVolume(string $keyword, int $locationCode): int
        {
            $response = Http::withBasicAuth(env('DATAFORSEO_LOGIN'), env('DATAFORSEO_PASSWORD'))
                ->withHeaders(['Content-Type' => 'application/json'])
                ->post('https://api.dataforseo.com/v3/keywords_data/google/search_volume/live', [[
                    'location_code' => $locationCode,
                    'keywords' => [$keyword],
                    'search_partners' => true
                ]]);

            return $response->json()['tasks'][0]['result'][0]['search_volume'] ?? 0;
        }

        private function fetchSerpPosition(string $keyword, string $targetUrl, int $locationCode): array
        {
            $response = Http::withBasicAuth(env('DATAFORSEO_LOGIN'), env('DATAFORSEO_PASSWORD'))
                ->timeout(60)
                ->withHeaders(['Content-Type' => 'application/json'])
                ->post('https://api.dataforseo.com/v3/serp/google/organic/live/advanced', [[
                    'keyword' => $keyword,
                    'location_code' => $locationCode,
                    'language_code' => 'en',
                    'device' => 'desktop'
                ]]);

            $items = $response->json()['tasks'][0]['result'][0]['items'] ?? [];

            foreach ($items as $item) {
                if (rtrim($item['url'] ?? '', '/') === $targetUrl) {
                    return [
                        'position' => $item['rank_absolute'] ?? $item['position'] ?? null,
                        'rank_group' => $item['rank_group'] ?? null,
                    ];
                }
            }

            return ['position' => null, 'rank_group' => null];
        }

        private function fetchRankedKeywordInfo(string $url,string $location): array
        {
            $response = Http::withBasicAuth(env('DATAFORSEO_LOGIN'), env('DATAFORSEO_PASSWORD'))
                ->withHeaders(['Content-Type' => 'application/json'])
                ->post('https://api.dataforseo.com/v3/dataforseo_labs/google/ranked_keywords/live', [[
                    'target' => parse_url($url, PHP_URL_HOST),
                    'language_name' => 'English',
                    'location_name' => $location,
                    'load_rank_absolute' => true,
                    'limit' => 1
                ]]);

            $item = $response->json()['tasks'][0]['result'][0]['items'][0] ?? null;

            return [
                'serp_item_types' => $item['keyword_data']['serp_info']['serp_item_types'] ?? [],
                'monthly_searches' => $item['keyword_data']['keyword_info']['monthly_searches'] ?? [],
            ];
        }

        private function fetchSearchVisibility(
        string $keyword,
        int $locationCode,
        string $languageCode = 'en',
        ?string $domain = null   // <-- allow null
        ): float {
            if (empty($domain)) {
                return 0.0; // fallback instead of breaking
            }

            $response = Http::withBasicAuth(
                config('services.dataforseo.login'),
                config('services.dataforseo.password')
            )->post('https://api.dataforseo.com/v3/dataforseo_labs/google/serp_competitors/live', [[
                'keywords' => [$keyword],
                'location_code' => $locationCode,
                'language_code' => $languageCode,
                'include_subdomains' => true,
                'limit' => 100,
            ]]);

            $data = $response->json();
            $items = $data['tasks'][0]['result'][0]['items'] ?? [];

            $matched = collect($items)->first(function ($item) use ($domain) {
                return strtolower($item['domain']) === strtolower($domain);
            });

            return $matched['visibility'] ?? 0.0;
        }


        public function recrawl(Request $request)
        {
           ini_set('max_execution_time', 600);
           $request->validate([
                'keywords' => 'required|array|min:1',
                'keywords.*.site_id' => 'required|integer|exists:krt_sites,id',
                'keywords.*.keyword_id' => 'required|integer',
                'keywords.*.keyword' => 'required|string|max:255',
                'keywords.*.url' => 'required|url',
                'keywords.*.device' => 'required|in:desktop,mobile',
                'keywords.*.location' => 'required|string',
                'keywords.*.country_code' => 'required|string|size:2'
            ]);

            $results = [];
            $today = now()->toDateString();

            foreach ($request->keywords as $kw) {
                $locationCode = $this->mapLocationToCode($kw['location']);

                // 🔹 Call DataForSEO API
                $responseRank = Http::withBasicAuth(env('DATAFORSEO_LOGIN'), env('DATAFORSEO_PASSWORD'))
                    ->timeout(300)
                    ->post('https://api.dataforseo.com/v3/serp/google/organic/live/advanced', [[
                        "language_code" => "en",
                        "location_code" => $locationCode,
                        "keyword"       => $kw['keyword'],
                        "device"        => $kw['device'],
                        "target"        => parse_url($kw['url'], PHP_URL_HOST)
                    ]]);

                $rank = null;
                $rankAbsolute = null;
                $rankUrl = null;

                if ($responseRank->successful()) {
                    $items = $responseRank->json('tasks.0.result.0.items') ?? [];
                    foreach ($items as $item) {
                        if (!empty($kw['url']) && str_contains($item['url'], $kw['url'])) {
                            $rank = $item['rank_group'] ?? null;
                            $rankAbsolute = $item['rank_absolute'] ?? null;
                            $rankUrl = $item['url'] ?? null;
                            break;
                        }
                    }
                }

                if ($rank !== null) {
                    // ✅ Check keyword_rank_history
                    $history = KeywordRankHistory::where('site_id', $kw['site_id'])
                        ->where('keyword_id', $kw['keyword_id'])
                        ->where('date', $today)
                        ->first();

                    if ($history) {
                        $history->update([
                            'rank_group'    => $rank,
                            'rank_absolute' => $rankAbsolute,
                            'url'           => $rankUrl,
                            'domain'        => parse_url($rankUrl, PHP_URL_HOST),
                            'device'        => $kw['device'],
                            'location'      => $kw['location'],
                            'country_code'  => $kw['country_code'],
                        ]);
                    } else {
                        KeywordRankHistory::create([
                            'site_id'    => $kw['site_id'],
                            'keyword_id' => $kw['keyword_id'],
                            'date'       => $today,
                            'rank_group'    => $rank,
                            'rank_absolute' => $rankAbsolute,
                            'url'           => $rankUrl,
                            'domain'        => parse_url($rankUrl, PHP_URL_HOST),
                            'device'        => $kw['device'],
                            'location'      => $kw['location'],
                            'country_code'  => $kw['country_code'],
                        ]);
                    }

                    // ✅ Check historical_positions
                    $position = HistoricalPosition::where('site_id', $kw['site_id'])
                        ->where('keyword_id', $kw['keyword_id'])
                        ->where('date', $today)
                        ->first();

                    $posData = [
                        'pos_1'      => ($rank === 1) ? 1 : 0,
                        'pos_2_3'    => ($rank >= 2 && $rank <= 3) ? 1 : 0,
                        'pos_4_10'   => ($rank >= 4 && $rank <= 10) ? 1 : 0,
                        'pos_11_20'  => ($rank >= 11 && $rank <= 20) ? 1 : 0,
                        'pos_21_50'  => ($rank >= 21 && $rank <= 50) ? 1 : 0,
                        'pos_51_100' => ($rank >= 51 && $rank <= 100) ? 1 : 0,
                    ];

                    if ($position) {
                        $position->update($posData);
                    } else {
                        HistoricalPosition::create(array_merge([
                            'site_id'    => $kw['site_id'],
                            'keyword_id' => $kw['keyword_id'],
                            'date'       => $today,
                        ], $posData));
                    }

                    // ✅ Always keep krt_site_keywords updated with latest position
                    KrtSiteKeyword::where('id', $kw['keyword_id'])
                        ->update(['position' => $rankAbsolute]);


                    $intent = $this->fetchSearchIntent($kw['keyword']);
                    $volume = $this->fetchSearchVolume($kw['keyword'], $locationCode);
                    $serpData = $this->fetchSerpPosition($kw['keyword'], $kw['url'], $locationCode);
                    $extras = $this->fetchRankedKeywordInfo($kw['url'], $kw['location']);
                    $domain = parse_url($kw['url'], PHP_URL_HOST) ?: strtolower(trim($kw['url']));
                    $searchVisibility = $this->fetchSearchVisibility($kw['keyword'], $locationCode, 'en', $domain);

                    $ctr = $this->getCTRByRank($serpData['position']);
                    $estimatedTraffic = round($volume * $ctr);

                    // ✅ Save snapshot into keyword_tracking
                    KeywordTracking::create([
                        'site_id'           => $kw['site_id'],
                        'keyword_site_id'   => $kw['keyword_id'],
                        'url'               => $kw['url'],
                        'date'              => $today,
                        'search_intent'     => $intent['label'] ?? null,
                        'starting_position' => $rankAbsolute,
                        'current_position'  => $rank,
                        'historical'        => json_encode($extras['monthly_searches'] ?? []),
                        'serp_features'     => json_encode($extras['serp_item_types'] ?? []),
                        'search_volume'     => $volume,
                        'location'          => $kw['location'],
                        'estimated_traffic' => $estimatedTraffic, 
                    ]);
                }

                $lastTrafficRecord = HistoricalTraffic::where('site_id', $kw['site_id'])
                    ->orderBy('created_at', 'desc')
                    ->first();

                $now = now();
                $currentYear = (int)$now->format('Y');
                $currentMonth = (int)$now->format('n');

                $shouldCallTrafficApi = false;

                if ($lastTrafficRecord) {
                    $lastCreated = \Carbon\Carbon::parse($lastTrafficRecord->created_at);
                    $lastYear = (int)$lastCreated->format('Y');
                    $lastMonth = (int)$lastCreated->format('n');

                    // ✅ Only call API if we are in a new month
                    if ($lastYear < $currentYear || $lastMonth < $currentMonth) {
                        $shouldCallTrafficApi = true;
                        // clear old traffic for this site
                        HistoricalTraffic::where('site_id', $kw['site_id'])->delete();
                    }
                } else {
                    // No record exists yet → first time, call API
                    $shouldCallTrafficApi = true;
                }

                if ($shouldCallTrafficApi) {
                    $responseTraffic = Http::withBasicAuth(env('DATAFORSEO_LOGIN'), env('DATAFORSEO_PASSWORD'))
                        ->timeout(300)
                        ->post("https://api.dataforseo.com/v3/dataforseo_labs/google/keywords_for_site/live", [[
                            "target"             => $kw['url'],
                            "language_code"      => "en",
                            "location_code"      => 2840,
                            "include_serp_info"  => true,
                            "include_subdomains" => true,
                            "limit"              => 3
                        ]]);

                    if ($responseTraffic->successful()) {
                        $items = $responseTraffic->json('tasks.0.result.0.items') ?? [];

                        foreach ($items as $item) {
                            $keywordInfo = $item['keyword_info'] ?? null;
                            if ($keywordInfo && isset($keywordInfo['monthly_searches'])) {
                                foreach ($keywordInfo['monthly_searches'] as $ms) {
                                    HistoricalTraffic::updateOrCreate(
                                        [
                                            'site_id'    => $kw['site_id'],
                                            'keyword_id' => $kw['keyword_id'],
                                            'year'       => $ms['year'],
                                            'month'      => $ms['month'],
                                        ],
                                        [
                                            'search_volume'   => $ms['search_volume'] ?? 0,
                                            'estimated_daily' => ceil(($ms['search_volume'] ?? 0) / 30),
                                            'competition'     => $keywordInfo['competition'] ?? 0,
                                            'cpc'             => $keywordInfo['cpc'] ?? 0,
                                            'currency'        => 'USD',
                                        ]
                                    );
                                }
                            }
                        }
                    }
                }

                
                $results[] = [
                    'keyword' => $kw['keyword'],
                    'rank'    => $rank,
                ];
            }

            return response()->json([
                'status' => 'success',
                'data'   => $results
            ]);
        }

        
        private function fetchKeywordPosition($keyword, $locationCode, $device, $url)
        {
            $response = Http::withBasicAuth(env('DATAFORSEO_LOGIN'), env('DATAFORSEO_PASSWORD'))
                ->withHeaders(['Content-Type' => 'application/json'])
                ->post('https://api.dataforseo.com/v3/serp/google/organic/live/advanced', [[
                    'language_code' => 'en',
                    'location_code' => $locationCode,
                    'keyword' => $keyword,
                    'device' => $device,
                    'calculate_rectangles' => true
                ]]);

            $items = $response->json()['tasks'][0]['result'][0]['items'] ?? [];

            // Find this site’s URL in SERP results
            $targetDomain = strtolower(parse_url($url, PHP_URL_HOST));

            foreach ($items as $item) {
                $domain = strtolower(parse_url($item['url'] ?? '', PHP_URL_HOST));
                if ($domain === $targetDomain) {
                    return [
                        'position' => $item['rank_absolute'] ?? null,
                        'rank_group' => $item['rank_group'] ?? null,
                    ];
                }
            }

            return ['position' => null, 'rank_group' => null]; // not found
        }
        
        private function mapLocationToCode($location)
        {
            $map = [
                'United States' => 2840,
                'Canada' => 2124,
                'United Kingdom' => 2826,
                'Australia' => 2036,
                'Germany' => 2276,
            ];
            return $map[$location] ?? 2840; // fallback = US
        }
        public function fetchKeywords($id)
        {
            $keywords = SiteKeyword::where('site_id', $id)
                ->get(['keyword', 'url', 'position']); // only select required columns

            return response()->json([
                'message' => 'Keywords fetched successfully',
                'data' => $keywords
            ]);
        }

    public function updateKRTSitesKeywords(Request $request)
    {
        $validated = $request->validate([
            'keywords' => 'required|array',
            'keywords.*.id' => 'nullable|integer|exists:krt_site_keywords,id',
            'keywords.*.site_id' => 'required|integer|exists:krt_sites,id',
            'keywords.*.keyword' => 'required|string',
            'keywords.*.position' => 'nullable|integer',
            'keywords.*.url' => 'nullable|string',
            'keywords.*.device' => 'nullable|string|in:desktop,mobile',
            'keywords.*.location' => 'nullable|string',
            'keywords.*.country_code' => 'nullable|string|size:2',
            'keywords.*.tracked' => 'boolean',
        ]);

        try {
            $results = [];

            foreach ($validated['keywords'] as $kw) {
                if (!empty($kw['id'])) {
                    // 🔄 Update existing keyword
                    $krtKeyword = KrtSiteKeyword::find($kw['id']);
                    if ($krtKeyword) {
                        $krtKeyword->update([
                            'keyword'      => $kw['keyword'],
                            'position'     => $kw['position'] ?? null,
                            'url'          => $kw['url'] ?? null,
                            'device'       => $kw['device'] ?? 'desktop',
                            'location'     => $kw['location'] ?? 'United States',
                            'country_code' => $kw['country_code'] ?? 'US',
                            'tracked'      => $kw['tracked'] ?? false,
                        ]);
                        $results[] = ['action' => 'updated', 'data' => $krtKeyword];
                    }
                } else {
                    // ➕ Insert new keyword
                    $krtKeyword = KrtSiteKeyword::create([
                        'site_id'      => $kw['site_id'],
                        'keyword'      => $kw['keyword'],
                        'position'     => $kw['position'] ?? null,
                        'url'          => $kw['url'] ?? null,
                        'device'       => $kw['device'] ?? 'desktop',
                        'location'     => $kw['location'] ?? 'United States',
                        'country_code' => $kw['country_code'] ?? 'US',
                        'tracked'      => $kw['tracked'] ?? false,
                    ]);
                    $results[] = ['action' => 'created', 'data' => $krtKeyword];
                }
            }

            return response()->json([
                'message' => '✅ Keywords processed successfully',
                'results' => $results,
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'message' => '❌ Failed to process keywords',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }
}
