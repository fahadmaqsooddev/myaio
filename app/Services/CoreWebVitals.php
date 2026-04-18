<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class CoreWebVitals
{
    protected string $apiKey;

    public function __construct(?string $apiKey = null)
    {
        $this->apiKey = $apiKey ?: env('PAGESPEED_API_KEY', '');
    }

    /**
     * Convert PSI display strings like "2.4 s", "850 ms", or "0.06" (CLS)
     * into a float. Time metrics are returned in **milliseconds**.
     */
    protected function cleanVitalValue(?string $display): ?float
    {
        if (!$display) return null;

        // Normalize narrow no-break spaces
        $display = str_replace("\u{202F}", ' ', trim($display));

        if (!preg_match('/([0-9]*\.?[0-9]+)\s*(ms|s)?/i', $display, $m)) {
            return null;
        }

        $value = (float) $m[1];
        $unit  = isset($m[2]) ? strtolower($m[2]) : null;

        // seconds → milliseconds
        if ($unit && str_starts_with($unit, 's')) {
            $value *= 1000;
        }

        return round($value, 2);
    }

    /**
     * Return a status string (Good / Average / Weak) based on thresholds.
     */
    protected function vitalStatus(string $metric, ?float $value): string
    {
        if ($value === null) return 'Unknown';

        $thresholds = [
            'LCP'  => [2500, 4000],
            'INP'  => [200, 500],
            'FCP'  => [1800, 3000],
            'TTFB' => [800, 1800],
            'CLS'  => [0.10, 0.25],
        ];

        [$good, $meh] = $thresholds[$metric] ?? [null, null];
        if ($good === null) return 'Unknown';

        if ($metric === 'CLS') {
            return $value <= $good ? 'Good' : ($value <= $meh ? 'Average' : 'Weak');
        }
        // time-based metrics: lower is better
        return $value <= $good ? 'Good' : ($value <= $meh ? 'Average' : 'Weak');
    }

    /**
     * Fetch Core Web Vitals from the PageSpeed API for a given strategy.
     */
    protected function runPagespeed(string $url, string $strategy): array
    {
        // Encode the site URL exactly once (trailing slash encoded as %2F)
        $encodedUrl = rawurlencode(rtrim($url, '/')) . '%2F';

        // Clean API key (remove quotes/whitespace)
        $apiKey = trim(trim($this->apiKey ?: env('PAGESPEED_API_KEY', ''), "\"'"));

        // Build final API URL exactly like Postman
        $apiUrl = 'https://www.googleapis.com/pagespeedonline/v5/runPagespeed'
                . '?url=' . $encodedUrl
                . '&key=' . $apiKey;

        try {
            $response = Http::timeout(60)->get($apiUrl);

            if (!$response->successful()) {
                return $this->errorVitals($response->json('error.message') ?? 'API request failed');
            }

            $audits = data_get($response->json(), 'lighthouseResult.audits', []);
        } catch (\Throwable $e) {
            return $this->errorVitals($e->getMessage());
        }

        $map = [
            'largest-contentful-paint' => 'LCP',
            'interactive'              => 'INP',
            'cumulative-layout-shift'  => 'CLS',
            'first-contentful-paint'   => 'FCP',
            'server-response-time'     => 'TTFB',
        ];

        $results = [];
        foreach ($map as $psiKey => $metric) {
            $display = data_get($audits, "$psiKey.displayValue");
            $value   = $this->cleanVitalValue($display);
            $results[$metric] = [
                'value'  => $value,
                'status' => $this->vitalStatus($metric, $value),
            ];
        }

        return $results;
    }

    /**
     * Standard error shape for failed API calls.
     */
    protected function errorVitals(string $message): array
    {
        return collect(['LCP','INP','CLS','FCP','TTFB'])->mapWithKeys(fn($m) => [
            $m => ['value' => null, 'status' => "Error: $message"],
        ])->toArray();
    }

    /**
     * Calculate Mobile, Desktop, and Weighted Overall UX scores.
     */
    protected function calculateScore(array $cwv): array
    {
        // thresholds (ms for time metrics)
        $rules = [
            'LCP' => [2500, 4000],
            'INP' => [200,  500],
            'CLS' => [0.10, 0.25],
            'FCP' => [1800, 3000],
            'TTFB'=> [800,  1800],
        ];

        $scoreFn = function (array $metrics) use ($rules): int {
            $score = 0;
            foreach ($rules as $metric => [$good, $meh]) {
                $v = $metrics[$metric]['value'] ?? null;
                if ($v === null) continue;
                if ($metric === 'CLS') {
                    $score += $v <= $good ? 2 : ($v <= $meh ? 1 : 0);
                } else {
                    // if value looks like seconds (e.g. 4.6) convert to ms
                    $valMs = $v <= 10 ? $v * 1000 : $v;
                    $score += $valMs <= $good ? 2 : ($valMs <= $meh ? 1 : 0);
                }
            }
            return $score;
        };

        $mobileScore  = $scoreFn($cwv['mobile']  ?? []);
        $desktopScore = $scoreFn($cwv['desktop'] ?? []);
        $overall      = round(($mobileScore * 0.7) + ($desktopScore * 0.3), 1);

        return [
            'mobile'  => $mobileScore,   // out of 10
            'desktop' => $desktopScore,  // out of 10
            'overall' => $overall * 10,       // weighted score
        ];
    }

    /**
     * Public method to get both mobile and desktop metrics
     * AND the calculated UX Signals score.
     */
    public function get(string $url): array
    {
        $mobile  = $this->runPagespeed($url, 'mobile');
        $desktop = $this->runPagespeed($url, 'desktop');

        $metrics = [
            'mobile'  => $mobile,
            'desktop' => $desktop,
        ];

        $score = $this->calculateScore($metrics);

        return [
            'metrics' => $metrics,
            'score'   => $score,
        ];
    }
}
