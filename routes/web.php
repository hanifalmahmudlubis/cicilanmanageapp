<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\InstallmentController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [InstallmentController::class, 'index'])->name('installments.index');
    Route::resource('installments', InstallmentController::class)->except('index');

    Route::post('/installments/{installment}/payments', [PaymentController::class, 'store'])->name('payments.store');
    Route::delete('/installments/{installment}/payments/{payment}', [PaymentController::class, 'destroy'])->name('payments.destroy');
    Route::get('/installments/{installment}/payments/{payment}/proof', [PaymentController::class, 'proof'])->name('payments.proof');

    Route::get('/installments/{installment}/export/excel', [ExportController::class, 'excel'])->name('installments.excel');
    Route::get('/installments/{installment}/export/pdf', [ExportController::class, 'pdf'])->name('installments.pdf');
});
