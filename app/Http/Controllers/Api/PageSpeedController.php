<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;
use Exception;

class PageSpeedController extends Controller
{
    public function analyze(Request $request)
    {
        try {
            // Validate JSON request
            $data = $request->validate([
                'url' => 'required|url',
                'key' => 'required|string',
                'strategy' => 'in:desktop,mobile', // optional
            ]);

            // Build request to Google PSI API
            $apiUrl = 'https://www.googleapis.com/pagespeedonline/v5/runPagespeed';

            // Prepare query parameters
            $params = [
                'url' => $data['url'],
                'key' => $data['key'],
            ];

            if (!empty($data['strategy'])) {
                $params['strategy'] = $data['strategy']; // mobile or desktop
            }

            // Call Google API
            $response = Http::get($apiUrl, $params);

            // Check if the response is successful
            if ($response->successful()) {
                return response()->json($response->json());
            }

            // Return error response if not successful
            return response()->json([
                'error' => 'Failed to fetch PageSpeed data',
                'details' => $response->json(),
            ], $response->status());

        } catch (ValidationException $e) {
            // Handle validation exceptions
            return response()->json([
                'error' => 'Validation failed',
                'message' => $e->getMessage(),
                'errors' => $e->errors(),
            ], 422);

        } catch (Exception $e) {
            // Handle any general exceptions
            return response()->json([
                'error' => 'An error occurred',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
