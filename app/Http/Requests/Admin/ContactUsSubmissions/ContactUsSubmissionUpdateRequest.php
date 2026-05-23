<?php

namespace App\Http\Requests\Admin\ContactUsSubmissions;

use Illuminate\Foundation\Http\FormRequest;

class ContactUsSubmissionUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * Admin users are authorized to update contact submissions
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     * Most fields are optional for updates, mainly for admin management
     */
    public function rules(): array
    {
        return [
            // Submitter's name - optional for updates
            'name' => 'sometimes|string|max:255|min:2',

            // Contact email - optional for updates
            'email' => 'sometimes|email|max:255',

            // Message content - optional for updates
            'message' => 'sometimes|string|min:10|max:2000',

            // Phone number - optional
            'phone' => 'sometimes|string|max:20|regex:/^[+]?[0-9\s\-\(\)]+$/',

            // Subject line - optional
            'subject' => 'sometimes|string|max:255',

            // Company/Organization - optional
            'company' => 'sometimes|string|max:255',

            // Status for admin management - commonly updated
            'status' => 'sometimes|string|in:new,read,replied,archived',

            // Admin notes - commonly updated
            'admin_notes' => 'sometimes|string|max:1000',

            // Admin response
            'admin_response' => 'sometimes|string|max:2000',

            // Response date
            'responded_at' => 'sometimes|date',
        ];
    }

    /**
     * Get custom error messages for validation rules
     */
    public function messages(): array
    {
        return [
            'name.min' => 'Name must be at least 2 characters.',
            'email.email' => 'Please provide a valid email address.',
            'message.min' => 'Message must be at least 10 characters.',
            'message.max' => 'Message cannot exceed 2000 characters.',
            'phone.regex' => 'Please provide a valid phone number.',
            'status.in' => 'Status must be one of: new, read, replied, archived.',
            'admin_response.max' => 'Admin response cannot exceed 2000 characters.',
        ];
    }
}
