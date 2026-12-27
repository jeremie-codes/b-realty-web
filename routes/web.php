<?php

use App\Http\Controllers\Web\AccountController;
use App\Http\Controllers\Web\AssistantController;
use App\Http\Controllers\Web\AccountPropertyController;
use App\Http\Controllers\Web\AgentRepresentationController;
use App\Http\Controllers\Web\FinancingApplicationController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\PartnerController;
use App\Http\Controllers\Web\PropertyController;
use App\Http\Controllers\Web\WebAuthController;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('home', ['locale' => App::getLocale()]));

Route::prefix('{locale}')
    ->where(['locale' => 'fr|en'])
    ->middleware('locale')
    ->group(function (): void {
        Route::get('/', [HomeController::class, 'index'])->name('home');
        Route::get('/login', [WebAuthController::class, 'show'])->name('login');
        Route::post('/login', [WebAuthController::class, 'login'])->name('login.store');
        Route::get('/register', [WebAuthController::class, 'showRegistration'])->middleware('guest')->name('register');
        Route::get('/register/agents', [WebAuthController::class, 'searchAgents'])->middleware('throttle:30,1')->name('register.agents.search');
        Route::post('/register', [WebAuthController::class, 'register'])->middleware(['guest', 'throttle:5,1'])->name('register.store');
        Route::get('/privacy', [WebAuthController::class, 'privacy'])->name('privacy');
        Route::post('/logout', [WebAuthController::class, 'logout'])->middleware('auth')->name('logout');
        Route::get('/properties', [PropertyController::class, 'index'])->name('properties.index');
        Route::get('/properties/{property}', [PropertyController::class, 'show'])->name('properties.show');
        Route::post('/properties/{property}/contacts', [PropertyController::class, 'requestInformation'])
            ->name('properties.contacts.store');
        Route::post('/properties/{property}/viewing-requests', [PropertyController::class, 'requestViewing'])
            ->middleware('auth')->name('properties.viewing-requests.store');
        Route::get('/partners', [PartnerController::class, 'index'])->name('partners.index');
        Route::get('/services', [PartnerController::class, 'services'])->name('services.index');
        Route::get('/financing', [FinancingApplicationController::class, 'index'])->name('financing.index');
        Route::view('/about', 'about.index')->name('about.index');
        Route::post('/assistant/message', [AssistantController::class, 'reply'])->middleware('throttle:20,1')->name('assistant.message');
        Route::post('/financing', [FinancingApplicationController::class, 'store'])->middleware('auth')->name('financing.store');

        Route::middleware('auth')->prefix('account')->name('account.')->group(function (): void {
            Route::get('/', [AccountController::class, 'index'])->name('index');
            Route::get('/agent-representation', [AgentRepresentationController::class, 'index'])->name('agent-representation.index');
            Route::post('/agent-representation/{representationRequest}/respond', [AgentRepresentationController::class, 'respond'])->name('agent-representation.respond');
            Route::get('/properties', [AccountPropertyController::class, 'index'])->name('properties.index');
            Route::get('/properties/create', [AccountPropertyController::class, 'create'])->name('properties.create');
            Route::post('/properties', [AccountPropertyController::class, 'store'])->name('properties.store');
            Route::get('/properties/{property}/edit', [AccountPropertyController::class, 'edit'])->name('properties.edit');
            Route::put('/properties/{property}', [AccountPropertyController::class, 'update'])->name('properties.update');
            Route::delete('/properties/{property}/images/{media}', [AccountPropertyController::class, 'destroyImage'])->name('properties.images.destroy');
            Route::delete('/properties/{property}', [AccountPropertyController::class, 'destroy'])->name('properties.destroy');
            Route::get('/viewing-requests', [AccountController::class, 'viewingRequests'])->name('viewing-requests.index');
            Route::get('/viewing-requests/{viewingRequest}', [AccountController::class, 'viewingRequest'])->name('viewing-requests.show');
            Route::get('/favorites', [AccountController::class, 'favorites'])->name('favorites');
            Route::post('/favorites/{property}', [AccountController::class, 'addFavorite'])->name('favorites.store');
            Route::delete('/favorites/{property}', [AccountController::class, 'removeFavorite'])->name('favorites.destroy');
            Route::get('/profile', [AccountController::class, 'profile'])->name('profile');
            Route::put('/profile', [AccountController::class, 'updateProfile'])->name('profile.update');
            Route::put('/password', [AccountController::class, 'updatePassword'])->name('password.update');
        });
    });
