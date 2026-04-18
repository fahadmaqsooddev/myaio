<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\knowledgeGraphKeywords;
use App\Models\knowledgeGraphService;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Database\QueryException;
use Throwable;

class KnowledgeGraphController extends Controller
{
    public function add_keywords_against_page(Request $request)
    {
        try {
            $validated = $request->validate([
                'pageId'    => 'required',
                'projectId' => 'required|integer|exists:projects,id',
                'keywords'  => 'required|string|max:254',
            ]);

            $pageId    = $validated['pageId'];
            $projectId = $validated['projectId'];
            $keywords  = $validated['keywords'];

            $exists = knowledgeGraphKeywords::where('seo_page_score_id', $pageId)
                ->exists();

            if ($exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Page already added',
                ], 409);
            }

            $row = knowledgeGraphKeywords::create([
                'project_id'        => $projectId,
                'type'              => 'page',
                'seo_page_score_id' => $pageId,
                'keywords'          => $keywords,
            ]);

            return response()->json([
                'success' => true,
                'data'    => $row,
            ], 201);
        } catch (QueryException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Database error: ' . $e->getMessage(),
            ], 500);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function get_keywords_against_pages($projectId)
    {
        try {
            $projectExists = Project::where('id', $projectId)->exists();
            if (!$projectExists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Project not found',
                ], 404);
            }

            $rows = knowledgeGraphKeywords::where('project_id', $projectId)
                ->where('type', 'page')
                ->with('page:id,url')
                ->select('id', 'keywords', 'seo_page_score_id')
                ->get();

            return response()->json([
                'success' => true,
                'data'    => $rows,
            ], 200);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function add_services(Request $request)
    {
        try {
            $validated = $request->validate([
                'projectId' => 'required|integer|exists:projects,id',
                'service'   => 'required|string|max:254',
            ]);

            $projectId = $validated['projectId'];
            $service   = $validated['service'];

            $exists = knowledgeGraphService::where('project_id', $projectId)
                ->where('service', $service)
                ->exists();

            if ($exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Service already exists for this project',
                ], 409);
            }

            $row = KnowledgeGraphService::create([
                'project_id' => $projectId,
                'service'    => $service,
            ]);

            return response()->json([
                'success' => true,
                'data'    => $row,
            ], 201);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function get_services_against_project($projectId)
    {
        try {
            $projectExists = Project::where('id', $projectId)->exists();
            if (!$projectExists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Project not found',
                ], 404);
            }

            $rows = KnowledgeGraphService::where('project_id', $projectId)->get();

            return response()->json([
                'success' => true,
                'data'    => $rows,
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function add_keywords_against_services(Request $request)
    {
        try {
            $validated = $request->validate([
                'service_ids' => 'required|string|max:255',
                'projectId'   => 'required|integer|exists:projects,id',
                'keywords'    => 'required|string|max:254',
            ]);

            $serviceIds = $validated['service_ids'];
            $projectId  = $validated['projectId'];
            $keywords   = $validated['keywords'];

            $existing = knowledgeGraphKeywords::where('project_id', $projectId)
                ->where('type', 'service')
                ->first();

            if ($existing) {
                $existing->update([
                    'service_ids' => $serviceIds,
                    'keywords'    => $keywords,
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Service keywords updated successfully',
                    'data'    => $existing,
                ], 200);
            }

            $row = KnowledgeGraphKeywords::create([
                'project_id'        => $projectId,
                'type'              => 'service',
                'service_ids'       => $serviceIds,
                'keywords'          => $keywords,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Service keywords created successfully',
                'data'    => $row,
            ], 201);
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Database error: ' . $e->getMessage(),
            ], 500);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function getKeywordsFromUrl()
    {
        $accessToken = $this->getAccessToken();
        return $accessToken; // pehle banaya function
        $developerToken = env('GOOGLE_DEVELOPER_TOKEN');
        $customerId = env('GOOGLE_CUSTOMER_ID');

        $url = "https://googleads.googleapis.com/v17/customers/{$customerId}:generateKeywordIdeas";

        $response = Http::withHeaders([
            'Authorization'      => "Bearer {$accessToken}",
            'developer-token'    => $developerToken,
            'login-customer-id'  => $customerId,
        ])->post($url, [
            "geoTargetConstants" => ["geoTargetConstants/2840"], // USA
            "language" => "languageConstants/1000", // English
            "urlSeed" => [
                "url" => "https://laravel.com/"
            ]
        ]);

        return $response->json();
    }

    private function getAccessToken()
    {
        $response = Http::asForm()->post('https://www.googleapis.com/oauth2/v4/token', [
            'client_id' => env('GOOGLE_CLIENT_ID'),
            'client_secret' => env('GOOGLE_CLIENT_SECRET'),
            'refresh_token' => env('GOOGLE_REFRESH_TOKEN'),
            'grant_type' => 'refresh_token',
        ]);


    }
}
