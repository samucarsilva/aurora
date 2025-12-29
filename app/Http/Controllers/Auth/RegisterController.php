<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegisterController extends Controller
{

    /**
     * Show the registration form.
     */

    public function create(): View
    {
        return view('auth.register', ['page' => 'register']);
    }

    /**
     * Handle user registration.
     */

    public function store(RegisterRequest $request): RedirectResponse
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'username' => User::generateUniqueUsername($request->email),
            'role' => 'Student',
        ]);

        Auth::login($user);

        return redirect(localizedRoute('user.dashboard', ['user' => $user->username]))
            ->with('success', trans('auth.account-created'));

    }

}