<?php

namespace App\Http\Controllers\Api\SiteMatrix;

use Illuminate\Support\Facades\Http;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SiteMetric;
use Carbon\Carbon;

class SpamScoreController extends Controller
{
    public function getSpamScore(Request $request)
    {
        try {
            $baseWebsite = $request->domain ?? "https://demo2.myaiosamplewebs.com";
            $hostOnly    = parse_url($baseWebsite, PHP_URL_HOST);

            if (!$hostOnly) {
                $hostOnly = preg_replace('#^https?://#', '', rtrim($baseWebsite, '/'));
            }

            // 🔍 Check in DB first
            $siteMetric = SiteMetric::where('domain', $hostOnly)->first();
            if (
                $siteMetric &&
                !is_null($siteMetric->spam_score) &&
                $siteMetric->spam_score_fetched_at &&
                Carbon::parse($siteMetric->spam_score_fetched_at)->gt(now()->subDays(7))
            ) {
                return response()->json([
                    'domain'     => $hostOnly,
                    'spam_score' => $siteMetric->spam_score,
                    'source'     => 'database',
                ]);
            }

            // 🧠 Not found or stale — Call Moz API
            $mozBasicToken = env('MOZ_V2_BASIC_TOKEN');
            $mozSpam = -1;

            if (!empty($mozBasicToken)) {
                $mozResp = Http::withHeaders([
                    'Authorization' => 'Basic ' . $mozBasicToken,
                    'Accept'        => 'application/json',
                ])->asJson()->post('https://lsapi.seomoz.com/v2/url_metrics', [
                    'targets' => [$hostOnly],
                ]);

                if ($mozResp->ok()) {
                    $mozBody = $mozResp->json();
                    $first   = $mozBody['results'][0] ?? [];
                    $mozSpam = (float) ($first['spam_score'] ?? -1);
                }
            }

            // ✅ Save to DB
            if (!$siteMetric) {
                $siteMetric = new SiteMetric(['domain' => $hostOnly]);
            }

            $siteMetric->spam_score = $mozSpam;
            $siteMetric->spam_score_fetched_at = now();
            $siteMetric->save();

            return response()->json([
                'domain'     => $hostOnly,
                'spam_score' => $mozSpam,
                'source'     => 'live',
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'domain'     => $request->website ?? null,
                'spam_score' => -1,
                'error'      => $e->getMessage()
            ], 500);
        }
    }
}
