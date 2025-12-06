<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PaymentCallbackController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Route Default (Bawaan Laravel) - Mengambil data user yang sedang login via token (Sanctum)
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// =========================================================================
// MIDTRANS WEBHOOK / CALLBACK
// =========================================================================
// Route ini akan ditembak oleh server Midtrans untuk notifikasi status pembayaran.
// URL lengkapnya: http://domain-anda.com/api/midtrans-callback
// Method: POST
Route::post('/midtrans-callback', [PaymentCallbackController::class, 'handle']);