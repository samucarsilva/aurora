<?php

namespace App\Http\Requests\User;

use App\Rules\ReservedUsername;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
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
            'name' => [
                'required',
                'string',
                'min:3',
                'max:255',
                'regex:/^[\p{L}\s\'-]+$/u'
            ],
            'username' => [
                'required',
                'string',
                'min:3',
                'max:255',
                'regex:/^[a-zA-Z0-9._-]+$/',
                'regex:/^(?!.*[._-]{2})/',
                Rule::unique('users')->ignore($this->user()->id),
                new ReservedUsername(),
            ],
            'email' => [
                'required',
                'string',
                'email:rfc,dns',
                'max:255',
                Rule::unique('users')->ignore($this->user()->id)
            ],
            'profile_picture_path' => [
                'nullable',
                'mimes:png,jpeg,jpg,webp',
                'max:2048',
                'dimensions:min_width=120,min_height=120,
                            max_width=2048,max_height=2048',
            ],
        ];
    }

}