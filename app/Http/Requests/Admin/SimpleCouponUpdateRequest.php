<?php

namespace App\Http\Requests\Admin;

use App\Models\SimpleCoupon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SimpleCouponUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->input('expires_at') === '' || $this->input('expires_at') === null) {
            $this->merge(['expires_at' => null]);
        }

        $this->merge([
            'is_featured' => $this->boolean('is_featured'),
            'sort_order' => max(0, (int) $this->input('sort_order', 0)),
            'hit_score' => max(0, (int) $this->input('hit_score', 0)),
        ]);

        if ($this->input('detail_url') === '') {
            $this->merge(['detail_url' => null]);
        }
        if ($this->input('brand_name') === '') {
            $this->merge(['brand_name' => null]);
        }
        if ($this->input('cta_label') === '') {
            $this->merge(['cta_label' => null]);
        }
    }

    public function rules(): array
    {
        /** @var SimpleCoupon $simpleCoupon */
        $simpleCoupon = $this->route('simple_coupon');

        return [
            'title' => ['nullable', 'string', 'max:255'],
            'short_description' => ['nullable', 'string', 'max:160'],
            'brand_name' => ['nullable', 'string', 'max:120'],
            'cta_type' => ['required', Rule::in(SimpleCoupon::ctaTypes())],
            'cta_label' => ['nullable', 'string', 'max:64'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('simple_coupons', 'slug')->ignore($simpleCoupon->id),
            ],
            'detail_url' => ['nullable', 'string', 'max:500'],
            'thumbnail_image' => ['nullable', 'string', 'max:500'],
            'category_ids' => ['nullable', 'array'],
            'category_ids.*' => ['integer', 'exists:categories,id'],
            'content_html' => ['required', 'string'],
            'expires_at' => ['nullable', 'date'],
            'status' => [
                'required',
                Rule::in([SimpleCoupon::STATUS_DRAFT, SimpleCoupon::STATUS_PUBLISHED]),
            ],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_featured' => ['boolean'],
            'hit_score' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
