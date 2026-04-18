<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\SyncLocalCitationJob;
use App\Models\LocalCitationOrder;
use App\Models\LocalCitationSubmission;
use App\Services\GoogleSheetsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class LocalCitationController extends Controller
{
    protected $googleSheets;

    public function __construct()
    {}

    /**
     * Create new citation order
     * POST /api/local-citations
     */
    public function createCitation(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'business_details'                          => 'required|array',
            'business_details.business_name'            => 'required|string|max:255',
            'business_details.business_address'         => 'required|string|max:500',
            'business_details.phone_number'             => 'required|string|max:20',
            'business_details.website_link'             => 'required|url|max:255',
            'business_details.keywords'                 => 'required|array|min:1',
            'business_details.keywords.*'               => 'string|max:100',
            'business_details.description'              => 'required|string|min:20|max:1000',

            'business_details.business_hours'           => 'required|array',
            'business_details.business_hours.monday'    => 'required|string|max:50',
            'business_details.business_hours.tuesday'   => 'required|string|max:50',
            'business_details.business_hours.wednesday' => 'required|string|max:50',
            'business_details.business_hours.thursday'  => 'required|string|max:50',
            'business_details.business_hours.friday'    => 'required|string|max:50',
            'business_details.business_hours.saturday'  => 'required|string|max:50',
            'business_details.business_hours.sunday'    => 'required|string|max:50',

            'social_links'                              => 'nullable|array',
            'social_links.*.platform'                   => 'required_with:social_links|string|in:facebook,twitter,linkedin,instagram,pinterest,youtube,tiktok',
            'social_links.*.url'                        => 'required_with:social_links|url|max:255',

            'media'                                     => 'nullable|array',
            'media.logo_url'                            => 'nullable|url|max:500',
            'media.photo_urls'                          => 'nullable|array|max:10',
            'media.photo_urls.*'                        => 'url|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $existingOrder = LocalCitationOrder::where('client_id', auth()->id())
            ->whereIn('status', ['pending', 'in_progress'])
            ->first();

        if ($existingOrder) {
            return response()->json([
                'success' => false,
                'message' => 'You already have an order in progress. Please wait until it completes before creating a new one.',
                'data'    => [
                    'existing_order_id' => $existingOrder->order_id,
                    'status'            => $existingOrder->status,
                ],
            ], 400);
        }

        $ordersIn30Days = LocalCitationOrder::where('client_id', auth()->id())
            ->where('created_at', '>=', now()->subDays(30))
            ->count();

        if ($ordersIn30Days >= 3) {
            return response()->json([
                'success' => false,
                'message' => 'You have reached your monthly limit of 3 citation orders. Please try again next month.',
                'data'    => [
                    'orders_last_30_days' => $ordersIn30Days,
                ],
            ], 400);
        }

        DB::beginTransaction();

        try {
            $businessData = $this->prepareBusinessData($request);

            $orderId = LocalCitationOrder::generateOrderId();

            $order = LocalCitationOrder::create([
                'order_id'       => $orderId,
                'client_id'      => auth()->id(),
                'business_data'  => $businessData,
                'status'         => 'pending',
                'last_synced_at' => null,
            ]);

            try {
                $this->addToGoogleSheets($order);
            } catch (\Exception $sheetsError) {
                // If Google Sheets write fails, rollback database and return error
                DB::rollBack();

                Log::error('Google Sheets write failed, order rolled back', [
                    'order_id'  => $orderId,
                    'client_id' => auth()->id(),
                    'error'     => $sheetsError->getMessage(),
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Unable to process your order at this time. Please try again later.',
                ], 500);
            }

            DB::commit();

            Log::info('Citation order created successfully', [
                'order_id'      => $order->order_id,
                'client_id'     => $order->client_id,
                'business_name' => $businessData['business_name'],
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Citation order created successfully',
                'data'    => [
                    'order_id'   => $order->order_id,
                    'status'     => $order->status,
                    'created_at' => $order->created_at,
                ],
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('LocalCitation creation error', [
                'client_id' => auth()->id(),
                'error'     => $e->getMessage(),
                'trace'     => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Unable to process your order at this time. Please try again later.',
            ], 500);
        }
    }

    /**
     * Get all citations for authenticated user
     * GET /api/local-citations
     */
    public function getUserCitations(Request $request)
    {
        try {
            $userId = auth()->id();

            $citations = LocalCitationOrder::where('client_id', $userId)
                ->with('submissions')
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function ($order) {
                    if ($order->needsSync()) {
                        SyncLocalCitationJob::dispatch($order->order_id)
                            ->onQueue('local-citations')
                            ->delay(now()->addSeconds(rand(1, 10)));
                    }

                    return $this->formatOrderResponse($order);
                });

            $ordersIn30Days = LocalCitationOrder::where('client_id', $userId)
                ->where('created_at', '>=', now()->subDays(30))
                ->orderBy('created_at', 'asc')
                ->take(3)
                ->get();

            $limitReached = $ordersIn30Days->count() >= 3;

            $nextOrderAvailable = $limitReached
                ? $ordersIn30Days->first()->created_at->addDays(30)->toDateString()
                : null;

            return response()->json([
                'success'               => true,
                'data'                  => $citations,
                'total'                 => $citations->count(),
                'monthly_limit_reached' => $limitReached,
                'next_order_available'  => $nextOrderAvailable,
            ]);

        } catch (\Exception $e) {
            Log::error('Get LocalCitations Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch citations',
            ], 500);
        }
    }

    /**
     * Get single citation order details
     * GET /api/local-citations/{orderId}
     */
    public function getCitationByOrderId($orderId)
    {
        try {
            $order = LocalCitationOrder::where('order_id', $orderId)
                ->where('client_id', auth()->id())
                ->with('submissions')
                ->first();

            if (! $order) {
                return response()->json([
                    'success' => false,
                    'message' => 'Citation order not found',
                ], 404);
            }

            if ($order->needsSync()) {
                SyncLocalCitationJob::dispatch($order->order_id)
                    ->onQueue('local-citations');
            }

            return response()->json([
                'success' => true,
                'data'    => $this->formatOrderResponse($order, true),
            ]);

        } catch (\Exception $e) {
            Log::error('Get LocalCitation By Id Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch citation order',
            ], 500);
        }
    }

    /**
     * Force sync a citation order
     * POST /api/local-citations/{orderId}/sync
     */
    public function forceSync($orderId)
    {
        try {
            $order = LocalCitationOrder::where('order_id', $orderId)
                ->where('client_id', auth()->id())
                ->first();

            if (! $order) {
                return response()->json([
                    'success' => false,
                    'message' => 'Citation order not found',
                ], 404);
            }

            SyncLocalCitationJob::dispatch($order->order_id)
                ->onQueue('local-citations');

            return response()->json([
                'success' => true,
                'message' => 'Sync initiated successfully',
                'data'    => [
                    'order_id'       => $order->order_id,
                    'estimated_time' => '30-60 seconds',
                ],
            ]);

        } catch (\Exception $e) {
            Log::error('LocalCitation ForceSync Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch citation order',
            ], 500);
        }
    }

    /**
     * Get dashboard statistics
     * GET /api/local-citations/stats
     */
    public function citationOrdersStats(Request $request)
    {
        try {
            $userId = auth()->id();

            $stats = [
                'total_orders'         => LocalCitationOrder::where('client_id', $userId)->count(),
                'pending_orders'       => LocalCitationOrder::where('client_id', $userId)
                    ->where('status', 'pending')->count(),
                'in_progress_orders'   => LocalCitationOrder::where('client_id', $userId)
                    ->where('status', 'in_progress')->count(),
                'completed_orders'     => LocalCitationOrder::where('client_id', $userId)
                    ->where('status', 'completed')->count(),
                'total_live_citations' => LocalCitationSubmission::whereHas('order', function ($q) use ($userId) {
                    $q->where('client_id', $userId);
                })->where('status', 'live')->count(),
            ];

            return response()->json([
                'success' => true,
                'data'    => $stats,
            ]);

        } catch (\Exception $e) {
            Log::error('LocalCitation Stats Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch citation order',
            ], 500);
        }
    }

    /**
     * Prepare business data from request
     */
    private function prepareBusinessData($request)
    {
        $businessDetails = $request->input('business_details', []);
        $socialLinks     = $request->input('social_links', []);
        $media           = $request->input('media', []);

        $socialLinksFormatted = [];
        foreach ($socialLinks as $link) {
            if (isset($link['platform']) && isset($link['url'])) {
                $socialLinksFormatted[$link['platform']] = $link['url'];
            }
        }

        $businessHours = [];
        if (isset($businessDetails['business_hours']) && is_array($businessDetails['business_hours'])) {
            foreach ($businessDetails['business_hours'] as $day => $hours) {
                if (! empty($hours)) {
                    $businessHours[$day] = $hours;
                }
            }
        }

        return [
            'business_name'    => $businessDetails['business_name'] ?? '',
            'business_address' => $businessDetails['business_address'] ?? '',
            'phone_number'     => $businessDetails['phone_number'] ?? '',
            'website_link'     => $businessDetails['website_link'] ?? null,
            'keywords'         => $businessDetails['keywords'] ?? [],
            'description'      => $businessDetails['description'] ?? null,
            'business_hours'   => $businessHours,
            'social_links'     => $socialLinksFormatted,
            'media_urls'       => [
                'logo'   => $media['logo_url'] ?? null,
                'photos' => $media['photo_urls'] ?? [],
            ],
            'submission_date'  => now()->toDateString(),
        ];
    }

    /**
     * Format order response for API
     */
