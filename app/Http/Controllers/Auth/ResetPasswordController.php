<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ResetPasswordRequest;

use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class ResetPasswordController extends Controller
{

    /**
     * Show the password reset form.
     */

    public function create(Request $request): View
    {
        $token = $request->route('token');
        $email = $request->query('email');

        if (!$token) {
            abort(404, trans('auth.token-not-provided'));
        }

        return view('auth.reset', [
            'token' => $token,
            'email' => $email,
            'page' => 'reset',
        ]);
    }

    /**
     * Reset the user's password.
     */

    public function store(ResetPasswordRequest $request): RedirectResponse
    {
        $status = Password::broker()->reset(

            $request->validated(),

            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->save();

                event(new PasswordReset($user));
            }

        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect(localizedRoute('login.create'))
                ->with('status', trans('auth.password-reset-success'));
        }

        return back()
            ->withErrors(['email' => trans($status)])
            ->withInput();
    }

}