<?php

namespace App\Http\Requests\Admin\Popups;

use Illuminate\Foundation\Http\FormRequest;

class PopupUpdateRequest extends FormRequest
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
     * All fields are optional for updates.
     */
    public function rules(): array
    {
        return [
            // Multilingual titles
            'title_en' => 'sometimes|required|string|max:255',
            'title_tc' => 'sometimes|required|string|max:255',

            // Multilingual content
            'content_en' => 'sometimes|required|string',
            'content_tc' => 'sometimes|required|string',

            // Popup image
            'image_url' => 'nullable|string|max:500',

            // External link
            'external_link' => 'nullable|url|max:500',

            // Display period
            'start_date' => 'sometimes|required|date',
            'end_date' => 'sometimes|required|date|after:start_date',

            // Status
            'is_active' => 'sometimes|required|boolean',

            // Display settings
            'display_frequency' => 'nullable|in:once,daily,always',
            'target_pages' => 'nullable|array',
            'target_pages.*' => 'string|max:255',

            // Styling
            'popup_type' => 'nullable|in:modal,banner,slide_in',
            'position' => 'nullable|in:center,top,bottom,left,right',

            // Priority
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
