<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{

    /**
     * Determine if the user is authorized to make this request.
     */

    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */

    public function rules(): array
    {
        return [
            'email' => [
                'required',
                'string',
                'email:rfc,dns'
            ],
            'password' => [
                'required',
                'string'
            ],
        ];
    }

    /**
     * Get custom messages for validation errors.
     */

    public function messages(): array
    {
        return trans('validation-messages.login');
    }

    /**
     * Attempt to authenticate the request's credentials.
     */

    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited(); // Check for excessive retries.

        // Attempt to authenticate the user.

        if (!Auth::attempt($this->only('email', 'password'), $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey()); // Logs a failed attempt.

            throw ValidationException::withMessages([
                'email' => trans('auth.failed'), // Laravel's default error message for login failure.
            ]);
        }

        // Gets the user who was just authenticated.

        $user = Auth::user();

        // Check if he is banned.

        if ($user->isBanned()) {

            // If it is, it immediately logs you out.

            Auth::logout();

            // Throws a validation exception with a specific error message.

            throw ValidationException::withMessages([
                'email' => trans('auth.banned'), // Using a custom message.
            ]);

        }

        RateLimiter::clear($this->throttleKey()); // Clear the attempt counter after success.
    }

    /**
     * Ensure the login request is not rate limited.
     */

    public function ensureIsNotRateLimited(): void
    {
        // Prevents brute force attacks by limiting the number of login attempts.

        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) { // Five attempts in one minute.
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */

    public function throttleKey(): string
    {
        // Creates a unique key for controlling attempts.

        return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }

}