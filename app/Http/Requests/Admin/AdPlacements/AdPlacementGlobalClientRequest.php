<?php

namespace App\Http\Requests\Admin\AdPlacements;

use Illuminate\Foundation\Http\FormRequest;

class AdPlacementGlobalClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $client = $this->input('google_ad_client');
        if (is_string($client)) {
            $this->merge(['google_ad_client' => trim($client)]);
        }
    }

    public function rules(): array
    {
        return [
            'google_ad_client' => ['nullable', 'string', 'max:64'],
        ];
    }
}
