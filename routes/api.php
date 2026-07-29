<?php

use App\Http\Controllers\WebhookController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/webhooks/receive/{token}', [WebhookController::class, 'handle']);
Route::get('/webhooks/{token}/logs/{id}', [WebhookController::class, 'getLog']);
