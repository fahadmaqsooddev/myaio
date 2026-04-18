<?php

namespace App\Http\Controllers\Api\issue_fixes;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use App\Models\SerpstatCompetitorsCache;
use Illuminate\Support\Carbon;


class domainIssueFixController extends Controller
{

    public function fixDomainIssues(Request $request)
    {
        $data = $request->validate([
            'domain'  => 'required|string',
            'issue' => 'required|string',
            
        ]);

        $domain = strtolower(trim(preg_replace('~^https?://~', '', $data['domain'])));
        // $issue = $data['issue'];
        $issue  = $request->string('issue', '');
        $apiKey = env('OPENAI_API_KEY2');
        // $prompt = "answer only in three lines or thirty words. here is the issue".$issue;
        // Strong instruction up front helps the model obey your limits.
        $prompt = "Answer ONLY in at most 3 lines OR 30 words (whichever comes first). "
        . "Be concise, no code blocks, no headings. "
        . "Here is the issue: " . $issue;


        // $res = Http::withToken($apiKey)
        //     ->baseUrl('https://api.openai.com/v1')
        //     ->acceptJson()
        //     ->post('responses', [
        //         'model' => 'gpt-4.1-mini',
        //         'input' => $prompt,
        //     ]);
        // $res = Http::
        $res = Http::retry(2, 200) // retry on 429/5xx
            ->withToken($apiKey)
            ->baseUrl('https://api.openai.com/v1')
            ->acceptJson()
            ->post('responses', [
                'model' => 'gpt-4.1-mini',
                'input' => $prompt,
                // Optional: keep responses short from the API side too
                'max_output_tokens' => 120,
            ]);

        

        if ($res->failed()) {
            return response()->json([
                'answer' => '',
                'raw'    => $res->json(),
                'error'  => 'OpenAI request failed',
            ], $res->status());
        }

        $payload = $res->json();
        // 1) Try convenience field
        $text = $payload['output_text'] ?? '';

        // 2) Fallback: stitch together output_text blocks from the "output" array
        if ($text === '' && isset($payload['output']) && is_array($payload['output'])) {
            $chunks = [];
            foreach ($payload['output'] as $item) {
                if (!isset($item['content']) || !is_array($item['content'])) continue;
                foreach ($item['content'] as $c) {
                    if (($c['type'] ?? null) === 'output_text' && isset($c['text'])) {
                        $chunks[] = $c['text'];
                    }
                }
            }
            $text = trim(implode("\n", $chunks));
        }

        // 3) Final safety clamp: 3 lines OR 30 words
        $text = trim($text);
        $lines = preg_split("/\r\n|\n|\r/", $text);
        if (count($lines) > 3) {
            $lines = array_slice($lines, 0, 3);
            $text  = implode("\n", $lines);
        }
        // word cap (keeps the shorter of the two limits)
        $words = preg_split('/\s+/', $text, -1, PREG_SPLIT_NO_EMPTY);
        if (count($words) > 30) {
            $text = implode(' ', array_slice($words, 0, 30));
        }

        return response()->json([
            'answer' => $text,
            // 'raw'    => $payload, // keep during dev; remove in prod
        ]);
    }

    
}