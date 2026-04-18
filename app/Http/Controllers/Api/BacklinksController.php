<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BacklinksController extends Controller
{
    // ---------- Backlinks ---------------
    // Backlink Research
public function backlinksResearch(Request $request)
    {
        $payload = [
            'results' => [
                [
                    'url'            => 'speedygarageservices.com',
                    'type'           => 'domain',
                    'da'             => 57,
                    'pa'             => 38,
                    'linkingDomains' => 503,
                    'linkingPages'   => '4.3K',
                    'searchedOn'     => [
                        'date' => 'Apr 14, 2025',
                        'time' => '2:22 PM',
                    ],
                ],
                [
                    'url'            => 'example-site.com',
                    'type'           => 'domain',
                    'da'             => 72,
                    'pa'             => 45,
                    'linkingDomains' => 1200,
                    'linkingPages'   => '8.7K',
                    'searchedOn'     => [
                        'date' => 'Apr 13, 2025',
                        'time' => '11:45 AM',
                    ],
                ],
            ],
            'averageDA'  => 65,
            'totalLinks' => 15300,
        ];

        return response()->json([
            'message' => 'Backlinks ',
            'data'    => $payload,
        ], 200);
    }

    // Link gap Analysis
    public function linkGapAnalysis(Request $request)
    {
        $payload = [
            'results' => [
                [
                    'criteria' => [
                        'title'    => 'Domains',
                        'subtitle' => 'Linked to at least 1',
                    ],
                    'links'    => [
                        'chatgpt.com',
                        'dashboard.myaio.com',
                        'discord.com',
                    ],
                    'exclude'  => [
                        'jedusogybycos.cc',
                    ],
                    'searchedOn' => [
                        'date' => 'Jul 16th, 25',
                        'time' => '2:48 AM',
                    ],
                ],
            ],
        ];

        return response()->json([
            'message' => 'Link gap results',
            'data'    => $payload,
        ], 200);
    }

     // Compare backlinks results
    public function compareBacklinks(Request $request)
    {
        $payload = [
            'results' => [
                [
                    'primaryWebsite'     => 'dashboard.myaio.com',
                    'primaryType'        => 'domain',
                    'competitorWebsites' => [
                        'chatgpt.com',
                        'discord.com',
                    ],
                    'searchedOn'         => [
                        'date' => 'Jul 16th, 2025',
                        'time' => '8:54 PM',
                    ],
                ],
            ],
        ];

        return response()->json([
            'message' => 'Competitor analysis results',
            'data'    => $payload,
        ], 200);
    }
}
