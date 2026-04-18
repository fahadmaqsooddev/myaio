<?php

namespace App\Http\Controllers\Api\ContentGenius;

use App\Models\Folder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;

class FolderController extends Controller
{
    public function store(Request $request)
    {
        try {
            // Step 1: Validate the request
            $validator = Validator::make($request->all(), [
                'id'                 => 'nullable|exists:folders,id', // optional, for update
                'user_id'            => 'required|exists:users,id',
                'folder_name'        => 'required|string|max:255',
                'domain'             => 'nullable|string|max:255',
                'website_purpose'    => 'nullable|string',
                'niche'              => 'nullable|string|max:255',
                'default_audience'   => 'nullable|string|max:255',
                'search_intent'      => 'nullable',
                'business_intent'    => 'nullable|string|max:255',
                'company_background' => 'nullable|string',

                'language'           => 'nullable|string|max:50',
                'voice'              => 'nullable|string|max:50',
                'point_of_view'      => 'nullable|string|max:50',
                'act_as_who'         => 'nullable|string|max:100',
                'reading_level'      => 'nullable|string|max:50',
                'content_length'     => 'nullable|string|max:50',
                'writing_style'      => 'nullable|string|max:100',
                'faq_section'        => 'nullable|string|max:50',
                'generate_meta_data' => 'boolean',
                'disable_final_thoughts' => 'boolean',
                'include_toc'        => 'boolean',
                'bold_focus_terms'   => 'boolean',

                'terms_to_exclude'   => 'nullable|array',
                'generate_hero_image'=> 'boolean',
                'generate_h2_images' => 'boolean',
                'image_aspect_ratio' => 'nullable|string|max:50',
                'image_prompt'       => 'nullable|string',

                'internal_links'     => 'nullable|array',
                'external_links'     => 'nullable|array',

                'company_info'       => 'nullable|array',

                'wp_website_id'      => 'nullable|string|max:255',
                'wp_post_status'     => 'nullable|string|max:50',
                'wp_post_type'       => 'nullable|string|max:50',
                'wp_category'        => 'nullable|array',
                'wp_auto_upload'     => 'boolean',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'code'    => 422,
                    'message' => 'Validation failed',
                    'errors'  => $validator->errors(),
                ], 422);
            }

            // Step 2: Create or update
            $folderId = $request->input('id');

            if ($folderId) {
                $folder = Folder::find($folderId);

                if (!$folder) {
                    return response()->json([
                        'success' => false,
                        'code'    => 404,
                        'message' => 'Folder not found.'
                    ], 404);
                }

                $folder->update($request->except('id'));

                return response()->json([
                    'success' => true,
                    'code'    => 200,
                    'message' => 'Folder updated successfully.',
                    'data'    => $folder
                ], 200);
            } else {
                $folder = Folder::create($request->all());

                return response()->json([
                    'success' => true,
                    'code'    => 201,
                    'message' => 'Folder created successfully.',
                    'data'    => $folder
                ], 201);
            }

        } catch (\Throwable $e) {
            \Log::error('Error creating/updating folder', [
                'error' => $e->getMessage(),
                'trace' => $e->getTrace()
            ]);

            return response()->json([
                'success' => false,
                'code'    => 500,
                'message' => 'An unexpected error occurred.',
                'error'   => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }
}
