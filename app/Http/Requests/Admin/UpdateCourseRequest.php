<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCourseRequest extends FormRequest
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
            'title' => [
                'required',
                'string',
                'max:255',
                'regex:/^[\p{L}\s\'-,—]+$/u',
                Rule::unique('courses', 'title')->ignore($this->course->id)
            ],
            'slug' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('courses', 'slug')->ignore($this->course->id),
            ],
            'description' => [
                'nullable',
                'string'
            ],
            'thumbnail_path' => [
                'nullable',
                'image',
                'mimes:png,jpeg,jpg,webp',
                'max:2048'
            ],
            'is_published' => [
                'sometimes',
                'boolean'
            ],
        ];
    }

}