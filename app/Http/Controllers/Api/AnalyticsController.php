<?php
// app/Http/Controllers/AnalyticsController.php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\GoogleAnalyticsService;

class AnalyticsController extends Controller
{
    public function fetch(Request $request, GoogleAnalyticsService $ga)
    {
        $data = $request->validate([
            'property_id' => 'required|string',   // GA4 property IDs are numeric strings, but keep string
            'url'         => 'required|url',
            'start_date'  => 'sometimes|string',  // e.g., '7daysAgo' or '2025-07-01'
            'end_date'    => 'sometimes|string',  // e.g., 'today' or '2025-08-12'
        ]);

        try {
            $result = $ga->getMetricsForUrl(
                $data['property_id'],
                $data['url'],
                $data['start_date'] ?? '30daysAgo',
                $data['end_date'] ?? 'today'
            );

            return response()->json([
                'property_id' => $data['property_id'],
                'url' => $data['url'],
                'dateRange' => [
                    'start' => $data['start_date'] ?? '30daysAgo',
                    'end'   => $data['end_date'] ?? 'today',
                ],
                'metrics' => $result,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'error' => 'Unable to fetch GA4 data',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}

