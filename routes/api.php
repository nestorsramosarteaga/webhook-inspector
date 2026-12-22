<?php

use App\Http\Controllers\CaptureWebhookController;
use App\Http\Controllers\EndpointController;
use App\Http\Controllers\WebhookRequestController;
use Illuminate\Support\Facades\Route;

Route::post('endpoints', [EndpointController::class, 'store'])->middleware('throttle:10,1');
Route::get('endpoints/{endpoint}', [EndpointController::class, 'show']);
Route::delete('endpoints/{endpoint}', [EndpointController::class, 'destroy']);
Route::get('endpoints/{endpoint}/requests', [WebhookRequestController::class, 'index']);

Route::any('hooks/{endpoint}/{path?}', CaptureWebhookController::class)
    ->where('path', '.*')
    ->middleware('throttle:120,1')
    ->name('hooks.capture');
