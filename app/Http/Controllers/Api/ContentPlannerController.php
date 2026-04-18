<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ContentPlannerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\Folder;
use App\Models\ContentPlannerCluster;
use Illuminate\Support\Str;

class ContentPlannerController extends Controller
{
    protected $contentPlannerService;

    public function __construct(ContentPlannerService $contentPlannerService)
    {
        $this->contentPlannerService = $contentPlannerService;
    }

    // Get all clusters for the user
    public function index(Request $request)
    {
        $user = Auth::user();
        $keyword = $request->keyword;
        $clusters = $this->contentPlannerService->getUserClusters($user->id, $keyword);
        $folders = Folder::where('user_id', $user->id)
                ->get();
       
        
        return response()->json([
            'success' => true,
            'data' => $clusters,
            'folders' => $folders
        ]);
    }

    // Generate clusters for a keyword
    public function generate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'keyword' => 'required|string|max:500',
            'url' => 'nullable|string|max:1000',
            'country_code' => 'nullable|string|size:2',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();
        $keyword = $request->keyword;
        $url = $request->url ?? '';
        $countryCode = $request->country_code ?? 'US';

        $cluster = $this->contentPlannerService->getOrCreateClusters($user->id, $keyword, $url, $countryCode);

        return response()->json([
            'success' => true,
            'data' => $cluster,
        ]);
    }

    // Create or return a public share URL for a planner row
    public function share(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'planner_id' => 'required|integer'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();
        $planner = ContentPlannerCluster::where('user_id', $user->id)
            ->where('id', (int)$request->planner_id)
            ->firstOrFail();

        if (!$planner->public_hash) {
            $planner->public_hash = Str::uuid()->toString();
            $planner->save();
        }

        $frontendBase = rtrim(config('app.frontend_url', config('app.url')), '/');
        $url = $frontendBase . '/content/content-planner/public/' . $planner->public_hash;

        return response()->json(['success' => true, 'url' => $url]);
    }

    // Public (read-only) fetch by hash
    public function publicShow(string $hash)
    {
        $planner = ContentPlannerCluster::where('public_hash', $hash)->firstOrFail();
        $data = $this->contentPlannerService->formatResponse($planner);
        return response()->json(['success' => true, 'data' => $data]);
    }

    // Export a cluster's keywords to CSV
    public function export(Request $request)
    {
        $validator = Validator::make($request->all(), [
            // planner_id is the DB row id of content_planner_clusters
            'planner_id' => 'required|integer',
            // cluster_id is the ID of the cluster inside clusters_json
            'cluster_id' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();
        $plannerId = (int) $request->planner_id;
        $clusterJsonId = $request->cluster_id; // could be int or string

        return $this->contentPlannerService->streamExportCsv($user->id, $plannerId, $clusterJsonId);
    }

    // Delete a content planner cluster
    public function destroy(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|integer'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();
        $cluster = ContentPlannerCluster::where('user_id', $user->id)
            ->where('id', (int)$request->id)
            ->first();

        if (!$cluster) {
            return response()->json([
                'success' => false,
                'message' => 'Content planner cluster not found'
            ], 404);
        }

        $cluster->delete();

        return response()->json([
            'success' => true,
            'message' => 'Content planner cluster deleted successfully'
        ]);
    }
}
