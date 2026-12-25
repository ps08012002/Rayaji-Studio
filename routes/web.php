<?php

use App\Http\Controllers\CompanyProfileController;
use App\Http\Controllers\ConsultationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CompanyProfileController::class, 'index'])->name('home');
Route::get('/portfolio/{slug}', [CompanyProfileController::class, 'showPortfolio'])->name('portfolio.show');
Route::get('/brand/logo/{variant}', [CompanyProfileController::class, 'logo'])->name('brand.logo');
Route::post('/consultations', [ConsultationController::class, 'store'])->name('consultations.store');
