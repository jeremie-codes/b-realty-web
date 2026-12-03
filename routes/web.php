<?php

use App\Http\Controllers\Web\AccountController;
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
        Route::post('/logout', [WebAuthController::class, 'logout'])->middleware('auth')->name('logout');
        Route::get('/properties', [PropertyController::class, 'index'])->name('properties.index');
        Route::get('/properties/{property}', [PropertyController::class, 'show'])->name('properties.show');
        Route::get('/partners', [PartnerController::class, 'index'])->name('partners.index');
        Route::get('/services', [PartnerController::class, 'services'])->name('services.index');
        Route::get('/financing', [FinancingApplicationController::class, 'index'])->name('financing.index');
        Route::post('/financing', [FinancingApplicationController::class, 'store'])->middleware('auth')->name('financing.store');

        Route::middleware('auth')->prefix('account')->name('account.')->group(function (): void {
            Route::get('/', [AccountController::class, 'index'])->name('index');
            Route::get('/favorites', [AccountController::class, 'favorites'])->name('favorites');
            Route::post('/favorites/{property}', [AccountController::class, 'addFavorite'])->name('favorites.store');
            Route::delete('/favorites/{property}', [AccountController::class, 'removeFavorite'])->name('favorites.destroy');
            Route::get('/profile', [AccountController::class, 'profile'])->name('profile');
            Route::put('/profile', [AccountController::class, 'updateProfile'])->name('profile.update');
            Route::put('/password', [AccountController::class, 'updatePassword'])->name('password.update');
        });
    });