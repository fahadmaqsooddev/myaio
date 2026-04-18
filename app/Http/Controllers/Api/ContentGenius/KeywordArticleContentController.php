<?php

namespace App\Http\Controllers\Api\ContentGenius;

use Illuminate\Http\Request;
use App\Models\KeywordAndArticleContent;
use App\Http\Controllers\Controller;
use App\Models\ContentGeniusArticle;

class KeywordArticleContentController extends Controller
{
    /**
     * Store a new keyword and article content record.
     */
    public function store(Request $request)
    {
        // Validate the request (added content_type)
        $validated = $request->validate([
            'content_genius_id'        => 'required|exists:content_genius_articles,id',
            'related_suggested_keyword'=> 'required|array',
            'content'                  => 'required|string',
            'content_type'             => 'required|string|in:Web 2.0,On-Page,Off-Page,Press Release',
        ]);

        // Create the record (now includes content_type)
        $record = KeywordAndArticleContent::create([
            'content_genius_id'        => $validated['content_genius_id'],
            'related_suggested_keyword'=> $validated['related_suggested_keyword'],
            'content'                  => $validated['content'],
            'content_type'             => $validated['content_type'],
        ]);

        return response()->json([
            'message' => 'Record created successfully',
            'data'    => $record,
        ], 201);
    }

    public function update(Request $request)
    {
        $id = $request->input('content_genius_id');

        // Validate (added content_type)
        $validated = $request->validate([
            'content_genius_id'        => 'required|exists:content_genius_articles,id',
            'related_suggested_keyword'=> 'required|array',
            'content'                  => 'required|string',
            'title'                    => 'required|string',
            // 'content_type'             => 'required|string|in:Web 2.0,On-Page,Off-Page,Press Release',
        ]);

        $record = KeywordAndArticleContent::where('content_genius_id', $id)->firstOrFail();

        $record->update([
            'content_genius_id'        => $validated['content_genius_id'],
            'related_suggested_keyword'=> $validated['related_suggested_keyword'],
            'content'                  => $validated['content'],
            // 'content_type'             => $validated['content_type'],
        ]);

        $content = ContentGeniusArticle::where('id', $id)->firstOrFail();
        $content->update([
            'title' => $validated['title'],
        ]);

        return response()->json([
            'message' => 'Article updated successfully',
            'data'    => $record,
        ], 200);
    }
}
