<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\HealthController;

// API routes for document search

Route::middleware('api')->group(function () {
    Route::get('/health', [HealthController::class, 'check']);

    // docs endpoints
    Route::post('/documents', [DocumentController::class, 'store']);
    Route::get('/search', [DocumentController::class, 'search']);
});
