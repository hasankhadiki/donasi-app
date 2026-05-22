<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CampaignController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\DonationController;
use App\Http\Controllers\Api\DonationReportController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\PublicDonationController;
use App\Http\Controllers\Api\SettingController;
use Illuminate\Support\Facades\Route;

Route::middleware('api.key')->group(function () {
    
    Route::prefix('auth')->group(function () {
        Route::post('/register', [AuthController::class, 'register']);
        Route::post('/login', [AuthController::class, 'login']);
    
        Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
        Route::post('/reset-password', [AuthController::class, 'resetPassword']);
        
        Route::middleware('auth:sanctum')->group(function () {
            Route::post('/refresh', [AuthController::class, 'refresh']);
            Route::post('/logout', [AuthController::class, 'logout']);
            Route::get('/me', [AuthController::class, 'me']);
    
            Route::put('/update-profile', [AuthController::class, 'updateProfile']);
            Route::put('/update-password', [AuthController::class, 'updatePassword']);
        });
    });
    
    Route::prefix('campaigns')->group(function () {
    
        Route::get('/', [CampaignController::class, 'index']);
        Route::get('/urgent', [CampaignController::class, 'urgent']);
        Route::get('/{slug}', [CampaignController::class, 'show']);
    
        Route::get('/{slug}/donations', [CampaignController::class, 'donations']);
    
        Route::get('/{slug}/reports', [DonationReportController::class, 'list']);
    });

    // categories
    Route::get('/categories', [CategoryController::class, 'index']);

    Route::prefix('donations')->group(function () {
        
        // 🔓 PUBLIC (Guest)
        Route::post('/guest', [PublicDonationController::class, 'store']);
    
        // 🔐 AUTH USER
        Route::middleware('auth:sanctum')->group(function () {
            Route::post('/', [DonationController::class, 'store']);
            Route::get('/my', [DonationController::class, 'myDonations']);
        });
    
        // list doa"
        Route::get('/prayers/list', [DonationController::class, 'prayers']);

        // detail
        Route::get('/{id}', [DonationController::class, 'show']);
        
        //uploadProof
        Route::post('/{id}/upload-proof', [DonationController::class, 'uploadProof']);
    
    });
    
    Route::prefix('reports')->group(function () {
        Route::get('/', [DonationReportController::class, 'index']);
        Route::get('/{id}', [DonationReportController::class, 'show']);
    });
    
    // setting
    Route::get('/settings', [SettingController::class, 'index']);
    
    // berita
    Route::prefix('news')->group(function () {
        Route::get('/', [PostController::class, 'index']);
        Route::get('/{slug}', [PostController::class, 'show']);
    });

});

// WEBHOOK
// POST   /api/midtrans/webhook
Route::post('/midtrans/webhook', [DonationController::class, 'midtransWebhook']);