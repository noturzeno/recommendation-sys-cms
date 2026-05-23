<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LegalDocumentStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $type = strtolower(trim((string) $this->input('type', '')));
        $type = str_replace(['-', ' '], '_', $type);
        $type = preg_replace('/[^a-z0-9_]/', '', $type) ?? '';

        $this->merge([
            'type' => $type,
            'updated_date' => $this->input('updated_date') ?: null,
            'is_active' => $this->boolean('is_active', true),
        ]);
    }

    public function rules(): array
    {
        return [
            'type' => [
                'required',
                'string',
                'max:120',
                'regex:/^[a-z0-9_]+$/',
                Rule::unique('legal_documents', 'type')->where(fn ($query) => $query->whereNull('deleted_at')),
            ],
            'updated_date' => ['nullable', 'date'],
            'banner_image' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'translations' => ['required', 'array'],
            'translations.tc' => ['required', 'array'],
            'translations.tc.description' => ['nullable', 'string'],
        ];
    }
}
