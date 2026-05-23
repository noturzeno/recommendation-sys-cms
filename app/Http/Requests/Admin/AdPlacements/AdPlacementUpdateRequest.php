<?php

namespace App\Http\Requests\Admin\AdPlacements;

use Illuminate\Foundation\Http\FormRequest;

class AdPlacementUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'google_enabled' => $this->boolean('google_enabled'),
            'custom_enabled' => $this->boolean('custom_enabled'),
            'google_full_width_responsive' => $this->boolean('google_full_width_responsive'),
        ]);
    }

    public function rules(): array
    {
        return [
            'label' => ['required', 'string', 'max:255'],
            'google_enabled' => ['boolean'],
            'custom_enabled' => ['boolean'],
            'google_ad_slot' => ['nullable', 'string', 'max:255'],
            'google_ad_format' => ['nullable', 'string', 'max:100'],
            'google_full_width_responsive' => ['boolean'],
            'custom_image_url' => ['nullable', 'string', 'max:2048'],
            'custom_target_url' => ['nullable', 'string', 'max:2048'],
            'custom_alt_text' => ['nullable', 'string', 'max:500'],
            'custom_html' => ['nullable', 'string', 'max:65000'],
        ];
    }
}
