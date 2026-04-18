<?php

namespace App\Http\Controllers;

use App\Models\SeoScore;
use Illuminate\Http\Request;

class SeoController extends Controller
{
    public function getScore()
    {
        try {
            $score = SeoScore::where('user_id', auth()->id())
                ->latest()
                ->first();

            if (!$score) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'No SEO score found'
                ], 404);
            }

            return response()->json([
                'status' => 'success',
                'score' => $score->score,
                'last_updated' => $score->created_at->diffForHumans()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to fetch SEO score'
            ], 500);
        }
    }
} 