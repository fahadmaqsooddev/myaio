<?php

namespace App\Console\Commands;

use App\Helpers\HS256Hasher;
use App\Models\User;
use Illuminate\Console\Command;

class RehashToHS256 extends Command
{
    protected $signature = 'users:rehash-to-hs256';
    protected $description = 'Rehash all user passwords to HS256';

    public function handle()
    {
        $users = User::all();
        $count = 0;

        foreach ($users as $user) {
            // Skip if the password is already in HS256 format (contains a colon)
            if (strpos($user->password, ':') !== false) {
                continue;
            }

            // Get the plain password (you'll need to provide this for each user)
            $plainPassword = $this->ask("Enter the plain password for user {$user->email}:");
            
            // Rehash with HS256
            $user->password = HS256Hasher::make($plainPassword);
            $user->save();
            $count++;
        }

        $this->info("Successfully rehashed {$count} passwords to HS256.");
    }
} 