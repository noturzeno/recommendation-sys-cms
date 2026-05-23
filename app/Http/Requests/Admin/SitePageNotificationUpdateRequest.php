<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SitePageNotificationUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'notification_bar_enabled' => ['boolean'],
            'notification_slides' => ['nullable', 'array'],
            'notification_slides.*.html' => ['nullable', 'string', 'max:5000'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'notification_bar_enabled' => $this->boolean('notification_bar_enabled'),
        ]);
    }
}
