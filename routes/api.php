<?php

use App\Http\Controllers\Api\AgentPropertyController;
use App\Http\Controllers\Api\AgentRepresentationController;
use App\Http\Controllers\Api\AccountController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\FavoriteController;
use App\Http\Controllers\Api\FinancingApplicationController;
use App\Http\Controllers\Api\PartnerController;
use App\Http\Controllers\Api\PropertyController;
use App\Http\Controllers\Api\PropertyViewingRequestController;
use Illuminate\Support\Facades\Route;

Route::prefix('{locale}')
    ->where(['locale' => 'fr|en'])
    ->middleware('locale')
    ->group(function (): void {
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

        Route::middleware('auth:sanctum')->group(function () {
            Route::get('/account', [AccountController::class, 'show']);
            Route::get('/account/profile', [AccountController::class, 'profile']);
            Route::put('/account/profile', [AccountController::class, 'updateProfile']);
            Route::put('/account/password', [AccountController::class, 'updatePassword']);
            Route::get('/account/agent-representation', [AgentRepresentationController::class, 'index']);
            Route::post('/account/agent-representation/{representationRequest}/respond', [AgentRepresentationController::class, 'respond']);

            Route::get('/favorites', [FavoriteController::class, 'index']);
            Route::post('/favorites', [FavoriteController::class, 'store']);
            Route::delete('/favorites/{property}', [FavoriteController::class, 'destroy']);

            Route::get('/financing-applications', [FinancingApplicationController::class, 'index']);
            Route::post('/financing-applications', [FinancingApplicationController::class, 'store']);
            Route::get('/financing-applications/{financingApplication}', [FinancingApplicationController::class, 'show']);

            Route::get('/viewing-requests', [PropertyViewingRequestController::class, 'clientIndex']);
            Route::get('/viewing-requests/{propertyViewingRequest}', [PropertyViewingRequestController::class, 'show']);
            Route::post('/properties/{property}/viewing-requests', [PropertyViewingRequestController::class, 'store']);
            Route::patch('/viewing-requests/{propertyViewingRequest}/cancel', [PropertyViewingRequestController::class, 'cancel']);
            Route::get('/agent/viewing-requests', [PropertyViewingRequestController::class, 'agentIndex']);
            Route::patch('/agent/viewing-requests/{propertyViewingRequest}', [PropertyViewingRequestController::class, 'updateStatus']);

            Route::get('/agent/properties', [AgentPropertyController::class, 'index']);
            Route::get('/agent/property-options', [AgentPropertyController::class, 'options']);
            Route::get('/agent/properties/{property}', [AgentPropertyController::class, 'show']);
            Route::post('/agent/properties', [AgentPropertyController::class, 'store']);
            Route::put('/agent/properties/{property}', [AgentPropertyController::class, 'update']);
            Route::patch('/agent/properties/{property}', [AgentPropertyController::class, 'update']);
            Route::delete('/agent/properties/{property}', [AgentPropertyController::class, 'destroy']);
            Route::delete('/agent/properties/{property}/images/{media}', [AgentPropertyController::class, 'destroyImage']);
        });
    });
