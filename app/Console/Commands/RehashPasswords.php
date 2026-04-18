<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class RehashPasswords extends Command
{
    protected $signature = 'users:rehash-passwords';
    protected $description = 'Rehash all user passwords using the current hashing algorithm';

    public function handle()
    {
        $users = User::all();
        $count = 0;

        foreach ($users as $user) {
            // Only rehash if the password doesn't look like it's already using the current algorithm
            if (!Hash::needsRehash($user->password)) {
                continue;
            }

            $user->password = Hash::make($user->password);
            $user->save();
            $count++;
        }

        $this->info("Successfully rehashed {$count} passwords.");
    }
} 