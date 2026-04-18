<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BusinessGraphKeyword;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class BusinessGraphKeywordsController extends Controller
{
    public function storeKeywords(Request $request)
    {
        // Validate at least one
        if (!$request->local_keywords && !$request->website_keywords) {
            return response()->json([
                'success' => false,
                'message' => 'At least one keyword must be provided',
            ], 422);
        }

        try {
            $savedData = [];

            // Local keywords update/create
            if ($request->local_keywords) {
                $localKeyword = BusinessGraphKeyword::updateOrCreate(
                    [
                        'project_id' => $request->project_id,
                        'type'       => BusinessGraphKeyword::TYPE_LOCAL,
                    ],
                    [
                        'keyword'    => $request->local_keywords,
                    ]
                );
                $savedData['local_keywords'] = $localKeyword;
            }

            // Website keywords update/create
            if ($request->website_keywords) {
                $websiteKeyword = BusinessGraphKeyword::updateOrCreate(
                    [
                        'project_id' => $request->project_id,
                        'type'       => BusinessGraphKeyword::TYPE_WEBSITE,
                    ],
                    [
                        'keyword'    => $request->website_keywords,
                    ]
                );
                $savedData['website_keywords'] = $websiteKeyword;
            }

        $user = auth()->user();
        if ($user && $request->has('last_step')) {
            $user->last_step = $request->last_step;
            $user->save();
        }

            return response()->json([
                'success' => true,
                'message' => 'Keywords saved/updated successfully',
                'data'    => $savedData,
                'last_step' => $user->last_step ?? 0,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to store keywords: ' . $e->getMessage(),
            ], 500);
        }
    }
}
