<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\JsonResponse;
use App\Models\Project;
use App\Models\SeoIssue;
use App\Models\SeoScore;
use App\Helpers\GPTPromptsType;
use App\Models\SeoAuditAdditionalData;
use App\Models\SeoPageElementIssue;
use Illuminate\Support\Facades\Auth;
use Exception;

/**
 *
 * @return \Illuminate\Http\JsonResponse
 */

 class SEOEmailAlerts extends Controller
 {
// -------------- Email Alerts -----------------
    public function emailAlerts(Request $request)
    {
        $data = [
            'activeCount'       => 23,
            'totalCount'        => 75,
            'statusMessage'     => 'Email alerts are being sent daily',
            'notificationCards' => [
                [
                    'title'       => 'Issues Overview Report',
                    'description' => 'The total number of newly discovered issues across the entire audited website.',
                    'icon'        => 'file-lines',
                    'enabled'     => false,
                    'recipients'  => ['type' => 'none'],
                ],
                [
                    'title'       => 'First Site Audit is Complete',
                    'description' => 'Receive an email notification when the first audit of any new website is ready.',
                    'icon'        => 'chart-bar',
                    'enabled'     => true,
                    'recipients'  => ['type' => 'avatar', 'initials' => 'CE'],
                ],
                [
                    'title'       => 'Individual alert for each issue',
                    'description' => 'Receive individual emails for each new issue discovered on the audited website.',
                    'icon'        => 'chart-bar',
                    'enabled'     => false,
                    'recipients'  => ['type' => 'mixed'],
                    'issues'      => [
                        [
                            'name'       => 'H1 tag missing or empty',
                            'enabled'    => true,
                            'recipients' => ['type' => 'none'],
                        ],
                        [
                            'name'       => 'H2 tag missing or empty',
                            'enabled'    => false,
                            'recipients' => ['type' => 'none'],
                        ],
                        [
                            'name'       => 'Title tag missing or empty',
                            'enabled'    => true,
                            'recipients' => ['type' => 'none'],
                        ],
                    ],
                ],
            ],
        ];

        return response()->json([
            'message' => 'Email alerts',
            'data'    => $data,
        ], 200);
    }






 }




