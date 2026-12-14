<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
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
            'firstname'              => ['required', 'string', 'max:100'],
            'lastname'               => ['required', 'string', 'max:100'],
            'profile'                => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove-profile-picture' => ['nullable', 'int'],
        ];
    }

    /**
     * Optional: Custom error messages.
     */
    public function messages(): array
    {
        return [
            'firstname.required' => 'First name is required.',
            'firstname.max'      => 'First name must not exceed 100 characters.',
            'lastname.required'  => 'Last name is required.',
            'lastname.max'       => 'Last name must not exceed 100 characters.',
        ];
    }
}

