<?php

namespace App\Http\Controllers\Api\ContentGenius;

use Illuminate\Http\Request;
use App\Models\ContentGeniusArticle;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;

class ArticleController extends Controller
{
    public function articles(Request $request)
    {
        // Validate incoming data
         $userId = auth()->id();
        $validator = Validator::make($request->all(), [
            'cs_score'        => 'nullable|integer',
            'title'           => 'required|string|max:255',
            'folder'          => 'nullable|string|max:100',
            'folder_id'       => 'nullable|integer',
            'status'          => 'nullable|in:Not begun,In Progress,Needs review,Complete,Archive',
            'wp_sync'         => 'boolean',
            'keywords'        => 'nullable|array',
            'keywords.*'      => 'string',
            'word_count'      => 'nullable|integer',
            'created_on'      => 'required|date',
            'assignee_name'   => 'nullable|string|max:100',
            'assignee_email'  => 'nullable|email|max:150',
            'due_on'          => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Create article
        $article = ContentGeniusArticle::create([
            'cs_score'        => $request->input('cs_score', 0),
            'title'           => $request->input('title'),
            'folder'          => $request->input('folder'),
            'folder_id'       => $request->input('folder_id'),
            'status'          => $request->input('status', 'Not begun'),
            'wp_sync'         => $request->input('wp_sync', false),
            'keywords'        => $request->input('keywords', []),
            'word_count'      => $request->input('word_count'),
            'created_on'      => $request->input('created_on'),
            'assignee_name'   => $request->input('assignee_name'),
            'assignee_email'  => $request->input('assignee_email'),
            'due_on'          => $request->input('due_on'),
            'user_id'         =>$userId
        ]);

        return response()->json([
            'message' => 'Content Genius Article created successfully',
            'data' => $article
        ], 201);
    }

    /**
     * Update an existing article by ID.
     */
    public function update(Request $request)
    {
        $userId = auth()->id();
        // Validate input including the ID
        $validator = Validator::make($request->all(), [
            'id'               => 'required|exists:content_genius_articles,id',
            'cs_score'         => 'nullable|integer',
            'title'            => 'required|string|max:255',
            'folder'           => 'nullable|string|max:100',
            'folder_id'        => 'nullable|integer',
            'status'           => 'nullable|in:Not begun,In Progress,Needs review,Complete,Archive',
            'wp_sync'          => 'boolean',
            'keywords'         => 'nullable|array',
            'keywords.*'       => 'string',
            'word_count'       => 'nullable|integer',
            'created_on'       => 'nullable|date',
            'assignee_name'    => 'nullable|string|max:100',
            'assignee_email'   => 'nullable|email|max:150',
            'due_on'           => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Find the article
        $article = ContentGeniusArticle::where('id', $request->id)
        ->where('user_id', $userId)
        ->first();

        // Update article
        $article->update($request->only([
            'cs_score',
            'title',
            'folder',
            'folder_id',
            'status',
            'wp_sync',
            'keywords',
            'word_count',
            'created_on',
            'assignee_name',
            'assignee_email',
            'due_on',
        ]));

        return response()->json([
            'message' => 'Content Genius Article updated successfully',
            'data'    => $article
        ], 200);
    }

    public function getPaginatedArticles(Request $request)
    {
        try {
            $perPage = (int) $request->input('per_page', 9);
            $userId = auth()->id();

            $articles = ContentGeniusArticle::query()
                ->withoutTrashed() // include soft-deleted + active
                ->where('user_id', $userId)
                ->with([
                    'keyWordAndArticle',
                    'analysisScore:id,content_genius_id,factuality_score,word_count,sentence_count,heading1_count,heading2_count,paragraph_count,list_count,table_count,top_competitors',
                    'meta'
                ])
                ->orderByDesc('created_at')
                ->paginate($perPage);

            // // add a simple boolean so the frontend can check quickly
            // $articles->getCollection()->transform(function ($article) {
            //     $article->deleted = !is_null($article->deleted_at);
            //     return $article;
            // });

            return response()->json([
                'success' => true,
                'code'    => 200,
                'message' => 'Articles fetched successfully',
                'data'    => $articles, // one mixed list (active + deleted)
            ], 200);

        } catch (\Throwable $e) {
            \Log::error('Error fetching articles: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'code'    => 500,
                'message' => 'An unexpected error occurred while fetching articles.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function toggleDelete(Request $request)
    {
        // deleted is a single boolean; id can be int or array
        $request->validate([
            'id'      => ['required'],
            'deleted' => ['required','boolean'],
        ]);

        // Normalize to array and validate each id
        $ids = is_array($request->id) ? $request->id : [(int) $request->id];

        Validator::make(['ids' => $ids], [
            'ids'   => ['required','array','min:1'],
            'ids.*' => ['integer','distinct','exists:content_genius_articles,id'],
        ])->validate();

        if ($request->boolean('deleted')) {
            // Soft delete (idempotent)
            ContentGeniusArticle::whereIn('id', $ids)->delete();

            $rows = ContentGeniusArticle::withTrashed()
                ->whereIn('id', $ids)
                ->get(['id','deleted_at']);

            return response()->json([
                'success' => true,
                'message' => 'Article Deleted Successfully.',
                'data'    => $rows->map(fn($r) => [
                    'id'         => $r->id,
                    'deleted'    => true,
                    'deleted_at' => optional($r->deleted_at)->toDateTimeString(),
                ])->values(),
            ], 200);
        }

        // Restore (idempotent)
        ContentGeniusArticle::withTrashed()
            ->whereIn('id', $ids)
            ->restore();

        $rows = ContentGeniusArticle::withTrashed()
            ->whereIn('id', $ids)
            ->get(['id','deleted_at']);

        return response()->json([
            'success' => true,
            'message' => 'Article Restored Successfully.',
            'data'    => $rows->map(fn($r) => [
                'id'         => $r->id,
                'deleted'    => false,
                'deleted_at' => null,
            ])->values(),
        ], 200);
    }

    public function getDeletedArticles(Request $request)
    {
        try {
            $perPage = (int) $request->input('per_page', 9);
            $userId = auth()->id();

            $articles = ContentGeniusArticle::query()
                ->onlyTrashed() // ONLY soft-deleted rows
                ->where('user_id', $userId)
                ->with([
                    'keyWordAndArticle',
                    'analysisScore:id,content_genius_id,factuality_score,word_count,heading1_count,heading2_count,paragraph_count,list_count,table_count,top_competitors',
                ])
                ->orderByDesc('deleted_at') // show most recently deleted first
                ->paginate($perPage);

            // Optional: mark them explicitly as deleted for the frontend
            $articles->getCollection()->each(function ($article) {
                $article->deleted = true;
            });

            return response()->json([
                'success' => true,
                'code'    => 200,
                'message' => 'Soft-deleted articles fetched successfully',
                'data'    => $articles,
            ], 200);

        } catch (\Throwable $e) {
            \Log::error('Error fetching soft-deleted articles: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'code'    => 500,
                'message' => 'An unexpected error occurred while fetching soft-deleted articles.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

}
