<?php

use App\Http\Controllers\pembagianHarianCOntroller;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CalculatorController;
use App\Http\Controllers\DashboardController;

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/dashboard', [DashboardController::class, 'showDashboard'])->name('dashboard');

Route::get('/calculator', [CalculatorController::class, 'showCalculator'])->name('calculator');
Route::post('/calculator', [CalculatorController::class, 'calculate'])->name('calculator.calculate');

Route::get('/pembagianHarian', [pembagianHarianCOntroller::class, 'mbak'])->name('calculator');
Route::post('/pembagianHarian', [pembagianHarianCOntroller::class, 'mbak_setor'])->name('calculator.calculate');