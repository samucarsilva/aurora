<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\Course\CourseController;
use App\Http\Controllers\Home\HomeController;

use Illuminate\Support\Facades\Route;

/**
 * These routes are accessible to all users
 */

// Home Page

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

// About

Route::get(trans('routes.about'), AboutController::class)
    ->name('about');

// Courses

Route::prefix(trans('routes.courses'))->name('courses.')->group(function () {

    // List

    Route::get('/', [CourseController::class, 'index'])
        ->name('index');

    // Show

    Route::get('{course}', [CourseController::class, 'show'])
        ->name('show');

});

// Verify

Route::prefix(trans('routes.verify-certificate'))->name('certificate.')->group(function () {
    Route::get('/', [CertificateController::class, 'show'])->name('show');
    Route::post('/', [CertificateController::class, 'verify'])->name('verify');
});
