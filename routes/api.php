<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\GateApiController;
use App\Http\Controllers\PublicSlotController;
use App\Http\Controllers\HomeController;

// Sinyal Gerbang Hardware-Ready & Kontrol Manual (Root /api/...)
Route::get('/gate/signal', [GateApiController::class, 'getGateSignal']);
Route::post('/gate/manual-control', [GateApiController::class, 'manualControl']);

Route::prefix('v1')->group(function () {
    // Endpoint Utama Pemrosesan Scan QR Code KTM/ID Digital
    Route::post('/gate/scan-qr', [GateApiController::class, 'scanQr']);

    // Entry Tamu & Manual Checkout
    Route::post('/gate/guest-entry', [GateApiController::class, 'guestEntry']);
    Route::post('/gate/manual-exit/{id}', [GateApiController::class, 'manualExit']);

    // Sinyal Gerbang & Kontrol Manual (juga tersedia di prefix v1)
    Route::get('/gate/signal', [GateApiController::class, 'getGateSignal']);
    Route::post('/gate/manual-control', [GateApiController::class, 'manualControl']);

    // Endpoint Polling Live Status & Check Civitas
    Route::get('/gate/latest-event', [GateApiController::class, 'getLatestEvent']);
    Route::get('/slots/status', [PublicSlotController::class, 'getLiveSlotsJson']);
    Route::post('/check-civitas', [HomeController::class, 'checkCivitas']);
});
