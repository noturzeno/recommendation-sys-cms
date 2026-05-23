<?php

namespace App\Http\Requests\Admin\Users;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * Admin access is always authorized.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     * All fields are optional for updates except email uniqueness.
     */
    public function rules(): array
    {
        $userId = $this->route('user') ?? $this->route('id');

        return [
            // Basic user information - optional for updates
            'name' => 'sometimes|required|string|max:255',
            'username' => ['nullable', 'string', 'max:255', 'regex:/^[a-z0-9_-]+$/', Rule::unique('users')->ignore($userId)],
            'email' => ['sometimes', 'required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($userId)],
            'password' => 'nullable|string|min:8|confirmed',

            // User role - optional for updates
            'role' => 'sometimes|required|in:admin,vendor,customer',

            // Account status
            'is_blacklisted' => 'nullable|boolean',

            // Optional profile information
            'dob' => 'nullable|date|before:today',

            // Contact information
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',

            // Vendor-specific fields
            'company_name' => 'nullable|string|max:255',
            'company_address' => 'nullable|string|max:500',
            'business_license' => 'nullable|string|max:255',
            'tax_id' => 'nullable|string|max:255',
            'bank_account_name' => 'nullable|string|max:255',
            'bank_account_number' => 'nullable|string|max:255',
            'bank_name' => 'nullable|string|max:255',
            'vendor_approval_status' => 'nullable|in:pending,approved,rejected',

            // Customer-specific fields
            'date_of_birth' => 'nullable|date|before:today',
            'gender' => 'nullable|in:male,female,other',

            // Status field
            'status' => 'sometimes|required|in:active,inactive,suspended',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'email.unique' => 'This email address is already taken by another user.',
            'username.unique' => 'This username is already taken.',
            'username.regex' => 'Username can only contain lowercase letters, numbers, hyphens, and underscores.',
            'password.confirmed' => 'Password confirmation does not match.',
            'dob.before' => 'Date of birth must be in the past.',
            'date_of_birth.before' => 'Date of birth must be in the past.',
        ];
    }
}
