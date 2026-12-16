<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AnalysisController;
use App\Http\Controllers\Api\ExtensionAuthController;
use App\Http\Controllers\SasPayWebhookController;

Route::post('/webhooks/saspay', [SasPayWebhookController::class, 'handle'])
    ->name('webhooks.saspay');
    
Route::post('/register', [AuthController::class, 'register']);

Route::post('/login', [AuthController::class, 'login']);

Route::post('/extension/exchange', [ExtensionAuthController::class, 'exchangeCode'])
    ->middleware('throttle:5,1');

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::post('/analyses', [AnalysisController::class, 'store']);

    Route::get('/analyses', [AnalysisController::class, 'index']);

    Route::get('/analyses/{analysis}', [AnalysisController::class, 'show']);

    Route::delete('/analyses/{analysis}', [AnalysisController::class, 'destroy']);
});
