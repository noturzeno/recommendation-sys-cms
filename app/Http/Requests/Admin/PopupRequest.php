<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PopupRequest extends FormRequest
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
        $popupId = $this->route('popup') ? $this->route('popup')->id : null;

        return [
            'title_en' => [
                'required',
                'string',
                'max:255',
                Rule::unique('popups', 'title_en')->ignore($popupId),
            ],
            'title_tc' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('popups', 'title_tc')->ignore($popupId),
            ],
            'content_en' => [
                'required',
                'string',
                'max:5000',
            ],
            'content_tc' => [
                'nullable',
                'string',
                'max:5000',
            ],
            'image' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,gif',
                'max:2048',
            ],
            'picked_image_url' => [
                'nullable',
                'url',
                'max:2048',
            ],
            'current_image_url' => [
                'nullable',
                'string',
            ],
            'external_link' => [
                'nullable',
                'url',
                'max:500',
            ],
            'start_date' => [
                'required',
                'date',
                'before_or_equal:end_date',
            ],
            'end_date' => [
                'required',
                'date',
                'after_or_equal:start_date',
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
            'title_en.required' => 'The English title is required.',
            'title_en.unique' => 'The English title has already been taken.',
            'title_en.max' => 'The English title may not be greater than 255 characters.',
            'title_tc.unique' => 'The Traditional Chinese title has already been taken.',
            'title_tc.max' => 'The Traditional Chinese title may not be greater than 255 characters.',
            'content_en.required' => 'The English content is required.',
            'content_en.max' => 'The English content may not be greater than 5000 characters.',
            'content_tc.max' => 'The Traditional Chinese content may not be greater than 5000 characters.',
            'image.image' => 'The image must be a valid image file.',
            'image.mimes' => 'The image must be a file of type: jpeg, png, jpg, gif.',
            'image.max' => 'The image may not be greater than 2MB.',
            'external_link.url' => 'The external link must be a valid URL.',
            'external_link.max' => 'The external link may not be greater than 500 characters.',
            'start_date.required' => 'The start date is required.',
            'start_date.date' => 'The start date must be a valid date.',
            'start_date.before_or_equal' => 'The start date must be before or equal to the end date.',
            'end_date.required' => 'The end date is required.',
            'end_date.date' => 'The end date must be a valid date.',
            'end_date.after_or_equal' => 'The end date must be after or equal to the start date.',
            'is_active.boolean' => 'The active status must be true or false.',
            'popup_limit' => 'Maximum of 5 popups allowed. Please delete an existing popup before creating a new one.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'title_en' => 'English title',
            'title_tc' => 'Traditional Chinese title',
            'content_en' => 'English content',
            'content_tc' => 'Traditional Chinese content',
            'image' => 'image',
            'external_link' => 'external link',
            'start_date' => 'start date',
            'end_date' => 'end date',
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

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Only check popup count limit for new popups (not updates)
            if (! $this->route('popup')) {
                $popupCount = \App\Models\Popup::count();
                if ($popupCount >= 5) {
                    $validator->errors()->add('popup_limit', 'Maximum of 5 popups allowed. Please delete an existing popup before creating a new one.');
                }
            }
        });
    }
}
