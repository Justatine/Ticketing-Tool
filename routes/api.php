<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\TicketApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes (Prefix: api/v1)
|--------------------------------------------------------------------------
*/

// Public routes with strict rate limiting
Route::prefix('auth')->middleware('throttle:auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

// Protected routes (requires authentication)
Route::middleware('auth:sanctum')->group(function () {
    // Auth routes
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
    });

    Route::apiResource('tickets', TicketApiController::class);

    // Additional ticket routes
    Route::post('tickets/{id}/restore', [TicketApiController::class, 'restore']);
});

// Public routes
Route::prefix('public/tickets')->group(function(){
    Route::post('/create', [TicketApiController::class, 'store']);
});
