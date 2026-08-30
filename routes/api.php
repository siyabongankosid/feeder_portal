<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FeederController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/status', [FeederController::class, 'getStatus']);
Route::get('/analytics/predictions', [FeederController::class, 'getPredictions']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/settings', [FeederController::class, 'getSettings']);
    Route::post('/feed-level', [FeederController::class, 'storeFeedLevel']);
    Route::post('/dispense-event', [FeederController::class, 'storeDispenseEvent']);
});
