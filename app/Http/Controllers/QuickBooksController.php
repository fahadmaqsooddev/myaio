<?php

namespace App\Http\Controllers;

use App\Models\QuickbooksAccount;
use App\Models\QuickbooksToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class QuickBooksController extends Controller
{
    public function getBalance()
    {
        try {
            $token = QuickbooksToken::where('user_id', auth()->id())
                ->where('is_active', true)
                ->first();

            if (!$token) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'No active QuickBooks connection found'
                ], 404);
            }

            // Get accounts
            $accounts = QuickbooksAccount::where('user_id', auth()->id())->get();
            
            // Calculate total balance
            $balance = $accounts->sum('balance');

            return response()->json([
                'status' => 'success',
                'balance' => number_format($balance, 2)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to fetch QuickBooks balance'
            ], 500);
        }
    }
} 