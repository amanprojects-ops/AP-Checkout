<?php

use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PayoutApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Protected by Laravel Sanctum
|--------------------------------------------------------------------------
|
| All routes here are prefixed with /api/
| Authentication: Bearer token via Laravel Sanctum
|
| Example: POST /api/payment/create-order
|          Authorization: Bearer {user_token}
|
*/

Route::middleware('throttle:60,1')->group(function () {

    // ─── Payment API (Sanctum token auth) ────────────────────────────────

    Route::prefix('payment')->middleware('auth:sanctum')->name('api.payment.')->group(function () {
        Route::post('/create-order', [OrderController::class, 'create'])->name('create');
        Route::post('/check-order',  [OrderController::class, 'check'])->name('check');
        Route::post('/status',       [OrderController::class, 'status'])->name('status');
    });

    // ─── Payout API ───────────────────────────────────────────────────────

    Route::prefix('payout')->middleware('auth:sanctum')->name('api.payout.')->group(function () {
        Route::post('/upi',    [PayoutApiController::class, 'upiPayout'])->name('upi');
        Route::post('/bank',   [PayoutApiController::class, 'bankPayout'])->name('bank');
        Route::post('/status', [PayoutApiController::class, 'status'])->name('status');
    });

    // ─── Public (no auth needed — for older integrations) ─────────────────
    // Uses user_token in request body for auth (legacy compatibility)

    Route::prefix('v1')->name('api.v1.')->group(function () {
        Route::post('/payment/create-order', [OrderController::class, 'create'])->name('create');
        Route::post('/payment/check',        [OrderController::class, 'check'])->name('check');
        Route::post('/payment/status',       [OrderController::class, 'status'])->name('status');
        Route::post('/payout/upi',           [PayoutApiController::class, 'upiPayout'])->name('payout.upi');
        Route::post('/payout/bank',          [PayoutApiController::class, 'bankPayout'])->name('payout.bank');
        Route::post('/payout/status',        [PayoutApiController::class, 'status'])->name('payout.status');
    });

    // ─── Auth user info endpoint ──────────────────────────────────────────

    Route::get('/user', function (Request $request) {
        return response()->json([
            'id'            => $request->user()->id,
            'name'          => $request->user()->name,
            'mobile'        => $request->user()->mobile,
            'role'          => $request->user()->role,
            'user_token'    => $request->user()->user_token,
            'expiry'        => $request->user()->expiry,
        ]);
    })->middleware('auth:sanctum')->name('api.user');
});
