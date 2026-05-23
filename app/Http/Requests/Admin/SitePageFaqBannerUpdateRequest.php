<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SitePageFaqBannerUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'clear_top_banner_desktop' => ['boolean'],
            'clear_top_banner_tablet' => ['boolean'],
            'clear_top_banner_mobile' => ['boolean'],
            'current_top_banner_image_desktop' => ['nullable', 'string', 'max:2048'],
            'current_top_banner_image_tablet' => ['nullable', 'string', 'max:2048'],
            'current_top_banner_image_mobile' => ['nullable', 'string', 'max:2048'],
            'top_banner_link_url' => ['nullable', 'url', 'max:2048'],
            'top_banner_link_new_tab' => ['boolean'],
            'top_banner_alt_text' => ['nullable', 'string', 'max:512'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'top_banner_link_new_tab' => $this->boolean('top_banner_link_new_tab'),
            'clear_top_banner_desktop' => $this->boolean('clear_top_banner_desktop'),
            'clear_top_banner_tablet' => $this->boolean('clear_top_banner_tablet'),
            'clear_top_banner_mobile' => $this->boolean('clear_top_banner_mobile'),
        ]);
    }
}
