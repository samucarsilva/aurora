<?php

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;

use Illuminate\Support\Facades\Route;

/**
 * These routes are only accessible to users who are NOT logged in.
 */

Route::middleware('guest')->group(function () {

    /**
     * Authenticated users will be redirected to the home page.
     */

    // Register

    Route::get(trans('routes.register'), [RegisterController::class, 'create'])
        ->name('register.create');

    Route::post(trans('routes.register'), [RegisterController::class, 'store'])
        ->name('register.store');

    // Login

    Route::get(trans('routes.login'), [LoginController::class, 'create'])
        ->name('login.create');

    Route::post(trans('routes.login'), [LoginController::class, 'store'])
        ->name('login.store');

    // Forgot

    Route::get(trans('routes.forgot-password'), [ForgotPasswordController::class, 'create'])
        ->name('password.request');

    Route::post(trans('routes.forgot-password'), [ForgotPasswordController::class, 'store'])
        ->name('password.email')
        ->middleware('throttle:3,1');

    // Reset

    Route::get(trans('routes.reset-password') . '/{token}', [ResetPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post(trans('routes.reset-password'), [ResetPasswordController::class, 'store'])
        ->name('password.store');

});
