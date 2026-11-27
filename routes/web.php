<?php

use App\Http\Controllers\Web\FinancingApplicationController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\PartnerController;
use App\Http\Controllers\Web\PropertyController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/properties', [PropertyController::class, 'index'])->name('properties.index');
Route::get('/properties/{property}', [PropertyController::class, 'show'])->name('properties.show');
Route::get('/partners', [PartnerController::class, 'index'])->name('partners.index');
Route::get('/financing/apply', [FinancingApplicationController::class, 'create'])->name('financing.create');
