<?php

namespace App\Http\Controllers\Api\ContentGenius;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\ImageRecord; // If you want to save DB records

class ImageGenController extends \App\Http\Controllers\Controller
{
    public function generate(Request $request)
    {
        // Validate request
        $validated = $request->validate([
            'prompt' => 'required|string',
            'user_id' => 'required|integer',
            'num_images' => 'sometimes|integer',
            'aspect_ratio' => 'sometimes|string',
            'style_type' => 'sometimes|string',
        ]);

        // Prepare payload for Ideogram API
        $payload = [
            "prompt" => $validated['prompt'],
            "aspect_ratio" => $validated['aspect_ratio'] ?? '1x1',
            "model" => "V_3",
            "magic_prompt_option" => "ON",
            "style_type" => $validated['style_type'] ?? null,
            "num_images" => $validated['num_images'] ?? 1,
        ];
        $payload = array_filter($payload, function($v) { return !is_null($v); });

        // Call Ideogram API
        $response = Http::withHeaders([
            'Api-Key' => env('IDEO_TOKEN'),
            'Content-Type' => 'application/json',
        ])->post('https://api.ideogram.ai/v1/ideogram-v3/generate', $payload);

        if (!$response->ok()) {
            return response()->json(['status' => 400, 'message' => 'Ideogram API Error', 'error' => $response->body()], 400);
        }

        $result = $response->json();
        $s3_urls = [];
        $saved_records = [];

        foreach ($result['data'] ?? [] as $img) {
            $image_url = $img['url'];
            $img_name = basename(parse_url($image_url, PHP_URL_PATH));
            if (!$img_name || !Str::contains($img_name, '.')) {
                $img_name = "image_" . Str::uuid() . ".jpg";
            }
            $s3_path = "users/{$validated['user_id']}/$img_name";

            try {
                $img_data = Http::timeout(120) // allow 120 seconds instead of 30
                ->withOptions(['stream' => false]) // default
                ->get($image_url)
                ->body();

                // Try to upload to S3
                $success = Storage::disk('s3')->put($s3_path, $img_data);
                if ($success) {
                    // Compose full S3 URL
                    $bucket_url = env('AWS_URL') ?: Storage::disk('s3')->url('');
                    $bucket_url = rtrim($bucket_url, '/');
                    $s3_url = $bucket_url . '/' . $s3_path;
                    $s3_urls[] = $s3_url;
                    $errors[] = null;
                } else {
                    $s3_urls[] = null;
                    $errors[] = "Failed to upload image: {$img_name} to S3 (put() returned false)";
                }
            } catch (\Exception $e) {
                $s3_urls[] = null;
                $errors[] = "Exception uploading {$img_name} to S3: " . $e->getMessage();
                \Log::error('S3 upload error', ['error' => $e->getMessage(), 'image_url' => $image_url]);
            }
        }



        return response()->json([
            'status' => 200,
            'message' => count($s3_urls) . ' image(s) generated and uploaded to S3',
            's3_images' => $s3_urls,
            // 'record_ids' => $saved_records
        ]);
    }
}
