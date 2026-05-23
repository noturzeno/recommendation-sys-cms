<?php

namespace App\Http\Requests\Admin;

use App\Models\CouponListingFaqSection;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CouponListingFaqSectionUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'question' => ['required', 'string', 'max:255'],
            'answer_html' => ['required', 'string'],
            'layout_mode' => ['required', Rule::in(CouponListingFaqSection::layoutModes())],
            'images' => ['nullable', 'array', 'max:8'],
            'images.*' => ['nullable', 'string', 'max:500'],
            'preview_images' => ['nullable', 'array', 'max:8'],
            'preview_images.*' => ['nullable', 'string', 'max:500'],
            'expanded_images' => ['nullable', 'array', 'max:8'],
            'expanded_images.*' => ['nullable', 'string', 'max:500'],
            'cta_label' => ['nullable', 'string', 'max:120'],
            'cta_url' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
