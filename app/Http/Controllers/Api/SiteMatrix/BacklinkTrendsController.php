<?php

namespace App\Http\Controllers\Api\SiteMatrix;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use App\Models\SiteMetric;

class BacklinkTrendsController extends Controller
{
    public function trends(Request $request)
    {
        $validated = $request->validate([
            'domain' => ['required', 'string'],
        ]);

        $domain = $this->normalizeDomain($validated['domain']);

        // Fetch or create metrics row for domain
        $metric = SiteMetric::firstOrNew(['domain' => $domain]);

        // Check if data is stale (older than 7 days)
        $isStale = !$metric->backlinks_trend || !$metric->backlinks_trend_fetched_at || Carbon::parse($metric->backlinks_trend_fetched_at)->lt(now()->subDays(7));

        if (!$isStale) {
            return response()->json([
                'ok' => true,
                'cached' => true,
                'data' => json_decode($metric->backlinks_trend, true),
            ]);
        }

        // ⏰ Re-fetch from API if missing or stale
        [$fromUtc, $toUtc, $intervals] = $this->lastSixMonthsHalfIntervalsUtc();

        $liveItems = $this->fetchBacklinks($domain, 'live', $fromUtc, $toUtc);
        $lostItems = $this->fetchBacklinks($domain, 'lost', $fromUtc, $toUtc);
        $newRefDomains = $this->fetchRefDomains($domain, 'live', $fromUtc, $toUtc, 'first_seen');
        $lostRefDomains = $this->fetchRefDomains($domain, 'lost', $fromUtc, $toUtc, 'lost_date');

        $periods = $this->groupByHalfMonth($liveItems, $lostItems, $intervals, $newRefDomains, $lostRefDomains);

        $result = [
            'range' => [
                'from_utc_inclusive' => $fromUtc,
                'to_utc_exclusive'   => $toUtc,
            ],
            'periods' => $periods,
        ];

        // Save to database
        $metric->backlinks_trend = json_encode($result);
        $metric->backlinks_trend_fetched_at = now();
        $metric->save();

        return response()->json([
            'ok' => true,
            'cached' => false,
            'data' => $result,
        ]);
    }

    private function fetchBacklinks(string $domain, string $status, string $fromUtc, string $toUtc): array
    {
        $endpoint = 'https://api.dataforseo.com/v3/backlinks/backlinks/live';

        $task = [
            "target"                     => $domain,
            "mode"                       => "as_is",
            "backlinks_status_type"      => $status,
            "include_subdomains"         => true,
            "exclude_internal_backlinks" => true,
            "include_indirect_links"     => true,
            "rank_scale"                 => "one_hundred",
            "order_by"                   => ["last_seen,desc"],
            "limit"                      => 100,
            "filters" => [
                ["last_seen", ">=", $fromUtc],
                "and",
                ["last_seen", "<",  $toUtc],
            ],
        ];

        $response = Http::withHeaders([
            'Authorization' => 'Basic ' . base64_encode(env('DATAFORSEO_LOGIN') . ':' . env('DATAFORSEO_PASSWORD')),
            'Content-Type'  => 'application/json',
        ])->post($endpoint, [$task]);

        if ($response->failed()) {
            return [];
        }

        $json   = $response->json();
        $result = $json['tasks'][0]['result'][0] ?? null;

        return $result['items'] ?? [];
    }

