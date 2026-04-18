<?php

namespace App\Http\Controllers\Api\ContentGenius;

use App\Models\Folder;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

class GetFoldersController extends Controller
{
    /**
     * Display full folder objects (with article count) for a specific user.
     */
    public function index(Request $request)
    {
        try {
            // Validate request
            $validator = Validator::make($request->all(), [
                'user_id' => 'required|exists:users,id',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'code'    => Response::HTTP_UNPROCESSABLE_ENTITY,
                    'message' => 'Validation failed.',
                    'errors'  => $validator->errors(),
                ], Response::HTTP_UNPROCESSABLE_ENTITY);
            }

            // Fetch folders with articles relationship
            $folders = Folder::with('articles')
                ->where('user_id', $request->user_id)
                ->get();

            // Append article count to each folder
            $data = $folders->map(function ($folder) {
                $folderArray = $folder->toArray();
                $folderArray['article_count'] = $folder->articles->count();
                // $folderArray['article_count'] = 0;
                return $folderArray;
            });

            return response()->json([
                'success' => true,
                'code'    => Response::HTTP_OK,
                'message' => 'Folders fetched successfully.',
                'data'    => $data,
            ], Response::HTTP_OK);

        } catch (\Throwable $e) {
            Log::error('Error fetching folders', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'code'    => Response::HTTP_INTERNAL_SERVER_ERROR,
                'message' => 'An unexpected error occurred while fetching folders.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
