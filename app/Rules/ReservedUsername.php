<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ReservedUsername implements ValidationRule
{

    /**
     * Run the validation rule.
     */

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (in_array(strtolower($value), config('restrictions.reserved.usernames'), true)) {
            $fail(trans('validation.custom.username.reserved'));
        }
    }

}