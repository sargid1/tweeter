<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CreateUserRequest extends FormRequest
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
            'email'    => ['required', 'string', 'email', 'max:45', 'unique:tweetusers,email'],
            'password' => ['required', 'string', 'min:8'],
            'firstname'     => ['required', 'string', 'max:100'],
            'lastname'      => ['required', 'string', 'max:100'],
            'profile'      => ['nullable', 'string', 'max:255'],
            'openid'      => ['nullable', 'string', 'max:255'],
            'userid'      => ['nullable', 'int'],
        ];
    }

    /**
     * Optional: Custom error messages.
     */
    public function messages(): array
    {
        return [
            'email.unique'    => 'This email is already registered. Please log in with your password or Continue with Google/Facebook',
            'email.required'    => 'Email is required.',
            'email.email'    => 'Please enter a valid email address.',
            'password.required'    => 'Password is required.',
            'firstname.required'    => 'First name is required.',
            'firstname.max'    => 'First name must not exceed 100 characters.',
            'lastname.required'    => 'Last name is required.',
            'lastname.max'    => 'Last name must not exceed 100 characters.',
        ];
    }
}