    /**
     * NEW: Fetch referring domains using:
     * POST https://api.dataforseo.com/v3/backlinks/referring_domains/live
     * - For "new" pass $status = 'live' and $dateField = 'first_seen'
     * - For "lost" pass $status = 'lost' and $dateField = 'lost_date'
     */
    private function fetchRefDomains(string $domain, string $status, string $fromUtc, string $toUtc, string $dateField): array
    {
        $endpoint = 'https://api.dataforseo.com/v3/backlinks/referring_domains/live';

        // Choose sorting to match the date field we’re filtering by
        $orderField = $dateField === 'lost_date' ? 'lost_date' : 'first_seen';

        $task = [
            "target"                     => $domain,
            "backlinks_status_type"      => $status, // 'live' or 'lost'
            "include_subdomains"         => true,
            "exclude_internal_backlinks" => true,
            "include_indirect_links"     => true,
            "rank_scale"                 => "one_hundred",
            "order_by"                   => ["{$orderField},desc"],
            "limit"                      => 1000,
            // Filter by date field as requested
            "filters" => [
                [$dateField, ">=", $fromUtc],
                "and",
                [$dateField, "<",  $toUtc],
            ],
        ];

        $response = Http::withHeaders([
            'Authorization' => 'Basic ' . base64_encode(env('DATAFORSEO_LOGIN') . ':' . env('DATAFORSEO_PASSWORD')),
            'Content-Type'  => 'application/json',
        ])->post($endpoint, [$task]);

        if ($response->failed()) {
            return [];
        }

        $json   = $response->json();
        $result = $json['tasks'][0]['result'][0] ?? null;

        return $result['items'] ?? [];
    }

    private function groupByHalfMonth(array $liveItems, array $lostItems, array $intervals, array $newRefDomains = [], array $lostRefDomains = []): array
    {
        // Seed the 15-day intervals (keeps your original fields and adds two more)
        $buckets = [];
        foreach ($intervals as $interval) {
            $buckets[$interval['label']] = [
                'period'            => $interval['label'],
                'start'             => $interval['start']->format('Y-m-d'),
                'end'               => $interval['end']->format('Y-m-d'),
                'new_links'         => 0,
                'lost_links'        => 0,
                'new_ref_domains'   => 0,  // added
                'lost_ref_domains'  => 0,  // added
            ];
        }

        // Helper to place a date into the right bucket
        $placeByDate = function (?string $dateStr, string $bucketKey) use (&$buckets) {
            if (empty($dateStr)) {
                return;
            }
            $dt = Carbon::parse($dateStr)->setTimezone('UTC');
            foreach ($buckets as &$bucket) {
                // inclusive start, inclusive end (your original logic used end+1 day, equivalent)
                if ($dt->gte(Carbon::parse($bucket['start'])) && $dt->lte(Carbon::parse($bucket['end']))) {
                    $bucket[$bucketKey]++;
                    break;
                }
            }
        };

        // Count backlinks (existing logic preserved)
        foreach ($liveItems as $it) {
            $placeByDate($it['last_seen'] ?? null, 'new_links');
        }
        foreach ($lostItems as $it) {
            $placeByDate($it['last_seen'] ?? null, 'lost_links');
        }

        // Count referring domains (new)
        foreach ($newRefDomains as $rd) {
            $placeByDate($rd['first_seen'] ?? null, 'new_ref_domains');
        }
        foreach ($lostRefDomains as $rd) {
            $placeByDate($rd['lost_date'] ?? null, 'lost_ref_domains');
        }

        return array_values($buckets); // keep list format
    }

    /**
     * Create 15-day intervals over last 6 months.
     */
    private function lastSixMonthsHalfIntervalsUtc(): array
    {
        $startOfCurrentMonth = Carbon::now('UTC')->startOfMonth();
        $from = $startOfCurrentMonth->copy()->subMonths(5);
        $to   = $startOfCurrentMonth->copy()->addMonth();

        $intervals = [];

        for ($date = $from->copy(); $date < $to; $date->addMonth()) {
            $first = $date->copy()->startOfMonth();
            $mid   = $date->copy()->startOfMonth()->addDays(14);
            $end   = $date->copy()->endOfMonth();

            $intervals[] = [
                'label' => $first->format('Y-m') . '-01_to_15',
                'start' => $first->copy(),
                'end'   => $mid->copy(),
            ];
            $intervals[] = [
                'label' => $first->format('Y-m') . '-16_to_' . $end->format('d'),
                'start' => $mid->copy()->addDay(),
                'end'   => $end->copy(),
            ];
        }

        return [
            $from->format('Y-m-d H:i:s \+00:00'),
            $to->format('Y-m-d H:i:s \+00:00'),
            $intervals,
        ];
    }

    private function normalizeDomain(string $value): string
    {
        $value = trim($value);
        $value = preg_replace('#^https?://#i', '', $value);
        $value = preg_replace('#^www\.#i', '', $value);
        return explode('/', $value)[0];
    }
}
