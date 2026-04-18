<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use App\Models\SeoFeedback;

class FeedbackController extends Controller
{
    public function storeUserFeedback(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'images' => 'nullable',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,svg',
            'description' => 'nullable|string',
        ]);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        try {
            if($request->description || $request->hasFile('images')){
            $imageUrls = [];

            if ($request->hasFile('images')) {
                $files = $request->file('images');
                if (!is_array($files)) {
                    $files = [$files];
                }

                $imageUrls = [];
                foreach ($files as $image) {
                    $path = Storage::disk('s3')->put('feedback', $image);
                    $imageUrls[] = Storage::disk('s3')->url($path);
                }
            }
            SeoFeedback::create([
                'user_id' => $request->user_id ?? null,
                'description' => $request->description ?? null,
                'screenshot_url' => $imageUrls,
            ]);
            return response()->json([
                'message' => 'Feedback saved successfully',
                'screenshot_url' => $imageUrls,
                'description' => $request->description,
                'status' => "ok"
            ], 200);
            }
               return response()->json([
                'message' => 'At least one Field is required',
            ], 422);
  
        } catch (\Exception $e) {
            return response([
                'error' => $e->getMessage(),
            ], 404);
        }
    }
}
