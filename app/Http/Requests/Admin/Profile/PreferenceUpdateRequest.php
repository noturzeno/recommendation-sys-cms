<?php

namespace App\Http\Requests\Admin\Profile;

use Illuminate\Foundation\Http\FormRequest;

class PreferenceUpdateRequest extends FormRequest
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
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'timezone' => 'sometimes|string|max:50',
            'language' => 'sometimes|string|in:en,es,fr,de,it,pt,ru,ja,ko,zh',
            'date_format' => 'sometimes|string|in:Y-m-d,d/m/Y,m/d/Y,d-m-Y,m-d-Y',
            'time_format' => 'sometimes|string|in:12h,24h',
            'email_notifications' => 'sometimes|boolean',
            'push_notifications' => 'sometimes|boolean',
            'sms_notifications' => 'sometimes|boolean',
            'theme' => 'sometimes|string|in:light,dark,auto',
            'items_per_page' => 'sometimes|integer|min:5|max:100',
            'auto_save' => 'sometimes|boolean',
            'show_tooltips' => 'sometimes|boolean',
            'compact_mode' => 'sometimes|boolean',
            'preferences' => 'sometimes|nullable|array',
            'preferences.*' => 'nullable',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'timezone.max' => 'Timezone must not exceed 50 characters.',
            'language.in' => 'Selected language is not supported.',
            'date_format.in' => 'Selected date format is not supported.',
            'time_format.in' => 'Time format must be either 12h or 24h.',
            'theme.in' => 'Theme must be light, dark, or auto.',
            'items_per_page.min' => 'Items per page must be at least 5.',
            'items_per_page.max' => 'Items per page must not exceed 100.',
        ];
    }
}
