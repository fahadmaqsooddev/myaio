<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SEOReportsController extends Controller
{
public function auditedSitesReportsList(Request $request)
    {
        $data = [
                [
                    'domain'        => 'speedygarageservices.com',
                    'location'      => 'United States',
                    'dateRange'     => 'Last 1 Month',
                    'connectedData' => [
                        '/img/icon/GSC_Icon.png',
                        '/img/googleIcon.svg',
                    ],
                ],
                [
                    'domain'        => 'allcitycloset.com',
                    'location'      => 'United States',
                    'dateRange'     => 'Last 1 Month',
                    'connectedData' => [
                        '/img/icon/GSC_Icon.png',
                        '/img/googleIcon.svg',
                    ],
                ],
                [
                    'domain'        => 'hydra-blade.com',
                    'location'      => 'Worldwide',
                    'dateRange'     => '',
                    'connectedData' => [
                        '/img/icon/GSC_Icon.png',
                        '/img/googleIcon.svg',
                    ],
                ],
                [
                    'domain'        => 'travelingtarts.com',
                    'location'      => 'Worldwide',
                    'dateRange'     => '',
                    'connectedData' => [
                        '/img/icon/GSC_Icon.png',
                        '/img/googleIcon.svg',
                    ],
                ],
        ];

        return response()->json([
            'message' => 'Audited sites reports',
            'data'    => $data,
        ]);
    }
}
