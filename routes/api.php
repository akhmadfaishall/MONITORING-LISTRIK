<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ElectricalReadingController;
use App\Http\Controllers\Api\PredictionController;
use App\Http\Controllers\Api\SensorController;
use App\Http\Controllers\Api\SystemApiController;

Route::post('/readings', [ElectricalReadingController::class, 'store']);

Route::get('/readings/latest', [ElectricalReadingController::class, 'latest']);

Route::get('/readings/history', [ElectricalReadingController::class, 'history']);

// Endpoint untuk diakses oleh ESP32 (POST)
Route::post('/sensor-data', [SensorController::class, 'store']);

Route::get('/predict', [PredictionController::class, 'predict']);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Ringkasan status untuk n8n AI & Polling Dashboard
Route::get('/system/status-summary', [SystemApiController::class, 'getStatusSummary']);

// Kontrol perangkat dari tombol Web atau n8n Action
Route::post('/device/control', [SystemApiController::class, 'controlDevice']);

// Proxy Resmi Jarvis ke n8n (Bebas CORS 100%)
Route::post('/jarvis/chat', function (Request $request) {
    $n8nUrl = env('N8N_WEBHOOK_URL', 'https://n8n-production-2bb810a0.up.railway.app/webhook/7834bade-954c-48c6-a3b6-3ada75907848');

    try {
        $response = \Illuminate\Support\Facades\Http::timeout(30)
            ->post($n8nUrl, $request->all());

        return response($response->body(), $response->status())
            ->header('Content-Type', 'application/json');
    } catch (\Throwable $e) {
        return response()->json([
            'output' => 'Mohon maaf, terjadi kendala saat menghubungkan ke otak n8n AI: ' . $e->getMessage()
        ], 500);
    }
});