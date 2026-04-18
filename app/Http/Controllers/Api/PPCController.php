<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


class PPCController extends Controller
{
    // Google Ads Account
        public function googleAdsAccounts(Request $request)
    {
        $data = [
                [
                    'id'           => 1,
                    'email'        => 'brian@toppagerankers.com',
                    'score'        => 132,
                    'accountCount' => 2,
                    'status'       => 'connected',
                ],
                [
                    'id'           => 2,
                    'email'        => 'marketing@speedygarage.com',
                    'score'        => 123,
                    'accountCount' => 4,
                    'status'       => 'connected',
                ],
        ];

        return response()->json([
            'message' => 'List of google ads accounts',
            'data'    => $data,
        ]);
    }
    // Google Ads Businesses
        public function googleAdsBusinesses(Request $request)
    {
        $data = [
            [
                'id'     => 1,
                'name'   => 'Speedy Garage Services',
                'url'    => 'https://speedygarage.com/',
                'status' => 'Active',
            ],
            [
                'id'     => 2,
                'name'   => 'Auto Repair Pro',
                'url'    => 'https://autorepairpro.com/',
                'status' => 'Pending',
            ],
            [
                'id'     => 3,
                'name'   => 'Quick Fix Motors',
                'url'    => 'https://quickfixmotors.com/',
                'status' => 'Inactive',
            ],
        ];

        return response()->json([
            'message' => 'List of businesses',
            'data'    => $data,
        ]);
    }

    // Meta Ads
public function metaAdsData(Request $request)
    {
        $data = [
            'activeCampaigns' => [
                'count'   => 8,
                'change'  => 1,
                'period'  => 'week',
            ],
            'totalSpend' => [
                'amount'   => 1850,
                'currency' => 'USD',
                'period'   => 'month',
            ],
            'avgCpm' => [
                'amount'     => 8.50,
                'currency'   => 'USD',
                'change'     => 0.25,
                'compareTo'  => 'lastMonth',
            ],
            'campaignPerformance' => [
                [
                    'name'     => 'Holiday Promotion',
                    'channel'  => 'Facebook',
                    'status'   => 'Active',
                    'spent'    => 680,
                    'currency' => 'USD',
                ],
                [
                    'name'     => 'Instagram Stories',
                    'channel'  => 'Instagram',
                    'status'   => 'Active',
                    'spent'    => 420,
                    'currency' => 'USD',
                ],
                [
                    'name'     => 'Retargeting Campaign',
                    'channel'  => 'Both',
                    'status'   => 'Active',
                    'spent'    => 290,
                    'currency' => 'USD',
                ],
            ],
            'platformBreakdown' => [
                [
                    'platform' => 'Facebook',
                    'spent'    => 1200,
                    'currency' => 'USD',
                    'percent'  => 65,
                ],
                [
                    'platform' => 'Instagram',
                    'spent'    => 650,
                    'currency' => 'USD',
                    'percent'  => 35,
                ],
            ],
        ];

        return response()->json([
            'message' => 'Ads analytics overview',
            'data'    => $data,
        ]);
    }
}
