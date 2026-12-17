<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CreateTweetRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Allow all users to make this request. Adjust as needed for your application.
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'post_id'      => ['nullable'],
            'post_text'    => ['required', 'string', 'max:255'],
            'post_image'   => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status'       => ['nullable', 'int'],
            'remove_image' => ['nullable', 'int'],
        ];
    }

    /**
     * Optional: Custom error messages.
     */
    public function messages(): array
    {
        return [
            'post_text.required' => 'Tweet content is required.',
            'post_text.max'      => 'Tweet content must not exceed 255 characters.',
            'post_image.max'     => 'Post image path must not exceed 255 characters.',
        ];
    }
}
