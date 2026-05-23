<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LegalDocumentUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $payload = [
            'updated_date' => $this->input('updated_date') ?: null,
            'is_active' => $this->boolean('is_active', true),
        ];

        if ($this->filled('type')) {
            $type = strtolower(trim((string) $this->input('type')));
            $type = str_replace(['-', ' '], '_', $type);
            $payload['type'] = preg_replace('/[^a-z0-9_]/', '', $type) ?? '';
        }

        $this->merge($payload);
    }

    public function rules(): array
    {
        $documentId = (int) $this->route('id');

        return [
            'type' => [
                'sometimes',
                'string',
                'max:120',
                'regex:/^[a-z0-9_]+$/',
                Rule::unique('legal_documents', 'type')
                    ->where(fn ($query) => $query->whereNull('deleted_at'))
                    ->ignore($documentId),
            ],
            'updated_date' => ['nullable', 'date'],
            'banner_image' => ['nullable', 'string', 'max:255'],
            'banner_image_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'is_active' => ['nullable', 'boolean'],
            'translations' => ['sometimes', 'array'],
            'translations.tc' => ['sometimes', 'array'],
            'translations.tc.description' => ['nullable', 'string'],
        ];
    }
}
