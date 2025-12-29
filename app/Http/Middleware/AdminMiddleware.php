<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;

use Closure;

use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{

    /**
     * Handle an incoming request.
     */

    public function handle(Request $request, Closure $next): Response
    {
        // Checks if the user is logged in and if his role is admin.

        if ($request->user()?->isAdmin()) {
            return $next($request);
        }

        return redirect('/')->with('error', trans('messages.unauthorized-access'));
    }

}