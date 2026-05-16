<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlockchainWebhookController;
use App\Http\Controllers\DashboardController;

Route::post('/alchemy/webhook', [BlockchainWebhookController::class, 'handle']);
Route::get('/dashboard/stats', [DashboardController::class, 'stats']);
Route::post('/dashboard/claim', [DashboardController::class, 'claimDividend']);
