<?php

namespace App\Http\Controllers\Api\issue_fixes;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use App\Models\SerpstatCompetitorsCache;
use Illuminate\Support\Carbon;


class sitemapIssueFixController extends Controller
{

    public function fixSitemapIssues(Request $request)
    {
        $data = $request->validate([
            'domain'  => 'required|string',
            
        ]);

        $domain = strtolower(trim(preg_replace('~^https?://~', '', $data['domain'])));
        $apiKey = config('services.myaio.crawler_key', 'your_secret_api_key');

        // $endpoint = $domain.'/wp-json/myaio/v1/generate-sitemap?key=' . $apiKey;
        $endpoint = "https://{$domain}/wp-json/myaio/v1/generate-sitemap?key={$apiKey}";
        // /wp-json/myaio/v1/generate-sitemap?key=your_secret_api_key
        // dd($endpoint);
        $result = Http::post($endpoint);

        if ($result->successful()) {
            return $result->json();
        }
        
        return response()->json([
            'error' => 'Failed to fetch sitemap',
            'status' => $result->status(),
        ], $result->status());
    }


}