<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SeoAuditAdditionalData;
use App\Models\SeoPageElementIssue;
use Illuminate\Support\Facades\Http;
use App\Models\SeoPageScore;
use App\Models\SeoScore;
use Illuminate\Http\Request;

class SeoPageExplorer extends Controller
{
    public function page_overview(Request $request)
    {
        $project_id = $request->project_id;
        $page_url = $request->page_url;
        $project_url = $request->project_url;


        $seo_score = SeoScore::where('project_id', $project_id)->where('status_for_job', true)->latest()->first();
        if (!$seo_score) {
            return response()->json([
                "success" => false,
                "message" => "No results found in DB.",
            ], 404);
        }

        $audit_data = SeoPageElementIssue::where('project_id', $project_id)->where('seo_score_id', $seo_score->id)->where('page_url', $page_url)->get();
        $social = SeoAuditAdditionalData::where('project_id', $project_id)
            ->where('seo_score_id', $seo_score->id)
            ->where('url', $page_url)
            ->get([
                'type',
                'og_title',
                'og_description',
                'og_url',
                'twitter_card',
                'twitter_title',
                'twitter_description',
                'twitter_image',
                'twitter_site',
                'canonical_link',
            ]);

        if ($audit_data->isEmpty()) {
            return response()->json([
                "success" => false,
                "message" => "No results found in DB.",
            ], 404);
        }

        // Group by element_type
        $grouped = $audit_data->groupBy('element_type');
        $socialByType = $social->keyBy('type');
        $Indexability = [
            "Meta Robots" => 'ndex, follow, max-snippet:-1, max-video-preview:-1, max-image-preview:large',
            "Meta Googlebot" => 'index, follow, max-snippet:-1, max-video-preview:-1, max-image-preview:large',
            "Robots.txt" => $page_url.'/robots.txt',
            "XML Sitemap" => '',
        ];

        $titleTag       = optional($grouped->get('titleTags'))->first();
        $metaKeywords   = optional($grouped->get('metaKeywords'))->first();
        $metaDesc       = optional($grouped->get('metaDescription'))->first();

        $content = [
            "titleTags" => $titleTag ? [
                "text" => $titleTag->deployed_text ?? $titleTag->text,
            ] : null,

            "metaKeywords" => $metaKeywords ? [
                "text" => $metaKeywords->deployed_text ?? $metaKeywords->text,
            ] : null,

            "metaDescription" => $metaDesc ? [
                "text" => $metaDesc->deployed_text ?? $metaDesc->text,
            ] : null,

            "missingImageAltText" => $grouped->get('missingImageAltText', collect())
                ->map(fn ($row) => [
                    "imageUrl" => $row->img_url,
                    "text"     => $row->deployed_text ?? $row->text,
                ])->values(),

            "missingHeadings" => $grouped->get('missingHeadings', collect())
                ->map(fn ($row) => [
                    "type" => $row->subtype,
                    "text" => $row->deployed_text ?? $row->text,
                ])->values(),

            "social" => [
                "openGraph" => isset($socialByType['open_graph']) ? [
                    "title"       => $socialByType['open_graph']->og_title,
                    "description" => $socialByType['open_graph']->og_description,
                    "url"         => $socialByType['open_graph']->og_url,
                ] : null,

                "twitter" => isset($socialByType['twitter_card']) ? [
                    "card"        => $socialByType['twitter_card']->twitter_card,
                    "title"       => $socialByType['twitter_card']->twitter_title,
                    "description" => $socialByType['twitter_card']->twitter_description,
                    "image"       => $socialByType['twitter_card']->twitter_image,
                    "site"        => $socialByType['twitter_card']->twitter_site,
                ] : null,

                "canonical" => $socialByType['canonical']->canonical_link ?? null,
            ],
        ];

        // seo markup 
        $crawlerKey = config('services.myaio.crawler_key', 'your_secret_api_key');
            $endpoint   = rtrim($project_url, '/') . '/wp-json/myaio/v1/generate-schema';
            $schema = Http::timeout(30)->post($endpoint, [
                'api_key' => $crawlerKey
            ]);

            if (!$schema->successful()) {
                return response()->json([
                    "success" => false,
                    "message" => "Failed to fetch schema from site.",
                    "status"  => $schema->status(),
                ], 500);
            }

            $schema = $schema->json();

        // Web Vitals
        $apiKey = env('GOOGLE_PAGESPEEDONLINE_KEY');

        $endpoint = 'https://www.googleapis.com/pagespeedonline/v5/runPagespeed';

        $response = Http::timeout(360)->get($endpoint, [
            'url'      => $page_url,
            'strategy' => 'desktop',          // 🔴 MUST (mobile / desktop)
            'category' => 'performance',      // 🔴 match PSI UI
            'locale'   => 'en',               // 🔴 consistent output
            'key'      => $apiKey,
        ]);

        if (!$response->successful()) {
            return response()->json([
                'status'  => false,
                'message' => 'API request failed',
                'error'   => $response->body(),
            ], 400);
        }

        $data = $response->json();

        $lighthouse = $data['lighthouseResult'] ?? null;

        if (!$lighthouse) {
            return response()->json([
                'status'  => false,
                'message' => 'Invalid response from Google API',
            ], 400);
        }

        $audits = $lighthouse['audits'] ?? [];

        $performanceScore = ($lighthouse['categories']['performance']['score'] ?? 0) * 100;

        $web_vitals = collect([
            'cumulative-layout-shift',
            'first-contentful-paint',
            'largest-contentful-paint',
            'speed-index',
            'interactive',
            'total-blocking-time',
        ])->mapWithKeys(fn ($key) => [
            str_replace('-', '_', $key) => $audits[$key]['displayValue'] ?? null
        ])->merge([
            'performance_score' => round($performanceScore),
        ])->toArray();

        $data = ['Indexability' => $Indexability, 'content' => $content, 'schema markup' => $schema['schemas'] ?? [], 'web vitals' => $web_vitals];
        return response()->json([
            "success" => true,
            "data"    => $data,
        ]);
    }

}
