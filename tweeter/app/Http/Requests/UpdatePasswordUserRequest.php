<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePasswordUserRequest extends FormRequest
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
            'current_password'          => ['required', 'string', 'max:100', 'current_password'],
            'new_password'              => ['required', 'string', 'max:100'],
            'new_password_confirmation' => ['required', 'string', 'max:100'],
        ];
    }

    /**
     * Optional: Custom error messages.
     */
    public function messages(): array
    {
        return [
            'current_password.required'          => 'Current password is required.',
            'current_password.max'               => 'Current password must not exceed 100 characters.',
            'new_password.required'              => 'New password is required.',
            'new_password.max'                   => 'New password must not exceed 100 characters.',
            'new_password_confirmation.required' => 'Confirm password is required.',
            'new_password_confirmation.max'      => 'Confirm password must not exceed 100 characters.',
        ];
    }
}

