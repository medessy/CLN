<?php

use App\Http\Controllers\Tracking\TrackerWebhookController;
use Illuminate\Support\Facades\Route;

Route::post('/trackers/{device}/ping', [TrackerWebhookController::class, 'ping'])->name('api.trackers.ping');
