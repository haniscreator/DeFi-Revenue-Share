<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Services\WebhookProcessor;

class BlockchainWebhookController extends Controller
{
    public function handle(Request $request)
    {
        // Log the raw payload so you can inspect it in storage/logs/laravel.log
        Log::info('[Alchemy Webhook] Received', [
            'headers' => $request->headers->all(),
            'payload' => $request->all(),
        ]);

        $payload = $request->all();

        (new WebhookProcessor())->process($payload);

        return response()->json(['status' => 'ok']);
    }
}
