<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProviderController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\InstanceController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {
    
    // Auth Routes
    Route::prefix('auth')->group(function () {
        Route::post('login', [AuthController::class, 'login']);
        Route::post('register', [AuthController::class, 'register']);
        
        Route::middleware('auth:sanctum')->group(function () {
            Route::post('logout', [AuthController::class, 'logout']);
            Route::get('me', [AuthController::class, 'me']);
        });
    });

    // Public Routes
    Route::prefix('public')->group(function () {
        Route::get('ping', function () {
            return response()->json(['message' => 'pong']);
        });
        Route::get('health', function () {
            return response()->json(['status' => 'ok']);
        });
    });

    // Protected Routes
    Route::middleware('auth:sanctum')->group(function () {
        
        // User Routes
        Route::apiResource('users', UserController::class);
        
        // Provider Routes
        Route::apiResource('providers', ProviderController::class);
        
        // Instance Routes (Nested under Provider)
        Route::prefix('providers/{provider}')->group(function () {
            Route::get('instances', [InstanceController::class, 'index']);
            Route::post('instances', [InstanceController::class, 'store']);
            Route::get('instances/{name}', [InstanceController::class, 'show']);
            Route::post('instances/{name}/start', [InstanceController::class, 'start']);
            Route::post('instances/{name}/stop', [InstanceController::class, 'stop']);
            Route::delete('instances/{name}', [InstanceController::class, 'destroy']);
            
            Route::get('images', [InstanceController::class, 'images']);
        });
        
        // Config Routes
        Route::prefix('config')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\ConfigController::class, 'index']);
        });

        // Admin Routes
        Route::prefix('admin')->middleware(\App\Http\Middleware\CheckAdmin::class)->group(function () {
            Route::get('dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index']);
            
            // Config
            Route::get('config', [\App\Http\Controllers\Admin\ConfigController::class, 'index']);
            Route::put('config', [\App\Http\Controllers\Admin\ConfigController::class, 'update']);

            // Announcements
            Route::apiResource('announcements', \App\Http\Controllers\Admin\AnnouncementController::class);

            // Invite Codes
            Route::get('invite-codes', [\App\Http\Controllers\Admin\InviteCodeController::class, 'index']);
            Route::post('invite-codes/generate', [\App\Http\Controllers\Admin\InviteCodeController::class, 'generate']);
            Route::delete('invite-codes/{id}', [\App\Http\Controllers\Admin\InviteCodeController::class, 'destroy']);
        });
    });
});
