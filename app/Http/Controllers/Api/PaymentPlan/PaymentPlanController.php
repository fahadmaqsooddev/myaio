<?php

namespace App\Http\Controllers\Api\PaymentPlan;

use App\Http\Controllers\Controller;
use App\Models\WebseoPlan;
use Illuminate\Http\JsonResponse;

class PaymentPlanController extends Controller
{
    /**
     * GET /api/payment-plans
     * Returns all available payment plans with full details.
     */
    public function index(): JsonResponse
    {
        $plans = WebseoPlan::orderBy('id', 'asc')->get();

        $data = $plans->map(function ($plan) {
            return [
                'id'          => $plan->id,
                'name'        => $plan->name,
                'currency'    => $plan->currency,
                'is_offer'    => (bool) $plan->is_offer,
                'prices'      => [
                    'month'   => (string) $plan->price_monthly,
                    'quarter' => (string) $plan->price_quarterly,
                    'year'    => (string) $plan->price_yearly,
                ],
                'plan_detail' => $plan->plan_detail, // JSON auto-cast to array
                'created_at'  => $plan->created_at,
                'updated_at'  => $plan->updated_at,
            ];
        });

        return response()->json([
            'status'  => true,
            'message' => 'Payment plans fetched successfully.',
            'data'    => $data,
        ]);
    }
}
