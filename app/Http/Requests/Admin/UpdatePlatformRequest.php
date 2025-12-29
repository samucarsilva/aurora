<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePlatformRequest extends FormRequest
{

    /**
     * Determine if the user is authorized to make this request.
     */

    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     */

    public function rules(): array
    {
        return [
            'site_name' => [
                'required',
                'string',
                'min:3',
                'max:255',
                'regex:/^[\p{L}\s\'-]+$/u'
            ],
            'logo' => [
                'nullable',
                'image',
                'mimes:png,jpeg,jpg,svg',
                'max:2048',
                'dimensions:min_width=240,min_height=240'
            ],
        ];
    }

}