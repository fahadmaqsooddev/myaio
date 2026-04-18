<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LocalSeoController extends Controller
{
    // My Businesses
    public function myBusinessesList(Request $request)
    {
        $businesses = [
            [
                'business' => 'Balaji Bhavan pure vegetarian South Indian restaurant',
                'address'  => '249 Central Ave, Jersey City, NJ 07307, USA',
                'reviews'  => 692,
                'rating'   => 4.7,
                'heatmap'  => 0,
            ],
            [
                'business' => 'Dependable J M R Siding',
                'address'  => '65 Pine Island Rd, Manchester, NH 03103',
                'reviews'  => 136,
                'rating'   => 4.9,
                'heatmap'  => 1,
            ],
            [
                'business' => 'Valley Automotive',
                'address'  => '49 Russo Cir, Agawam, MA 01001, USA',
                'reviews'  => 3,
                'rating'   => 4.7,
                'heatmap'  => 1,
            ],
        ];

        return response()->json([
            'message' => 'List of local business listings',
            'data'    => $businesses,
        ], 200);
    }

    // Local Seo Heatmap
    public function localSeoHeatmap(Request $request)
    {
        $rows = [
            [
                'id'        => 1,
                'business'  => 'Dependable J M R Siding',
                'address'   => '65 Pine Island Rd, Manchester, NH 03103',
                'keyword'   => 'vinyl siding',
                'avgScore'  => 1,
                'lastScan'  => [
                    'date'     => 'Jul 09, 2025',
                    'settings' => ['Circle', '39 pts', '1 mile', 'Monthly at 9:00 AM'],
                ],
            ],
        ];

        return response()->json([
            'message' => 'List of business scan rows',
            'data'    => $rows,
        ], 200);
    }

    // GBP Automation

    // -- My tasks
        public function aioBusinesses(Request $request)
    {
        $businesses = [
            [
                'id'      => 1,
                'name'    => 'MY AIO',
                'address' => '633 W 5th St - Floor 26, Los Angeles, United States',
                'mapsUrl' => 'https://maps.google.com/maps?cid=16217317781275241679',
                'selected'=> false,
            ],
            [
                'id'      => 2,
                'name'    => 'Opulent Expedited Cleaning',
                'address' => '280 SW Clark St - Apt C101 - Issaquah, United States',
                'mapsUrl' => null,
                'selected'=> false,
            ],
        ];

        return response()->json([
            'message' => 'List of Google Business profiles',
            'data'    => $businesses,
        ], 200);
    }

    // -- Question And Answers
    public function questionAnswers(Request $request)
    {
        $qas = [
            [
                'id'        => 1,
                'business'  => 'Top Notch Movers and delivery',
                'question'  => 'Do you provide packing services?',
                'answer'    => 'Yes, we offer comprehensive packing services including full-service packing, partial packing, and packing supplies. Our professional team ensures your items are safely packed.',
                'createdBy' => 'AI',
                'date'      => '2025-07-08',
                'status'    => 'Published',
            ],
        ];

        return response()->json([
            'message' => 'List of Q&A entries',
            'data'    => $qas,
        ], 200);
    }

    // --- Reviews
     public function reviews(Request $request)
    {
        $reviews = [
            [
                'id'       => 1,
                'business' => 'MY AIO',
                'name'     => 'John Smith',
                'rating'   => 5,
                'review'   => 'Excellent service! The team was professional and delivered exactly what we needed. Highly recommend their AI solutions.',
                'reply'    => 'Thank you so much for your kind words, John! We\'re thrilled to hear that our team exceeded your expectations. We look forward to working with you again.',
                'status'   => 'Replied',
            ],
        ];

        return response()->json([
            'message' => 'List of reviews',
            'data'    => $reviews,
        ], 200);
    }


}
