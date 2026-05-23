<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SitePageSearchResultUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return array_merge(
            [
                'search_placeholder' => ['nullable', 'string', 'max:512'],
                'filter_category_id' => ['nullable', 'integer', 'exists:categories,id'],
                'empty_title' => ['nullable', 'string', 'max:512'],
                'empty_subtitle' => ['nullable', 'string', 'max:512'],
                'sort_options' => ['nullable', 'array', 'max:20'],
                'sort_options.*.value' => ['nullable', 'string', 'max:80'],
                'sort_options.*.label' => ['nullable', 'string', 'max:120'],
            ],
            $this->offersSectionRules(),
            $this->sectionRules('info_section', true, true),
            $this->sectionRules('guide_section', true, true),
        );
    }

    /**
     * @return array<string, mixed>
     */
    private function offersSectionRules(): array
    {
        return array_merge(
            [
                'offers_sections.featured_promos.title' => ['nullable', 'string', 'max:512'],
                'offers_sections.featured_promos.subtitle' => ['nullable', 'string', 'max:512'],
                'offers_sections.coupons.title' => ['nullable', 'string', 'max:512'],
                'offers_sections.coupons.subtitle' => ['nullable', 'string', 'max:512'],
                'offers_sections.coupons.see_more_label' => ['nullable', 'string', 'max:120'],
                'offers_sections.coupons.see_more_url' => ['nullable', 'string', 'max:2048'],
            ],
            $this->sectionRules('offers_sections.latest_promos', true, false, true),
        );
    }

    /**
     * @return array<string, mixed>
     */
    private function sectionRules(string $prefix, bool $withSeeMore = false, bool $withBlog = false, bool $withPromoItems = false): array
    {
        $rules = [
            "{$prefix}.title" => ['nullable', 'string', 'max:512'],
            "{$prefix}.subtitle" => ['nullable', 'string', 'max:512'],
        ];
        if ($withSeeMore) {
            $rules["{$prefix}.see_more_label"] = ['nullable', 'string', 'max:120'];
            $rules["{$prefix}.see_more_url"] = ['nullable', 'string', 'max:2048'];
        }
        if ($withBlog) {
            $rules["{$prefix}.blog_category_id"] = ['nullable', 'integer', 'exists:blog_categories,id'];
            $rules["{$prefix}.pinned_post_ids"] = ['nullable', 'array', 'max:24'];
            $rules["{$prefix}.pinned_post_ids.*"] = ['integer', 'exists:blog_posts,id'];
            $rules["{$prefix}.limit"] = ['nullable', 'integer', 'min:1', 'max:24'];
        }
        if ($withPromoItems) {
            $rules["{$prefix}.items"] = ['nullable', 'array', 'max:24'];
            $rules["{$prefix}.items.*.promotion_landing_page_id"] = ['nullable', 'integer', 'exists:promotion_landing_pages,id'];
            $rules["{$prefix}.items.*.sort_order"] = ['nullable', 'integer', 'min:1', 'max:999'];
        }

        return $rules;
    }
}
