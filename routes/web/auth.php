<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\Course\CourseController;
use App\Http\Controllers\Course\LessonController;
use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\User\PasswordController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Middleware\EnrollmentMiddleware;

use Illuminate\Support\Facades\Route;

/**
 * These routes require the user to be logged in.
 */

Route::middleware('auth')->group(function () {

    /**
     *  Users must authenticate to access these resources.
     */

    // Logout

    Route::post(trans('routes.logout'), [LoginController::class, 'destroy'])
        ->name('logout');

    // User Dashboard

    Route::get('{user}/' . trans('routes.dashboard'), [DashboardController::class, 'index'])
        ->name('user.dashboard');

    // User Profile

    Route::prefix(trans('routes.profile'))->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'edit'])->name('edit');
        Route::patch('/', [ProfileController::class, 'update'])->name('update');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');
    });

    // Password Management

    Route::put(trans('routes.password'), [PasswordController::class, 'update'])
        ->name('password.update');

    // Course Enrollment

    Route::prefix(trans('routes.courses') . '/{course}')->name('course.')->group(function () {
        Route::post(trans('routes.enroll'), [CourseController::class, 'enroll'])->name('enroll');
        Route::delete(trans('routes.unenroll'), [CourseController::class, 'unenroll'])->name('unenroll');
    });

    // Course Player

    Route::middleware(EnrollmentMiddleware::class)->group(function () {
        Route::get(trans('routes.courses') . '/{course}/' . trans('routes.class') . '/{lesson}', [LessonController::class, 'show'])
            ->name('course.lessons');
        Route::get(trans('routes.courses') . '/{course}/' . trans('routes.class') . '/{lesson}/stream', [LessonController::class, 'streamVideo'])
            ->name('course.lessons.stream');
    });

    // Lesson Progress

    Route::post(trans('routes.lessons') . '/{lesson}/' . trans('routes.complete'), [LessonController::class, 'markAsCompleted'])
        ->name('lessons.complete');

    // Certificate Download

    Route::get(trans('routes.certificate') . '/{course}/' . trans('routes.download'), [CertificateController::class, 'download'])
        ->name('certificate.download');

});
