<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Admin\Concerns\ValidatesPromotionLandingPageBlocks;
use App\Models\PromotionLandingPage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class PromotionLandingPageUpdateRequest extends FormRequest
{
    use ValidatesPromotionLandingPageBlocks;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->input('published_at') === '' || $this->input('published_at') === null) {
            $this->merge(['published_at' => null]);
        }
    }

    public function rules(): array
    {
        /** @var PromotionLandingPage $page */
        $page = $this->route('promotion_landing_page');

        return [
            'slug' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('promotion_landing_pages', 'slug')->ignore($page->id),
            ],
            'title' => ['required', 'string', 'max:255'],
            'status' => [
                'required',
                Rule::in([PromotionLandingPage::STATUS_DRAFT, PromotionLandingPage::STATUS_PUBLISHED]),
            ],
            'published_at' => ['nullable', 'date'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:65535'],
            'card_image_url' => ['nullable', 'string', 'max:2048'],
            'card_alt_text' => ['nullable', 'string', 'max:512'],
            'blocks' => ['present', 'array'],
            'blocks.*.type' => ['required', 'string', Rule::in(config('promotion_landing_blocks.types', []))],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $this->validatePromotionBlocksAfter($validator);
        });
    }
}
