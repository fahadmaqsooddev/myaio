<?php

namespace App\Http\Controllers\Api\ContentGenius;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class TopRankingCompetitorController extends Controller
{
    public function serp(Request $request)
    {
        $request->validate([
            'keyword'  => 'required|string',
            'location' => 'required|string',
        ]);

        $keyword  = strtolower($request->input('keyword'));
        $location = $request->input('location');
        $niche    = strtolower($request->input('niche', ''));

        // Step 0: Check cache
        $cacheKey = 'serp_' . md5($keyword . '_' . $location . '_' . $niche);
        if (Cache::has($cacheKey)) {
            return response()->json(Cache::get($cacheKey));
        }

        $apiKey = env('SEO_REVIEW_TOOLS_API_KEY');

        $excludedDomains = [
            'youtube.com', 'facebook.com', 'instagram.com', 'yelp.com', 'tiktok.com',
            'angi.com', 'bbb.org', 'mapquest.com'
        ];

        $hl = 'English';
        $serpQuery = http_build_query([
            'keyword'  => $keyword,
            'hl'       => $hl,
            'location' => $location,
            'key'      => $apiKey,
        ]);

        $serpUrl = "https://api.seoreviewtools.com/serp/?{$serpQuery}";

        // Step 1: Fetch SERP results
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL            => $serpUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 200,
            CURLOPT_HTTPHEADER     => ['Accept: application/json']
        ]);
        $response = curl_exec($curl);

        if (curl_errno($curl)) {
            Log::error('SEO Review Tools SERP cURL Error', [
                'endpoint' => $serpUrl,
                'error'    => curl_error($curl)
            ]);
            curl_close($curl);
            return response()->json(['status' => 'error', 'message' => 'Request Error'], 500);
        }

        curl_close($curl);

        $serp = json_decode($response, true);
        if (!$serp || !isset($serp['data']['data'])) {
            Log::error('SEO Review Tools SERP API Error', [
                'endpoint' => $serpUrl,
                'response' => $serp
            ]);
            return response()->json(['status' => 'error', 'message' => 'SERP API Error'], 500);
        }

        $competitorItems = $serp['data']['data'];
        $multiHandle = curl_multi_init();
        $curlHandles = [];
        $urlMap      = [];

        foreach ($competitorItems as $item) {
            if (count($curlHandles) >= 6) break;

            $competitorUrl = $item['url'] ?? null;
            if (!$competitorUrl) continue;

            foreach ($excludedDomains as $excludedDomain) {
                if (str_contains($competitorUrl, $excludedDomain)) {
                    continue 2;
                }
            }

            $contentApiUrl = "https://api.seoreviewtools.com/seo-content-analysis-4-1/?" . http_build_query([
                'keyword' => $keyword,
                'key'     => $apiKey,
                'url'     => $competitorUrl
            ]);

            $ch = curl_init($contentApiUrl);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT        => 20,
                CURLOPT_HTTPHEADER     => ['Accept: application/json']
            ]);

            curl_multi_add_handle($multiHandle, $ch);
            $curlHandles[] = $ch;
            $urlMap[spl_object_id($ch)] = $competitorUrl;
        }

        // Step 2: Run content analysis in parallel
        $running = null;
        do {
            curl_multi_exec($multiHandle, $running);
            curl_multi_select($multiHandle);
        } while ($running > 0);

        $rawResults = [];

        foreach ($curlHandles as $ch) {
            $response = curl_multi_getcontent($ch);
            $competitorUrl = $urlMap[spl_object_id($ch)];

            curl_multi_remove_handle($multiHandle, $ch);
            curl_close($ch);

            $content = json_decode($response, true);
            if (!$content || (isset($content['status']) && $content['status'] === 'error')) {
                continue;
            }

            $overview   = $content['data']['Overview'] ?? [];
            $wordCount  = $content['data']['Word count']['Word count total'] ?? null;
            $titleTag   = $content['data']['Title tag']['Title tag'] ?? null;
            $seoScore   = $overview['Overall SEO score'] ?? null;

            if (!empty($niche)) {
                $combinedText = strtolower(($titleTag ?? '') . ' ' . json_encode($overview));
                if (!str_contains($combinedText, $niche)) {
                    continue;
                }
            }

            $rawResults[] = [
                'url'        => $competitorUrl,
                'seo_score'  => $seoScore,
                'word_count' => $wordCount,
                'title_tag'  => $titleTag,
            ];
        }

        curl_multi_close($multiHandle);

        // Step 3: Final filtering & deduplication
        $finalResults = [];
        $seenHosts = [];

        foreach ($rawResults as $item) {
            $host = parse_url($item['url'], PHP_URL_HOST);
            $host = str_replace('www.', '', $host);

            if (str_contains($host, $keyword)) {
                continue;
            }

            foreach ($excludedDomains as $excludedDomain) {
                if (str_contains($host, $excludedDomain)) {
                    continue 2;
                }
            }

            if (in_array($host, $seenHosts)) {
                continue;
            }

            $finalResults[] = $item;
            $seenHosts[] = $host;

            if (count($finalResults) >= 3) break;
        }

        $responseData = [
            'status' => 'ok',
            'competitors' => $finalResults
        ];

        // Step 4: Save to cache
        Cache::put($cacheKey, $responseData, now()->addMinutes(60)); // ⏱ Adjust TTL here

        return response()->json($responseData);
    }
}
