<?php

use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::middleware('guest')->group(function () {
    Volt::route('login', 'auth.login')
        ->name('login');

    // throttle:register — 10 attempts/hour/IP (bot account farming defence)
    Volt::route('register', 'auth.register')
        ->middleware('throttle:register')
        ->name('register');

    // throttle:forgot-password — 3 attempts/minute/IP (email quota abuse defence)
    Volt::route('forgot-password', 'auth.forgot-password')
        ->middleware('throttle:forgot-password')
        ->name('password.request');

    // throttle:reset-password — 5 attempts/minute/IP (reset token brute-force defence)
    Volt::route('reset-password/{token}', 'auth.reset-password')
        ->middleware('throttle:reset-password')
        ->name('password.reset');

});

Route::middleware('auth')->group(function () {
    Volt::route('verify-email', 'auth.verify-email')
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Volt::route('confirm-password', 'auth.confirm-password')
        ->name('password.confirm');
});

Route::post('logout', App\Livewire\Actions\Logout::class)
    ->name('logout');
