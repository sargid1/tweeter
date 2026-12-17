<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CreateCommentRequest extends FormRequest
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
            'comment_id'   => ['nullable', 'integer'],
            'user_id'      => ['nullable'],
            'post_id'      => ['nullable'],
            'comment_text' => ['required', 'string', 'max:255'],
        ];
    }

    /**
     * Optional: Custom error messages.
     */
    public function messages(): array
    {
        return [
            'comment_text.required' => 'Comment content is required.',
            'comment_text.max'      => 'Comment content must not exceed 255 characters.',
        ];
    }
}
