<?php

namespace App\Http\Middleware;

use App\Models\Course;

use Illuminate\Http\Request;

use Closure;

use Symfony\Component\HttpFoundation\Response;

class EnrollmentMiddleware
{

    /**
     * Handle an incoming request.
     */

    public function handle(Request $request, Closure $next): Response
    {
        $course = $request->route('course');

        // If for some reason the binding failed or does not exist.

        if (!$course instanceof Course) {
            abort(404);
        }

        if (!$course) {
            abort(404);
        }

        if (!$request->user()->isEnrolledIn($course)) {
            abort(403, trans('messages.unauthorized-access'));
        }

        return $next($request);
    }

}