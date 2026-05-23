<?php

namespace App\Http\Requests\Admin;

use App\Models\FaqItem;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FaqItemStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'faq_category_id' => ['required', 'integer', 'exists:faq_categories,id'],
            'question' => ['required', 'string', 'max:500'],
            'answer_html' => ['required', 'string', 'max:50000'],
            'layout_mode' => ['required', Rule::in(FaqItem::layoutModes())],
            'images' => ['nullable', 'array', 'max:8'],
            'images.*' => ['nullable', 'string', 'max:2048'],
            'cta_label' => ['nullable', 'string', 'max:120'],
            'cta_url' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
        ]);
    }
}
