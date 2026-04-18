<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Models\RecommendedInlink;
use App\Models\RecommendedOutlink;
use Carbon\Carbon;

class LinkAnalysisService
{
    protected $apiKey;
    protected $intExtApiUrl;

    public function __construct()
    {
        $this->apiKey = env('SEOREVIEWTOOL_API_KEY');
        $this->intExtApiUrl = env('INT_EXT_API_URL');
    }

    public function getInternalExternalLinks(string $url, int $pageAuditId): array
    {
        if (empty($this->apiKey) || empty($this->intExtApiUrl)) {
            throw new \Exception("API configuration missing.");
        }

        // ✅ Step 1: Check if fresh inlinks exist in DB (≤ 7 days)
        $existing = RecommendedInlink::where('page_audit_id', $pageAuditId)->get();

        if ($existing->isNotEmpty()) {
            $latestRecord = $existing->max('created_at');
            $isFresh = Carbon::parse($latestRecord)->greaterThanOrEqualTo(now()->subDays(7));

            if ($isFresh) {
                $external = RecommendedOutlink::where('page_audit_id', $pageAuditId)->get();

                return [
                    'total_internal' => $existing->count(),
                    'total_external' => $external->count(),
                    'internal_links' => $existing->map(function ($row) {
                        return [
                            'id'        => $row->id, // ✅ real DB id
                            'url'       => $row->inlinking_page,
                            'isLinking' => (bool) $row->is_linking,
                        ];
                    }),
                    'external_links' => $external->map(function ($row) {
                        return [
                            'id'        => $row->id, // ✅ real DB id
                            'url'       => $row->outlinking_page,
                            'isLinking' => (bool) $row->is_linking,
                            'topic'     => $row->topic,
                        ];
                    }),
                    'source' => 'db'
                ];
            } else {
                // ❌ Stale → delete old records
                RecommendedInlink::where('page_audit_id', $pageAuditId)->delete();
                RecommendedOutlink::where('page_audit_id', $pageAuditId)->delete();
            }
        }

        // ✅ Step 2: Fetch fresh data from API
        $response = Http::get($this->intExtApiUrl, [
            'url' => $url,
            'key' => $this->apiKey
        ]);

        if (!$response->successful()) {
            throw new \Exception("Failed to fetch internal/external links: " . $response->body());
        }

        $data = $response->json();
        $allLinks = $data['data']['data'][1] ?? [];
        $internalLinks = [];
        $externalLinks = [];

        foreach ($allLinks as $link) {
            if (!empty($link['Link type']) && strtolower($link['Link type']) === 'internal') {
                $internalLinks[] = $link['URL'];
            } elseif (!empty($link['Link type']) && strtolower($link['Link type']) === 'external') {
                $externalLinks[] = $link['URL'];
            }
        }

        // Limit results
        $internalLinks = array_slice($internalLinks, 0, 15);
        $externalLinks = array_slice($externalLinks, 0, 15);

        // ✅ Insert fresh internal links and capture real IDs
        $insertedInlinks = collect();
        foreach ($internalLinks as $linkUrl) {
            $record = RecommendedInlink::create([
                'page_audit_id'  => $pageAuditId,
                'inlinking_page' => $linkUrl,
                'is_linking'     => 1,
            ]);
            $insertedInlinks->push($record);
        }

        // ✅ Insert fresh external links into recommended_outlinks and capture IDs
        $insertedOutlinks = collect();
        foreach ($externalLinks as $linkUrl) {
            $record = RecommendedOutlink::create([
                'page_audit_id'   => $pageAuditId,
                'topic'           => 'test', // replace with real keyword later
                'outlinking_page' => $linkUrl,
                'is_linking'      => 1,
            ]);
            $insertedOutlinks->push($record);
        }

        // ✅ Format response with real database IDs
        return [
            'total_internal' => $insertedInlinks->count(),
            'total_external' => $insertedOutlinks->count(),
            'internal_links' => $insertedInlinks->map(function ($link) {
                return [
                    'id'        => $link->id,
                    'url'       => $link->inlinking_page,
                    'isLinking' => (bool) $link->is_linking
                ];
            }),
            'external_links' => $insertedOutlinks->map(function ($link) {
                return [
                    'id'        => $link->id,
                    'url'       => $link->outlinking_page,
                    'isLinking' => (bool) $link->is_linking,
                    'topic'     => $link->topic
                ];
            }),
            'source' => 'api'
        ];
    }
}
