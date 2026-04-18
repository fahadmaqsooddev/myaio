<?php
namespace App\Jobs;

use App\Models\LocalCitationOrder;
use App\Models\LocalCitationSubmission;
use App\Services\GoogleSheetsService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SyncLocalCitationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 120;
    public $tries   = 3;

    protected $orderId;

    public function __construct(string $orderId)
    {
        $this->orderId = $orderId;
    }

    public function handle()
    {
        try {
            Log::info('Sync job started', ['order_id' => $this->orderId]);

            $order = LocalCitationOrder::where('order_id', $this->orderId)->first();

            if (! $order) {
                Log::warning('Order not found', ['order_id' => $this->orderId]);
                return;
            }

            // if ($order->status === 'completed') {
            //     Log::info('Order already completed, skipping sync', ['order_id' => $this->orderId]);
            //     return;
            // }

            $sheets = new GoogleSheetsService();

            $sheetSubmissions = $sheets->getSubmissionsByOrderId($this->orderId);

            if (empty($sheetSubmissions)) {
                Log::info('No submissions found in sheets yet', ['order_id' => $this->orderId]);
                $order->update(['last_synced_at' => now()]);
                return;
            }

            foreach ($sheetSubmissions as $sheetData) {
                if (empty($sheetData['aggregator_name'])) {
                    Log::warning('Skipping submission with empty aggregator_name', [
                        'order_id'   => $this->orderId,
                        'sheet_data' => $sheetData,
                    ]);
                    continue;
                }

                $status = strtolower($sheetData['status'] ?? 'pending');
                if (! in_array($status, ['pending', 'in_progress', 'live', 'expired'], true)) {
                    Log::warning('Invalid status in sheet, defaulting to pending', [
                        'order_id'       => $this->orderId,
                        'aggregator'     => $sheetData['aggregator_name'],
                        'invalid_status' => $status,
                    ]);
                    $status = 'pending';
                }

                $liveUrl = $sheetData['live_url'] ?? null;
                if ($status === 'live' && ! filter_var($liveUrl, FILTER_VALIDATE_URL)) {
                    Log::warning('Invalid live_url for live status, clearing value', [
                        'order_id'    => $this->orderId,
                        'aggregator'  => $sheetData['aggregator_name'],
                        'invalid_url' => $liveUrl,
                    ]);
                    $liveUrl = null;
                }

                LocalCitationSubmission::updateOrCreate(
                    [
                        'order_id'        => $this->orderId,
                        'aggregator_name' => $sheetData['aggregator_name'],
                    ],
                    [
                        'live_url' => $liveUrl,
                        'status'   => $status,
                    ]
                );
            }

            $order->refresh();
            $subs       = $order->submissions;
            $total      = $subs->count();
            $final      = $subs->whereIn('status', ['live', 'expired'])->count();

            if ($total === 7 && $final === 7) {
                if ($order->status !== 'completed') {
                    Log::info('Order marked completed after sync', ['order_id' => $this->orderId]);
                    $order->update(['status' => 'completed']);
                }
            } elseif ($total > 0) {
                if ($order->status !== 'completed') {
                    $order->update(['status' => 'in_progress']);
                }
            } else {
                if ($order->status !== 'completed') {
                    $order->update(['status' => 'pending']);
                }
            }

            $order->update(['last_synced_at' => now()]);

            Log::info('Sync completed successfully', [
                'order_id'           => $this->orderId,
                'submissions_synced' => count($sheetSubmissions),
                'order_status'       => $order->status,
                'last_synced_at'     => $order->last_synced_at,
            ]);

        } catch (\Exception $e) {
            Log::error('Sync job failed', [
                'order_id' => $this->orderId,
                'error'    => $e->getMessage(),
                'trace'    => $e->getTraceAsString(),
            ]);

            throw $e;
        }
    }
}
