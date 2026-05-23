<?php

namespace App\Http\Requests\Admin\Profile;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $userId = $this->user()->id;

        return [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($userId),
            ],
            'phone' => 'nullable|string|max:20',
            'dob' => 'nullable|date|before:today',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'bio' => 'nullable|string|max:500',
            'website' => 'nullable|url|max:255',
            'linkedin' => 'nullable|url|max:255',
            'twitter' => 'nullable|string|max:255',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Name is required',
            'name.max' => 'Name cannot exceed 255 characters',
            'email.required' => 'Email is required',
            'email.email' => 'Please provide a valid email address',
            'email.unique' => 'This email address is already taken',
            'phone.max' => 'Phone number cannot exceed 20 characters',
            'dob.date' => 'Please provide a valid date',
            'dob.before' => 'Date of birth must be before today',
            'profile_image.image' => 'Profile image must be an image file',
            'profile_image.mimes' => 'Profile image must be a JPEG, PNG, JPG, or GIF file',
            'profile_image.max' => 'Profile image cannot exceed 2MB',
            'bio.max' => 'Bio cannot exceed 500 characters',
            'website.url' => 'Please provide a valid website URL',
            'website.max' => 'Website URL cannot exceed 255 characters',
            'linkedin.url' => 'Please provide a valid LinkedIn URL',
            'linkedin.max' => 'LinkedIn URL cannot exceed 255 characters',
            'twitter.max' => 'Twitter handle cannot exceed 255 characters',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'name' => 'Full Name',
            'email' => 'Email Address',
            'phone' => 'Phone Number',
            'dob' => 'Date of Birth',
            'profile_image' => 'Profile Image',
            'bio' => 'Bio',
            'website' => 'Website',
            'linkedin' => 'LinkedIn Profile',
            'twitter' => 'Twitter Handle',
        ];
    }
}
