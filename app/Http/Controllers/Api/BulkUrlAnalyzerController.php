<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BulkUrlAnalyzerController extends Controller
{
    // Bulk Url Analyzer
public function bulkUrlAnalyzer(Request $request)
    {
        $data = [
            [
                'url'              => 'https://example.com/',
                'dp'               => 45,
                'dr'               => 67,
                'da'               => 56,
                'tf'               => 34,
                'cf'               => 23,
                'organicTraffic'   => 5000,
                'organicKeywords'  => 300,
                'referringDomains' => 50,
                'backlinks'        => 200,
                'trafficValue'     => 1500,
                'dofollowPages'    => 100,
                'nofollowPages'    => 20,
            ],
            [
                'url'              => 'https://vuejs.org/',
                'dp'               => 60,
                'dr'               => 80,
                'da'               => 70,
                'tf'               => 50,
                'cf'               => 45,
                'organicTraffic'   => 12000,
                'organicKeywords'  => 900,
                'referringDomains' => 150,
                'backlinks'        => 800,
                'trafficValue'     => 4000,
                'dofollowPages'    => 300,
                'nofollowPages'    => 50,
            ],
            [
                'url'              => 'https://nuxtjs.org/',
                'dp'               => 50,
                'dr'               => 72,
                'da'               => 65,
                'tf'               => 40,
                'cf'               => 38,
                'organicTraffic'   => 8000,
                'organicKeywords'  => 600,
                'referringDomains' => 120,
                'backlinks'        => 450,
                'trafficValue'     => 2500,
                'dofollowPages'    => 200,
                'nofollowPages'    => 30,
            ],
        ];

        return response()->json([
            'message' => 'Bulk URL analysis results',
            'data'    => $data,
        ], 200);
    }}
