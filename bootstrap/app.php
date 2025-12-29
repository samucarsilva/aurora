<?php

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\SetLocaleMiddleware;

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Auth;

return Application::configure(basePath: dirname(__DIR__))

    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up'
    )

    ->withMiddleware(function (Middleware $middleware): void {

        $middleware->alias([
            'admin' => AdminMiddleware::class,
            'locale' => SetLocaleMiddleware::class
        ]);


        // Defines where authenticated users should be redirected when they try to access guest routes.

        $middleware->redirectUsersTo(function () {
            return localizedRoute('user.dashboard', ['user' => Auth::user()]);
        });


        // Defines where guests should be redirected when they try to access auth users routes.

        $middleware->redirectGuestsTo(function () {
            return localizedRoute('login.create');
        });


    })

    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();