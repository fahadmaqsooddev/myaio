<?php

namespace App\Http\Controllers\Api\ContentGenius;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class SeoReviewToolsController extends Controller
{
    /**
     * Get related and suggested keywords for one or more input keywords.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function relatedKeywords(Request $request)
    {
        
        $validator = Validator::make($request->all(), [
            'keywords' => 'required|array|min:1',
            'keywords.*' => 'string',
            'hl' => 'required|string',
            'location' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'result' => 0,
                'errors' => $validator->errors()
            ], 422);
        }

        $hl = $request->input('hl');
        $location = $request->input('location');
        $apiKey = env('SEO_REVIEW_TOOLS_API_KEY');

        $keywords = $request->input('keywords');
       
        $results = [];

        foreach ($keywords as $keyword) {
            $relatedKeywords = $this->fetchSeoReviewToolsApi(
                "https://api.seoreviewtools.com/v2/related-keywords/",
                $keyword, $hl, $location, $apiKey
            );
           

            $suggestedKeywords = $this->fetchSeoReviewToolsApi(
                "https://api.seoreviewtools.com/v2/keyword-suggestions/",
                $keyword, $hl, $location, $apiKey
            );

            $results[] = [
                'keyword' => $keyword,
                'related_keywords' => $relatedKeywords['data'] ?? [],
                'suggested_keywords' => $suggestedKeywords['data'] ?? []
            ];
        }

        return response()->json([
            'status' => 'ok',
            'result' => 1,
            'data' => $results,
        ], 200);
    }

    /**
     * Fetch data from a SEO Review Tools API endpoint.
     */
    private function fetchSeoReviewToolsApi($baseUrl, $keyword, $hl, $location, $apiKey)
    {
        $query = http_build_query([
            'keyword' => $keyword,
            'hl' => $hl,
            'location' => $location,
            'key' => $apiKey,
        ]);
        $url = "{$baseUrl}?{$query}";

        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTPHEADER => [
                'Accept: application/json'
            ]
        ]);

        $response = curl_exec($curl);

        if (curl_errno($curl)) {
            Log::error('SEO Review Tools cURL Error', [
                'endpoint' => $baseUrl,
                'error' => curl_error($curl)
            ]);
            curl_close($curl);
            return [];
        }

        curl_close($curl);

        $json = json_decode($response, true);

        if (!$json || (isset($json['status']) && $json['status'] !== 'ok')) {
            Log::error('SEO Review Tools API Error', [
                'endpoint' => $baseUrl,
                'response' => $json
            ]);
            return [];
        }

        return $json;
    }
}
