<?php

namespace App\Http\Requests\Admin\Customers;

use Illuminate\Foundation\Http\FormRequest;

class CustomerStoreRequest extends FormRequest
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
     * All required fields for creating a new customer.
     */
    public function rules(): array
    {
        return [
            // Basic user information - required for account creation
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:customers,email',

            // Optional profile information
            'dob' => 'nullable|date|before:today',

            // Contact information
            'phone' => 'nullable|string|max:20',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'email.unique' => 'This email address is already registered.',
            'dob.before' => 'Date of birth must be in the past.',
        ];
    }
}
