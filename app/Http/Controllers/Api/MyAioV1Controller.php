<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MyAioV1Controller extends Controller
{
    public function domainTasks(Request $request)
    {
        $domains = [
            [
                'id'             => 1,
                'domain'         => 'speedygarageservices.com',
                'favicon'        => 'https://t1.gstatic.com/faviconV2?client=SOCIAL&url=https://speedygarageservices.com&size=64',
                'completedTasks' => 4,
                'totalTasks'     => 4,
                'domainRating'   => 29,
                'domainTraffic'  => '1K',
                'backlinks'      => 497,
                'refDomains'     => 183,
            ],
            [
                'id'             => 2,
                'domain'         => 'example.com',
                'favicon'        => '...',
                'completedTasks' => 1,
                'totalTasks'     => 4,
                'domainRating'   => 42,
                'domainTraffic'  => '500',
                'backlinks'      => 120,
                'refDomains'     => 75,
            ],
        ];

        return response()->json([
            'message' => 'Domain tasks progress',
            'data'    => $domains,
        ], 200);
    }

    public function weeklyTasks(Request $request)
    {
        $weeks = [
            [
                'id'             => 1,
                'title'          => 'Week 1',
                'completedTasks' => 2,
                'totalTasks'     => 2,
                'tasks'          => [
                    [
                        'id'          => 1,
                        'title'       => '12 new referring domains of your competitors detected',
                        'completedBy' => 'imtinan@myaio.com',
                        'completed'   => true,
                        'icon'        => '📢',
                        'iconBg'      => 'bg-orange-100',
                    ],
                    [
                        'id'          => 2,
                        'title'       => 'Issue detected "Title doesn\'t meet length requirements"',
                        'completedBy' => 'usman@toppagerankers.com',
                        'completed'   => true,
                        'icon'        => '⚠️',
                        'iconBg'      => 'bg-yellow-100',
                    ],
                ],
            ],
            [
                'id'             => 2,
                'title'          => 'Week 2',
                'completedTasks' => 2,
                'totalTasks'     => 2,
                'tasks'          => [
                    // … your Week 2 tasks here …
                ],
            ],
        ];

        return response()->json([
            'message' => 'Weekly tasks progress',
            'data'    => $weeks,
        ], 200);
    }
}
