<?php

namespace App\Http\Requests\Admin\Popups;

use Illuminate\Foundation\Http\FormRequest;

class PopupStoreRequest extends FormRequest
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
     * All required fields for creating a new popup.
     */
    public function rules(): array
    {
        return [
            // Multilingual titles - both languages required
            'title_en' => 'required|string|max:255',
            'title_tc' => 'required|string|max:255',

            // Multilingual content - both languages required
            'content_en' => 'required|string',
            'content_tc' => 'required|string',

            // Popup image - optional but recommended
            'image_url' => 'nullable|string|max:500',

            // External link for call-to-action
            'external_link' => 'nullable|url|max:500',

            // Popup display period
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',

            // Popup status
            'is_active' => 'required|boolean',

            // Display settings
            'display_frequency' => 'nullable|in:once,daily,always',
            'target_pages' => 'nullable|array',
            'target_pages.*' => 'string|max:255',

            // Popup styling
            'popup_type' => 'nullable|in:modal,banner,slide_in',
            'position' => 'nullable|in:center,top,bottom,left,right',

            // Priority for multiple popups
            'priority' => 'nullable|integer|min:1|max:100',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'end_date.after' => 'End date must be after the start date.',
            'external_link.url' => 'External link must be a valid URL.',
        ];
    }
}
