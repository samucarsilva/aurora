<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{

    /**
     * Show the login form.
     */

    public function create(): View
    {
        return view('auth.login', ['page' => 'login']);
    }

    /**
     * Handle login attempt.
     */

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();

        return redirect()->intended(
            localizedRoute('user.dashboard', ['user' => $request->user()->username])
        )->with('success', trans('auth.login-successful'));
    }

    /**
     * Log out the user.
     */

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')
            ->with('success', trans('auth.logout-successful'));
    }

}