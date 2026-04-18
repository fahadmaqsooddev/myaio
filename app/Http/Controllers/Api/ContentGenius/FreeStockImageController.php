<?php

namespace App\Http\Controllers\Api\ContentGenius;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\Controller;
use Exception;

class FreeStockImageController extends Controller
{
    public function index(Request $request)
    {
        try {
            $page = $request->input('page', 1);
            $perPage = $request->input('per_page', 20);
            $term = $request->input('term', null);

            $freepikApiKey = env('FREEPIK_API_KEY', 'FPSXbac16593c35eb99db04ea022a8100aea');
            $baseUrl = 'https://api.freepik.com/v1/resources';

            $query = [
                'page' => $page,
                'per_page' => $perPage,
            ];
            if ($term) {
                $query['keywords'] = $term;
            }

            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'x-freepik-api-key' => $freepikApiKey,
            ])->get($baseUrl, $query);

            $statusCode = $response->status();

            if (!$response->successful()) {
                return response()->json([
                    'code'    => $statusCode,
                    'success' => false,
                    'message' => 'Failed to fetch images from Freepik API.',
                    'data'    => null,
                ], $statusCode);
            }

            return response()->json([
                'code'    => 200,
                'success' => true,
                'message' => 'Images fetched successfully.',
                'data'    => $response->json(),
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'code'    => 500,
                'success' => false,
                'message' => 'An error occurred while fetching images.',
                'data'    => null,
            ], 500);
        }
    }
}
