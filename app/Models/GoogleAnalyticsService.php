<?php
// app/Services/GoogleAnalyticsService.php

namespace App\Services;

use Google\Analytics\Data\V1\AnalyticsDataClient;
use Google\Analytics\Data\V1\DateRange;
use Google\Analytics\Data\V1\Dimension;
use Google\Analytics\Data\V1\Metric;

class GoogleAnalyticsService
{
    protected AnalyticsDataClient $client;

    public function __construct()
    {
        // Use a Service Account key stored securely
        // e.g., storage/app/ga4-key.json (never commit to git)
        $this->client = new AnalyticsDataClient([
            'credentials' => storage_path('app/ga4-key.json'),
        ]);
    }

    /**
     * Fetch simple metrics for a given property + URL (pagePath)
     */
    public function getMetricsForUrl(string $propertyId, string $url, string $start = '30daysAgo', string $end = 'today')
    {
        $path = parse_url($url, PHP_URL_PATH) ?: '/';

        $response = $this->client->runReport([
            'property' => 'properties/' . $propertyId,
            'dateRanges' => [new DateRange(['start_date' => $start, 'end_date' => $end])],
            'dimensions' => [
                new Dimension(['name' => 'pagePath']),
            ],
            'metrics' => [
                new Metric(['name' => 'screenPageViews']),
                new Metric(['name' => 'sessions']),
                new Metric(['name' => 'totalUsers']),
            ],
            // Exact match on the page path
            'dimensionFilter' => [
                'filter' => [
                    'field_name' => 'pagePath',
                    'string_filter' => [
                        'match_type' => 'EXACT',
                        'value' => $path,
                    ],
                ],
            ],
            'limit' => 1,
        ]);

        // Normalize the response
        if (count($response->getRows()) === 0) {
            return [
                'path' => $path,
                'screenPageViews' => 0,
                'sessions' => 0,
                'totalUsers' => 0,
            ];
        }

        $row = $response->getRows()[0];
        $metrics = $row->getMetricValues();

        return [
            'path' => $path,
            'screenPageViews' => (int)($metrics[0]->getValue() ?? 0),
            'sessions' => (int)($metrics[1]->getValue() ?? 0),
            'totalUsers' => (int)($metrics[2]->getValue() ?? 0),
        ];
    }
}

