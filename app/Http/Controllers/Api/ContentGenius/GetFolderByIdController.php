<?php

namespace App\Http\Controllers\Api\ContentGenius;

use App\Models\Folder;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

class GetFolderByIdController extends Controller
{
    /**
     * Fetch a folder by its ID (provided in payload).
     */
    public function show(Request $request)
    {
        try {
            // Validate incoming payload
            $validator = Validator::make($request->all(), [
                'folder_id' => 'required|exists:folders,id',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'code'    => Response::HTTP_UNPROCESSABLE_ENTITY,
                    'message' => 'Validation failed.',
                    'errors'  => $validator->errors(),
                ], Response::HTTP_UNPROCESSABLE_ENTITY);
            }

            // Fetch the folder
            $folder = Folder::find($request->folder_id);

            return response()->json([
                'success' => true,
                'code'    => Response::HTTP_OK,
                'message' => 'Folder fetched successfully.',
                'data'    => $folder
            ], Response::HTTP_OK);

        } catch (\Throwable $e) {
            Log::error('Error fetching folder by ID', [
                'error' => $e->getMessage(),
                'trace' => $e->getTrace()
            ]);

            return response()->json([
                'success' => false,
                'code'    => Response::HTTP_INTERNAL_SERVER_ERROR,
                'message' => 'An unexpected error occurred.',
                'error'   => config('app.debug') ? $e->getMessage() : null
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
