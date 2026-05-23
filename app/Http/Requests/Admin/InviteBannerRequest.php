<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class InviteBannerRequest extends FormRequest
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
        $inviteBannerId = $this->route('invite_banner') ? $this->route('invite_banner')->id : null;

        return [
            'background_image' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,gif,webp',
                'max:2048',
            ],
            'background_image_url' => [
                'nullable',
                'url',
                'max:2048',
            ],
            'current_background_image' => [
                'nullable',
                'string',
            ],
            'text_en' => [
                'nullable',
                'string',
                'max:255',
            ],
            'text_tc' => [
                'nullable',
                'string',
                'max:255',
            ],
            'btntext_en' => [
                'nullable',
                'string',
                'max:255',
            ],
            'btntext_tc' => [
                'nullable',
                'string',
                'max:255',
            ],
            'url' => [
                'nullable',
                'url',
                'max:500',
            ],
            'is_active' => [
                'boolean',
            ],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'background_image.image' => 'The background image must be a valid image file.',
            'background_image.mimes' => 'The background image must be a file of type: jpeg, png, jpg, gif, webp.',
            'background_image.max' => 'The background image may not be greater than 2MB.',
            'text_en.max' => 'The English text may not be greater than 255 characters.',
            'text_tc.max' => 'The Traditional Chinese text may not be greater than 255 characters.',
            'btntext_en.max' => 'The English button text may not be greater than 255 characters.',
            'btntext_tc.max' => 'The Traditional Chinese button text may not be greater than 255 characters.',
            'url.url' => 'The URL must be a valid URL.',
            'url.max' => 'The URL may not be greater than 500 characters.',
            'is_active.boolean' => 'The active status must be true or false.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'background_image' => 'background image',
            'text_en' => 'English text',
            'text_tc' => 'Traditional Chinese text',
            'btntext_en' => 'English button text',
            'btntext_tc' => 'Traditional Chinese button text',
            'url' => 'URL',
            'is_active' => 'active status',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Convert checkbox values to boolean
        $this->merge([
            'is_active' => $this->boolean('is_active'),
        ]);
    }
}
