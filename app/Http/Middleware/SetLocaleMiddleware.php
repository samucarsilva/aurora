<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;

use Closure;

use Symfony\Component\HttpFoundation\Response;

class SetLocaleMiddleware
{

    /**
     * Handle an incoming request.
     */

    public function handle(Request $request, Closure $next, string $locale = 'en'): Response
    {
        // Checking if the locale is supported.
        
        $supportedLocales = ['en', 'pt_BR'];
        
        if (in_array($locale, $supportedLocales)) {
            app()->setLocale($locale);
        }

        return $next($request);
    }

}