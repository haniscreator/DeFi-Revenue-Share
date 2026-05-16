<?php

namespace App\Services;

use App\Models\User;
use App\Models\TokenBalance;
use App\Models\DividendDistribution;
use Carbon\Carbon;

class WebhookProcessor
{
    public function process(array $payload): void
    {
        // Alchemy Address Activity Webhook payload structure
        $event = $payload['event'] ?? null;
        if (!$event) return;

        $to = $event['toAddress'] ?? null;
        if (!$to) return;

        // Find or create user
        $user = User::firstOrCreate(
            ['wallet_address' => $to],
            ['name' => 'User ' . substr($to, 0, 6), 'email' => $to . '@example.com', 'password' => bcrypt(str_random(16))]
        );

        // Update Balance
        $web3 = new Web3Service();
        $rawBalance = $web3->balanceOf($to);
        
        // Convert to human readable (assuming 18 decimals)
        $humanBalance = bcdiv($rawBalance, bcpow('10', '18'), 18);

        TokenBalance::updateOrCreate(
            ['user_id' => $user->id],
            ['balance' => $humanBalance, 'last_sync_block' => hexdec($payload['blockNum'] ?? '0')]
        );

        // If it's a dividend event (example logic)
        // You might filter by specific transaction or log event
    }
}
