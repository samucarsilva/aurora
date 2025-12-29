<?php

use Illuminate\Support\Facades\Route;

/**
 *
 * This file serves as the entry point for all web routes.
 * Routes are organized in separate files for better maintainability.
 *
 * Supported locales:
 *
 * Default — English;
 * Brazilian Portuguese
 *
 */

// English Routes

Route::group([], function () {
    require __DIR__ . '/web/admin.php';
    require __DIR__ . '/web/auth.php';
    require __DIR__ . '/web/guest.php';
    require __DIR__ . '/web/public.php';
});

// Portuguese Routes

Route::group([
    'prefix' => 'pt-br',
    'as' => 'pt.',
    'middleware' => 'locale:pt_BR'
], function () {
    require __DIR__ . '/web/admin.php';
    require __DIR__ . '/web/auth.php';
    require __DIR__ . '/web/guest.php';
    require __DIR__ . '/web/public.php';
});
