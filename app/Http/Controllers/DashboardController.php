<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Services\PriceService;

class DashboardController extends Controller
{
    public function stats(Request $request)
    {
        $wallet = $request->query('wallet');
        if (!$wallet) {
            return response()->json(['error' => 'Wallet address required'], 400);
        }

        $user = User::where('wallet_address', $wallet)->first();
        
        $balance = $user?->tokenBalance?->balance ?? '0';
        $pendingEth = $user?->dividendDistributions()->where('claimed', false)->sum('total_eth_amount') ?? '0';
        
        $priceService = new PriceService();
        $ethPrice = $priceService->getEthUsdPrice();
        $usdValue = bcmul($pendingEth, (string)$ethPrice, 2);

        return response()->json([
            'hans_balance' => $balance,
            'pending_eth' => $pendingEth,
            'usd_value' => $usdValue,
            'eth_price' => $ethPrice
        ]);
    }

    public function claimDividend(Request $request)
    {
        $wallet = $request->input('wallet');
        $user = User::where('wallet_address', $wallet)->first();

        if ($user) {
            $user->dividendDistributions()->where('claimed', false)->update(['claimed' => true]);
        }

        return response()->json(['status' => 'claimed']);
    }
}
