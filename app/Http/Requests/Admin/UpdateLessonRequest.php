<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLessonRequest extends FormRequest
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
                'regex:/^[\p{L}\s\'-,—]+$/u'
            ],
            'thumbnail_path' => [
                'nullable',
                'image',
                'mimes:png,jpeg,jpg,webp',
                'max:2048'
            ],
            'type' => [
                'required',
                'in:text,video'
            ],
            'content_text' => [
                Rule::requiredIf($this->input('type') === 'text')
            ],
            'video_source' => [
                'required_if:type,video',
                'in:upload,url'
            ],
            'content_upload' => [
                Rule::requiredIf(fn () => $this->input('type') === 'video' && $this->input('video_source') === 'upload'),
                'sometimes', // Validates only if the file is uploaded.
                'file',
                'mimes:mp4,mov,avi,wmv',
            ],
            'content_url' => [
                Rule::requiredIf(fn () => $this->input('type') === 'video' && $this->input('video_source') === 'url'),
                'nullable',
                'url',
                'regex:/^(https?:\/\/)?(www\.)?(youtube\.com|youtu\.be|vimeo\.com)\/.+$/'
            ],
        ];
    }

}