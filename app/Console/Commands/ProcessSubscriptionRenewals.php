<?php

namespace App\Console\Commands;

use App\Models\WebseoUserSubscription;
use App\Services\NmiService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ProcessSubscriptionRenewals extends Command
{
    protected $signature = 'subscriptions:renew {--dry-run}';
    protected $description = 'Charge due subscriptions and extend their billing period';

    public function handle(NmiService $nmi): int
    {
        $now = Carbon::now('UTC');

        // Process in small batches to keep memory low
        WebseoUserSubscription::query()
            ->where('cancel_at_period_end', 0)
            ->whereNotNull('nmi_customer_vault_id')
            ->whereNotNull('current_period_end')
            ->where('current_period_end', '<=', $now)
            ->orderBy('id')
            ->chunkById(100, function ($subs) use ($nmi, $now) {

                foreach ($subs as $sub) {
                    // Concurrency safety: lock the row and re-check inside a transaction
                    DB::transaction(function () use ($sub, $nmi) {
                        $locked = WebseoUserSubscription::where('id', $sub->id)
                            ->lockForUpdate()
                            ->first();

                        // Re-check due status under the lock
                        if (
                            !$locked ||
                            (int)$locked->cancel_at_period_end === 1 ||
                            !$locked->current_period_end ||
                            $locked->current_period_end->isFuture()
                        ) {
                            return;
                        }

                        $amount = (string)$locked->pricing_amount; // snapshot (VARCHAR)
                        $vaultId = $locked->nmi_customer_vault_id;

                        if ($this->option('dry-run')) {
                            $this->info("[DRY] Would charge sub #{$locked->id} amount {$amount}");
                            return;
                        }

                        // Charge via NMI
                        $sale = $nmi->saleByVault($vaultId, $amount);

                        if (($sale['response'] ?? '') === '1' && ($sale['response_code'] ?? '') === '100') {
                            // Success: roll period forward from NOW
                            $newStart = Carbon::now();
                            $newEnd = match ($locked->interval) {
                                'month'   => $newStart->copy()->addMonth(),
                                'quarter' => $newStart->copy()->addMonths(3),
                                'year'    => $newStart->copy()->addYear(),
                                default   => $newStart->copy()->addMonth(),
                            };

                            $locked->update([
                                'current_period_start' => $newStart,
                                'current_period_end'   => $newEnd,
                                // (no extra columns touched)
                            ]);

                            $this->info("Renewed sub #{$locked->id} OK (txn: ".($sale['transactionid'] ?? 'n/a').")");
                        } else {
                            // Failure: do nothing (no extra cols). It will retry next run.
                            $msg = $sale['responsetext'] ?? 'Payment failed';
                            $this->error("Renewal failed for sub #{$locked->id}: {$msg}");
                            // Optional: send notification/email here.
                        }
                    }, 3); // retry the DB transaction up to 3 times on deadlocks
                }
            });

        return self::SUCCESS;
    }
}
