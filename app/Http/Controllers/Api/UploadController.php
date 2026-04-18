<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class UploadController extends Controller
{
    /**
     * Upload a single image to S3 and return its public URL.
     */
    public function uploadImage(Request $request)
    {
        // 1️⃣ Validate the request
        $request->validate([
            'image' => 'required|file|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        try {
            // 2️⃣ Create a unique filename  (timestamp + UUID)
            $extension = $request->file('image')->getClientOriginalExtension();
            $filename  = time() . '_' . Str::uuid() . '.' . $extension;

            // 3️⃣ Upload to S3 inside "uploads" folder
            //     Make sure your .env and config/filesystems.php are correct
            $path = $request->file('image')->storeAs('uploads', $filename, 's3');

            // 4️⃣ Generate a public URL (or signed URL depending on your bucket policy)
            $url = Storage::disk('s3')->url($path);

            // 5️⃣ Return JSON response
            return response()->json([
                'success'   => true,
                'image_url' => $url,
            ], 201);

        } catch (Throwable $e) {
            // Catch any AWS / disk errors and return a readable message
            return response()->json([
                'success' => false,
                'message' => 'Upload failed: ' . $e->getMessage(),
            ], 500);
        }
    }
}
