<?php

namespace App\Http\Controllers\Api\ContentGenius;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use App\Models\ContentGeniusArticle;
use App\Models\ContentGeniusMeta;

class SeoMetaController extends Controller
{
    public function generateMeta(Request $request)
    {
        $request->validate([
            'keyword' => 'required|string',
            'title'   => 'required|string',
            'content' => 'required|string',
        ]);

        $keyword     = $request->input('keyword');
        $blogTitle   = $request->input('title');
        $blogContent = $request->input('content');

        // Build the SEO Prompt (unchanged)
        $prompt = "
            You are an expert SEO strategist. Your task is to analyze a blog post and create 3 optimized meta titles and 3 optimized meta descriptions. Follow these steps carefully:

            Inputs:
            • Primary Keyword(s): {$keyword}
            • Blog Title: {$blogTitle}
            • Blog Content: {$blogContent}

            Rules for Meta Titles:
            1. Length must be 50–60 characters (concise and SEO-friendly).
            2. Must include the primary keyword(s) naturally.
            3. Should be engaging, clickable, and relevant to the blog.
            4. Each of the 3 variations must have a different angle.

            Rules for Meta Descriptions:
            1. Length must be 140–160 characters.
            2. Must use primary keyword(s) naturally and at least once.
            3. Write in a way that increases click-through rate (CTR).
            4. Each of the 3 variations must have a different style.
            5. Avoid keyword stuffing.

            Output Format:
            Meta Title Variations:
            1. [Title 1]
            2. [Title 2]
            3. [Title 3]

            Meta Description Variations:
            1. [Description 1]
            2. [Description 2]
            3. [Description 3]
        ";

        @set_time_limit(300); // Extend timeout

        $provider = null;
        $content  = null;

        // ---------- Try CLAUDE (primary) ----------
        try {
            $anthropicKey = env('ANTHROPIC_API_KEY');
            if ($anthropicKey) {
                $model = env('ANTHROPIC_MODEL', 'claude-opus-4-1-20250805');

                $claudeRes = Http::withHeaders([
                        'x-api-key'         => $anthropicKey,
                        'anthropic-version' => '2023-06-01',
                        'content-type'      => 'application/json',
                    ])
                    // a couple of retries help with 529 overloaded
                    ->retry(5, 2000, throw: false)
                    ->connectTimeout(15)
                    ->timeout(180)
                    ->post('https://api.anthropic.com/v1/messages', [
                        'model'       => $model,
                        'max_tokens'  => (int) env('ANTHROPIC_MAX_TOKENS', 1200),
                        'temperature' => (float) env('ANTHROPIC_TEMPERATURE', 0.7),
                        'system'      => 'You are a helpful AI writing assistant.',
                        'messages'    => [
                            ['role' => 'user', 'content' => $prompt],
                        ],
                    ]);

                if ($claudeRes->successful()) {
                    // Anthropic returns text in content[0].text
                    $maybe = data_get($claudeRes->json(), 'content.0.text', '');
                    if (is_string($maybe) && trim($maybe) !== '') {
                        $content  = $maybe;
                        $provider = 'claude';
                    }
                }
            }
        } catch (\Throwable $e) {
            // swallow and fallback to OpenAI
        }

        // ---------- Fallback to OPENAI if Claude failed ----------
        if (!$content) {
            try {
               $apiKey = env('OPENAI_API_KEY2');
                if (empty($apiKey)) {
                    return response()->json([
                        'success' => false,
                        'code'    => 500,
                        'message' => 'Missing OPENAI_API_KEY in .env (Claude failed and fallback needs OpenAI).',
                    ], 500);
                }

                $openaiRes = Http::withHeaders([
                        'Authorization' => "Bearer {$apiKey}",
                        'Content-Type'  => 'application/json',
                    ])
                    ->retry(3, 1500, throw: false)
                    ->connectTimeout(15)
                    ->timeout(180)
                    ->post('https://api.openai.com/v1/chat/completions', [
                        'model'       => env('OPENAI_MODEL', 'gpt-4.1'),
                        'messages'    => [
                            ['role' => 'system', 'content' => 'You are a helpful AI writing assistant.'],
                            ['role' => 'user',   'content' => $prompt],
                        ],
                        'max_tokens'  => (int) env('OPENAI_MAX_TOKENS', 2000),
                        'temperature' => (float) env('OPENAI_TEMPERATURE', 0.7),
                    ]);

                if (!$openaiRes->successful()) {
                    return response()->json([
                        'success' => false,
                        'code'    => $openaiRes->status(),
                        'message' => 'Both providers failed (OpenAI fallback error).',
                        'error'   => $openaiRes->json() ?: $openaiRes->body(),
                    ], 502);
                }

                $maybe = data_get($openaiRes->json(), 'choices.0.message.content', '');
                if (!is_string($maybe) || trim($maybe) === '') {
                    return response()->json([
                        'success' => false,
                        'code'    => 502,
                        'message' => 'OpenAI returned empty content.',
                    ], 502);
                }

                $content  = $maybe;
                $provider = 'openai';

            } catch (\Throwable $e) {
                return response()->json([
                    'success' => false,
                    'code'    => 500,
                    'message' => 'Both providers failed (exception).',
                    'error'   => $e->getMessage(),
                ], 500);
            }
        }

        // ---------- Parse (your existing logic) ----------
        $titles = [];
        $descriptions = [];

        // Try JSON first
        if ($content && preg_match('/\{.*\}/s', $content, $m)) {
            $maybeJson = json_decode($m[0], true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($maybeJson)) {
                if (isset($maybeJson['titles']) && is_array($maybeJson['titles'])) {
                    $titles = array_values(array_filter(array_map('trim', $maybeJson['titles'])));
                }
                if (isset($maybeJson['descriptions']) && is_array($maybeJson['descriptions'])) {
                    $descriptions = array_values(array_filter(array_map('trim', $maybeJson['descriptions'])));
                }
            }
        }

        // Fallback: parse the headings and numbered lists
        if (empty($titles) || empty($descriptions)) {
            $titlesBlock = '';
            if (preg_match('/Meta Title Variations:(.*?)(?:Meta Description Variations:|$)/si', $content, $m)) {
                $titlesBlock = trim($m[1]);
            }

            $descriptionsBlock = '';
            if (preg_match('/Meta Description Variations:(.*)$/si', $content, $m)) {
                $descriptionsBlock = trim($m[1]);
            }

            $lineRegex = '/^\s*(?:\d+\.\s*|\-\s*|\*\s*)?(?:\[)?(.+?)(?:\])?\s*$/m';

            if ($titlesBlock && empty($titles)) {
                if (preg_match_all($lineRegex, $titlesBlock, $mm)) {
                    $titles = array_values(array_filter(array_map('trim', $mm[1])));
                }
            }

            if ($descriptionsBlock && empty($descriptions)) {
                if (preg_match_all($lineRegex, $descriptionsBlock, $mm)) {
                    $descriptions = array_values(array_filter(array_map('trim', $mm[1])));
                }
            }
        }

        // Keep only 3 of each
        $titles = array_slice($titles, 0, 3);
        $descriptions = array_slice($descriptions, 0, 3);

        if (empty($titles) && empty($descriptions)) {
            return response()->json([
                'success' => true,
                'provider'=> $provider,
                'data'    => [
                    'titles'       => [],
                    'descriptions' => [],
                    'raw'          => $content,
                ],
                'message' => 'Could not parse meta output; see raw.',
            ]);
        }

        // Pair title/description
        $len  = min(count($titles), count($descriptions));
        $meta = [];
        for ($i = 0; $i < $len; $i++) {
            $meta[] = ['title' => $titles[$i], 'description' => $descriptions[$i]];
        }
        foreach (array_slice($titles, $len) as $t)   $meta[] = ['title' => $t, 'description' => null];
        foreach (array_slice($descriptions, $len) as $d) $meta[] = ['title' => null, 'description' => $d];

        return response()->json([
            'success'  => true,
            'provider' => $provider, // 'claude' or 'openai'
            'data'     => ['meta' => $meta],
        ]);
    }

    public function insertMetaAndUpdateTitle(Request $request)
    {
        // (unchanged)
        if ($request->has('content-genius-id') && !$request->has('content_genius_id')) {
            $request->merge(['content_genius_id' => $request->input('content-genius-id')]);
        }

        $validated = $request->validate([
            'content_genius_id' => 'required|integer|exists:content_genius_articles,id',
            'title'             => 'required|string|min:10|max:70',
            'description'       => 'required|string|min:50|max:180',
        ]);

        $meta = null;
        $article = null;

        DB::transaction(function () use ($validated, &$meta, &$article) {
            $article = ContentGeniusArticle::findOrFail($validated['content_genius_id']);
            $article->update(['title' => $validated['title']]);

            $meta = ContentGeniusMeta::updateOrCreate(
                ['content_genius_id' => $validated['content_genius_id']],
                ['title' => $validated['title'], 'description' => $validated['description']]
            );
        });

        return response()->json([
            'success' => true,
            'message' => 'Meta saved and article title updated.',
            'data' => [
                'article' => ['id' => $article->id, 'title' => $article->title],
                'meta'    => ['title' => $meta->title, 'description' => $meta->description],
            ],
        ], 200);
    }
}
