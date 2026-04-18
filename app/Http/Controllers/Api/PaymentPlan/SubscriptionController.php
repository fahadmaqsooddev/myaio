<?php

namespace App\Http\Controllers\Api\PaymentPlan;

use App\Http\Controllers\Controller;
use App\Models\WebseoPlan;
use App\Models\WebseoUserSubscription;
use Carbon\Carbon;
use GuzzleHttp\Client;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SubscriptionController extends Controller
{
   /**
     * POST /api/checkout/subscribe
     * Payload:
     *  - user_id (optional if using auth)
     *  - plan_id, interval
     *  - fullname, business_name, address, street, city, state, postal_code, country
     *  - payment_token (from your frontend)
     *  - email (recommended for vault)
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'user_id'        => 'nullable|integer|exists:users,id',
            'plan_id'        => ['required','integer', Rule::exists('webseo_plans','id')],
            'interval'       => ['required', Rule::in(['month','quarter','year'])],
            'fullname'       => 'required|string|max:100',
            'business_name'  => 'nullable|string|max:150',
            'address'        => 'nullable|string|max:255',
            'street'         => 'nullable|string|max:255',
            'city'           => 'nullable|string|max:100',
            'state'          => 'nullable|string|max:100',
            'postal_code'    => 'nullable|string|max:20',
            'country'        => 'nullable|string|max:100',
            'payment_token'  => 'required|string|max:255',
            'email'          => 'nullable|email|max:190',
        ]);

        $userId = $request->user()->id ?? $data['user_id'] ?? null;
        if (!$userId) {
            return response()->json([
                'status'  => false,
                'message' => 'User not identified. Provide auth or user_id.',
            ], 422);
        }

        $plan = WebseoPlan::findOrFail($data['plan_id']);
        $priceMap = [
            'month'   => (string) $plan->price_monthly,
            'quarter' => (string) $plan->price_quarterly,
            'year'    => (string) $plan->price_yearly,
        ];
        $amount = $priceMap[$data['interval']] ?? null;
        if ($amount === null || $amount === '') {
            return response()->json([
                'status'  => false,
                'message' => 'Price not available for selected interval',
            ], 422);
        }

        [$firstName, $lastName] = $this->splitName($data['fullname']);
        $now = Carbon::now('UTC');
        $periodEnd = match ($data['interval']) {
            'month'   => $now->copy()->addMonth(),
            'quarter' => $now->copy()->addMonths(3),
            'year'    => $now->copy()->addYear(),
        };

        $client = new Client([
            'timeout' => 30,
            'headers' => [
                'Accept'       => 'application/x-www-form-urlencoded',
                'Content-Type' => 'application/x-www-form-urlencoded',
            ],
        ]);

        $endpoint = config('services.nmi.endpoint', env('NMI_ENDPOINT', 'https://secure.nmi.com/api/transact.php'));
        $securityKey = config('services.nmi.security_key', env('NMI_SECURITY_KEY'));

        if (!$securityKey) {
            return response()->json([
                'status'  => false,
                'message' => 'NMI_SECURITY_KEY missing. Configure .env',
            ], 500);
        }

        // 1) Add customer to vault
        try {
            $vaultRes = $client->post($endpoint, [
                'form_params' => array_filter([
                    'security_key'   => $securityKey,
                    'customer_vault' => 'add_customer',
                    'payment_token'  => $data['payment_token'],
                    'first_name'     => $firstName,
                    'last_name'      => $lastName,
                    'email'          => $data['email'] ?? null,
                ]),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => false,
                'message' => 'NMI vault request failed',
                'error'   => $e->getMessage(),
            ], 502);
        }

        $vault = $this->parseNmiQueryString((string) $vaultRes->getBody());
        if (($vault['response'] ?? null) !== '1' || ($vault['response_code'] ?? null) !== '100') {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to add customer to vault',
                'nmi'     => $vault,
            ], 422);
        }

        $customerVaultId = $vault['customer_vault_id'] ?? null;
        if (!$customerVaultId) {
            return response()->json([
                'status'  => false,
                'message' => 'Missing customer_vault_id in NMI response',
                'nmi'     => $vault,
            ], 502);
        }

        // 2) Charge using the vault
        try {
            $saleRes = $client->post($endpoint, [
                'form_params' => [
                    'security_key'      => $securityKey,
                    'type'              => 'sale',
                    'amount'            => $amount,
                    'customer_vault_id' => $customerVaultId,
                ],
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => false,
                'message' => 'NMI sale request failed',
                'error'   => $e->getMessage(),
            ], 502);
        }

        $sale = $this->parseNmiQueryString((string) $saleRes->getBody());
        if (($sale['response'] ?? null) !== '1' || ($sale['response_code'] ?? null) !== '100') {
            return response()->json([
                'status'  => false,
                'message' => 'Payment declined or failed',
                'nmi'     => $sale,
            ], 402);
        }

        // 3) Save subscription
        try {
            DB::beginTransaction();
            $subscription = WebseoUserSubscription::create([
                'user_id'               => $userId,
                'fullname'              => $data['fullname'],
                'business_name'         => $data['business_name'] ?? null,
                'address'               => $data['address'] ?? null,
                'street'                => $data['street'] ?? null,
                'city'                  => $data['city'] ?? null,
                'state'                 => $data['state'] ?? null,
                'postal_code'           => $data['postal_code'] ?? null,
                'country'               => $data['country'] ?? null,
                'plan_id'               => $plan->id,
                'interval'              => $data['interval'],
                'current_period_start'  => $now,
                'current_period_end'    => $periodEnd,
                'cancel_at_period_end'  => false,
                'nmi_payment_token'     => $data['payment_token'],
                'nmi_customer_vault_id' => $customerVaultId,
                'pricing_amount'        => (string) $amount,
                'currency'              => $plan->currency ?? 'USD',
            ]);
            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status'  => false,
                'message' => 'Failed to save subscription',
                'error'   => $e->getMessage(),
            ], 500);
        }

        // ✅ Success
        return response()->json([
            'status'  => true,
            'message' => 'Subscription created successfully.',
            'vault'   => [
                'customer_vault_id' => $customerVaultId,
                'responsetext'      => $vault['responsetext'] ?? null,
            ],
            'payment' => [
                'transaction_id' => $sale['transactionid'] ?? null,
                'response_text'  => $sale['responsetext'] ?? null,
                'avs'            => $sale['avsresponse'] ?? null,
                'cvv'            => $sale['cvvresponse'] ?? null,
                'amount'         => (string) $amount,
                'currency'       => $plan->currency ?? 'USD',
            ],
            'subscription' => [
                'id'          => $subscription->id,
                'plan_id'     => $plan->id,
                'plan_name'   => $plan->name,
                'interval'    => $subscription->interval,
                'period_start'=> $subscription->current_period_start->toISOString(),
                'period_end'  => $subscription->current_period_end->toISOString(),
                'address'     => [
                    'fullname'      => $subscription->fullname,
                    'business_name' => $subscription->business_name,
                    'address'       => $subscription->address,
                    'street'        => $subscription->street,
                    'city'          => $subscription->city,
                    'state'         => $subscription->state,
                    'postal_code'   => $subscription->postal_code,
                    'country'       => $subscription->country,
                ],
            ],
        ], 201);
    }

    private function parseNmiQueryString(string $body): array
    {
        $out = [];
        foreach (explode('&', $body) as $part) {
            if ($part === '') continue;
            $pair = explode('=', $part, 2);
            $key = urldecode($pair[0]);
            $val = isset($pair[1]) ? urldecode($pair[1]) : null;
            $out[$key] = $val;
        }
        return $out;
    }

    /**
     * Best-effort split of "Full Name" into first/last.
     */
    private function splitName(string $full): array
    {
        $trim = trim(preg_replace('/\s+/', ' ', $full));
        if ($trim === '') return ['Customer', ''];
        $parts = explode(' ', $trim);
        $first = array_shift($parts);
        $last  = implode(' ', $parts);
        return [$first ?: 'Customer', $last];
    }
}
