<?php

namespace App\Http\Requests\Admin\ContactUsSubmissions;

use Illuminate\Foundation\Http\FormRequest;

class ContactUsSubmissionStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * Admin users are authorized to create contact submissions
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     * All core fields are required for contact submissions
     */
    public function rules(): array
    {
        return [
            // Submitter's name - required, reasonable length
            'name' => 'required|string|max:255|min:2',

            // Contact email - required, must be valid email format
            'email' => 'required|email|max:255',

            // Message content - required, reasonable length limits
            'message' => 'required|string|min:10|max:2000',

            // Phone number - optional, format validation
            'phone' => 'nullable|string|max:20|regex:/^[+]?[0-9\s\-\(\)]+$/',

            // Subject line - optional
            'subject' => 'nullable|string|max:255',

            // Company/Organization - optional
            'company' => 'nullable|string|max:255',

            // Status for admin management
            'status' => 'sometimes|string|in:new,read,replied,archived',

            // Admin notes
            'admin_notes' => 'nullable|string|max:1000',
        ];
    }

    /**
     * Get custom error messages for validation rules
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Name is required.',
            'name.min' => 'Name must be at least 2 characters.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please provide a valid email address.',
            'message.required' => 'Message is required.',
            'message.min' => 'Message must be at least 10 characters.',
            'message.max' => 'Message cannot exceed 2000 characters.',
            'phone.regex' => 'Please provide a valid phone number.',
            'status.in' => 'Status must be one of: new, read, replied, archived.',
        ];
    }
}
