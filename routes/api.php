<?php

use App\Http\Controllers\Api\AgentPropertyController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\FavoriteController;
use App\Http\Controllers\Api\FinancialInstitutionController;
use App\Http\Controllers\Api\FinancingApplicationController;
use App\Http\Controllers\Api\PartnerController;
use App\Http\Controllers\Api\PropertyController;
use App\Http\Middleware\SetApiLocale;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware(SetApiLocale::class)->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:6,1');
        Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');
        Route::middleware('auth:sanctum')->group(function () {
            Route::get('/me', [AuthController::class, 'me']);
            Route::patch('/language', [AuthController::class, 'updateLanguage']);
            Route::post('/logout', [AuthController::class, 'logout']);
        });
    });

    Route::get('/properties', [PropertyController::class, 'index']);
    Route::get('/properties/{property}', [PropertyController::class, 'show']);
    Route::get('/partners', [PartnerController::class, 'index']);
    Route::get('/partners/{partner}', [PartnerController::class, 'show']);
    Route::get('/financial-institutions', [FinancialInstitutionController::class, 'index']);
    Route::get('/financial-institutions/{financialInstitution}', [FinancialInstitutionController::class, 'show']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/favorites', [FavoriteController::class, 'index']);
        Route::post('/favorites', [FavoriteController::class, 'store']);
        Route::delete('/favorites/{property}', [FavoriteController::class, 'destroy']);

        Route::get('/financing-applications', [FinancingApplicationController::class, 'index']);
        Route::post('/financing-applications', [FinancingApplicationController::class, 'store']);
        Route::get('/financing-applications/{financingApplication}', [FinancingApplicationController::class, 'show']);

        Route::get('/agent/properties', [AgentPropertyController::class, 'index']);
        Route::post('/agent/properties', [AgentPropertyController::class, 'store']);
        Route::put('/agent/properties/{property}', [AgentPropertyController::class, 'update']);
        Route::patch('/agent/properties/{property}', [AgentPropertyController::class, 'update']);
        Route::delete('/agent/properties/{property}', [AgentPropertyController::class, 'destroy']);
    });
});
