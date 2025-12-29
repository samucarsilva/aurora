<?php

use App\Http\Controllers\Admin\AuroraController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\LessonController as AdminLessonController;
use App\Http\Controllers\Admin\UserController as AdminUserController;

use Illuminate\Support\Facades\Route;

/**
 * These routes require authentication and admin privileges.
 */

Route::middleware(['auth', 'admin'])->prefix('aurora')->name('admin.')->group(function () {

    /**
     * Regular users cannot access these resources.
     */

    // Admin Dashboard

    Route::get(trans('routes.dashboard'), [AdminDashboardController::class, 'index'])
        ->name('dashboard');

    // Aurora Management

    Route::prefix(trans('routes.settings'))->name('aurora.')->group(function () {

        // Edit

        Route::get('/', [AuroraController::class, 'edit'])
            ->name('edit');
        
        // Update

        Route::patch('/', [AuroraController::class, 'update'])
            ->name('update');

    });

    // Course Management

    Route::prefix(trans('routes.courses'))->name('courses.')->group(function () {

        // List

        Route::get('/', [AdminCourseController::class, 'index'])
            ->name('index');

        // Create

        Route::get(trans('routes.create'), [AdminCourseController::class, 'create'])
            ->name('create');

        // Store

        Route::post('/', [AdminCourseController::class, 'store'])
            ->name('store');

        // Edit

        Route::get('{course}/' . trans('routes.edit'), [AdminCourseController::class, 'edit'])
            ->name('edit');

        // Show

        Route::get('{course}', [AdminCourseController::class, 'show'])
            ->name('show');

        // Update

        Route::put('{course}', [AdminCourseController::class, 'update'])
            ->name('update');

        // Delete

        Route::delete('{course}', [AdminCourseController::class, 'destroy'])
            ->name('destroy');

    });

    // Lesson Management

    Route::prefix(trans('routes.courses') . '/{course}/' . trans('routes.lessons'))->name('lessons.')->group(function () {

        // List

        Route::get('/', [AdminLessonController::class, 'index'])
            ->name('index');

        // Create

        Route::get(trans('routes.create'), [AdminLessonController::class, 'create'])
            ->name('create');

        // Store

        Route::post('/', [AdminLessonController::class, 'store'])
            ->name('store');

        // Edit

        Route::get('{lesson}/' . trans('routes.edit'), [AdminLessonController::class, 'edit'])
            ->name('edit');

        // Update

        Route::put('{lesson}', [AdminLessonController::class, 'update'])
            ->name('update');

        // Reorder

        Route::post('reorder', [AdminLessonController::class, 'reorder'])
            ->name('reorder');

        // Delete

        Route::delete('{lesson}', [AdminLessonController::class, 'destroy'])
            ->name('destroy');

    });

    // User Management

    Route::prefix(trans('routes.users'))->name('users.')->group(function () {

        // List

        Route::get('/', [AdminUserController::class, 'index'])
            ->name('index');

        // Role

        Route::patch('{user}/updateRole', [AdminUserController::class, 'updateRole'])
            ->name('updateRole');

        // Ban

        Route::patch('{user}/toggleBan', [AdminUserController::class, 'toggleBan'])
            ->name('toggleBan');

    });

});