/**
 * Format order response for API
 */
    private function formatOrderResponse($order, $detailed = false)
    {
        $response = [
            'id'                => $order->id,
            'order_id'          => $order->order_id,
            'status'            => $order->status,
            // 'stats'             => $order->stats,
            // 'last_synced_at'    => $order->last_synced_at ? $order->last_synced_at->diffForHumans() : 'Never',
            'created_at'        => $order->created_at->toDateString(),
            'aggregators_count' => $order->submissions->count(),
        ];

        $response['aggregators'] = $order->submissions->map(function ($submission) {
            return [
                'id'              => $submission->id,
                'aggregator_name' => $submission->aggregator_name,
                'status'          => $submission->status,
                'live_url'        => $submission->live_url,
                'created_at'      => $submission->created_at->toDateString(),
            ];
        });

        if ($detailed) {
            $response['business_data'] = $order->business_data;
        }

        return $response;
    }

    /**
     * Add citation to Google Sheets
     */
    private function addToGoogleSheets($order)
    {
        try {
            $googleSheets = new GoogleSheetsService();

            $sheet1Data = $this->prepareSheet1Data($order);
            $googleSheets->appendToSheet1($sheet1Data);

            $sheet2Data = [
                $order->client_id,
                $order->order_id,
                '',
                '',
                'pending',
                '',
            ];
            $googleSheets->appendToSheet2([$sheet2Data]);

            Log::info('Citation added to Google Sheets', [
                'order_id' => $order->order_id,
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to add to Google Sheets: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Prepare data for Sheet 1 (vertical layout)
     */
    private function prepareSheet1Data($order)
    {
        $data = $order->business_data;

        $keywords      = $data['keywords'] ?? [];
        $socialLinks   = $data['social_links'] ?? [];
        $mediaUrls     = $data['media_urls'] ?? [];
        $photos        = $mediaUrls['photos'] ?? [];
        $logo          = $mediaUrls['logo'] ?? '';
        $businessHours = $data['business_hours'] ?? [];

        $socialLinkUrls = array_values($socialLinks);

        $businessHoursFormatted = [];
        foreach ($businessHours as $day => $hours) {
            $businessHoursFormatted[] = ucfirst($day) . ': ' . $hours;
        }

        $maxRows = max(
            count($keywords),
            count($socialLinkUrls),
            count($photos),
            count($businessHoursFormatted),
            1
        );

        $rows = [];
        for ($i = 0; $i < $maxRows; $i++) {
            if ($i === 0) {
                $rows[] = [
                    $order->client_id,
                    $order->order_id,
                    $data['business_name'],
                    $data['business_address'],
                    $data['phone_number'],
                    $data['website_link'] ?? '',
                    $keywords[$i] ?? '',
                    $data['description'] ?? '',
                    $businessHoursFormatted[$i] ?? '',
                    $socialLinkUrls[$i] ?? '',
                    $logo,
                    $photos[$i] ?? '',
                    now()->toDateString(),
                ];
            } else {
                $rows[] = [
                    '',
                    '',
                    '',
                    '',
                    '',
                    '',
                    $keywords[$i] ?? '',
                    '',
                    $businessHoursFormatted[$i] ?? '',
                    $socialLinkUrls[$i] ?? '',
                    '',
                    $photos[$i] ?? '',
                    '',
                ];
            }
        }

        return $rows;
    }
}
