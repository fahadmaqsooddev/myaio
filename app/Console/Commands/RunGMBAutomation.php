<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Jobs\GMBAutomationJob;
use App\Models\Profile;
use App\Models\GoogleBusinessProfile;
use App\Models\User;

class RunGMBAutomation extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'gmb:automate {--user_id=} {--account_id=} {--location_id=} {--action=create_post}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Dispatch GMB automation job(s) for eligible users/locations';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $userId     = (int) ($this->option('user_id') ?? 0);
        $accountId  = (string) ($this->option('account_id') ?? '');
        $locationId = (string) ($this->option('location_id') ?? '');
        $action     = (string) ($this->option('action') ?? 'create_post');

        // If manual params are passed, handle single user
        if ($userId > 0 && $accountId !== '' && $locationId !== '') {
            if (! User::find($userId)) {
                $this->error('User not found');
                return self::FAILURE;
            }

            GMBAutomationJob::dispatch($userId, $accountId, $locationId, $action)->onQueue('gmb-automation');
            $this->info("GMB automation job dispatched for user {$userId}");
            return self::SUCCESS;
        }

        // Otherwise, find all users with gmb_automate = true
        $users = User::where('gmb_automate', 'true')->get();

        if (!$users) {
            $this->warn('No users found with gmb_automate enabled');
            return self::SUCCESS;
        }
        $dispatched = 0;
        foreach ($users as $user) {
            $profile = Profile::where('user_id', $user->id)->first();
            if (! $profile) {
                $this->warn("Skipping user {$user->id}: no profile");
                continue;
            }
            $gbp = GoogleBusinessProfile::where('profile_id', $profile->id)->first();
            $payload = [];
            if ($action === 'create_post') {
                $businessName = $gbp->name ?? 'our business';
                $payload['summary'] = "Here's what's new at {$businessName}. Contact us to learn more!";
            }

            GMBAutomationJob::dispatch($user->id, $gbp->account_id ?? null, $gbp->location_id ?? null, $action, $payload)
                ->onQueue('gmb-automation');
            $dispatched++;
        }

        return self::SUCCESS;
    }
}
