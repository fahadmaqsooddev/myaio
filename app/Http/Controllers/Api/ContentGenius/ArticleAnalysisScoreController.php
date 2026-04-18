<?php

namespace App\Http\Controllers\Api\ContentGenius;

use App\Models\ArticleAnalysisScore;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Validation\ValidationException;

class ArticleAnalysisScoreController extends Controller
{
    public function upsert(Request $request)
    {
        // 1. Validate incoming request
        $validated = $request->validate([
            'content_genius_id'       => 'required|integer|exists:content_genius_articles,id',
            'factuality_score'        => 'nullable|numeric',
            'word_count'              => 'nullable|integer',
            'sentence_count'          => 'nullable|integer',
            'heading1_count'          => 'nullable|integer',
            'heading2_count'          => 'nullable|integer',
            'paragraph_count'         => 'nullable|integer',
            'list_count'              => 'nullable|integer',
            'table_count'             => 'nullable|integer',
            'top_competitors' => 'nullable|array',
        ]);

        // 2. Upsert record by content_genius_id
        $score = ArticleAnalysisScore::updateOrCreate(
            ['content_genius_id' => $validated['content_genius_id']],
            [
                'factuality_score'        => $validated['factuality_score'] ?? null,
                'word_count'              => $validated['word_count'] ?? null,
                'sentence_count'          => $validated['sentence_count'] ?? null,
                'heading1_count'          => $validated['heading1_count'] ?? null,
                'heading2_count'          => $validated['heading2_count'] ?? null,
                'paragraph_count'         => $validated['paragraph_count'] ?? null,
                'list_count'              => $validated['list_count'] ?? null,
                'table_count'             => $validated['table_count'] ?? null,
                'top_competitors' => $validated['top_competitors'] ?? null,
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Article analysis score saved successfully.',
            'data'    => $score,
        ]);
    }
}

