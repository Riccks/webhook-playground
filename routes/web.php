<?php

use App\Http\Controllers\WebhookController;
use Illuminate\Support\Facades\Route;

Route::get('/', [WebhookController::class, 'createSession']);

Route::get('/inspect/{token}', [WebhookController::class, 'inspect'])->name('webhook.inspect');

