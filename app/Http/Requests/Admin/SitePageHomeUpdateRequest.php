<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SitePageHomeUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return array_merge($this->bannerRules(), $this->homeSettingsRules());
    }

    /**
     * @return array<string, mixed>
     */
    private function bannerRules(): array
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
            'hero_slides' => ['nullable', 'array', 'max:10'],
            'hero_slides.*.image_desktop' => ['nullable', 'string', 'max:2048'],
            'hero_slides.*.image_tablet' => ['nullable', 'string', 'max:2048'],
            'hero_slides.*.image_mobile' => ['nullable', 'string', 'max:2048'],
            'hero_slides.*.link_url' => ['nullable', 'url', 'max:2048'],
            'hero_slides.*.link_new_tab' => ['boolean'],
            'hero_slides.*.alt' => ['nullable', 'string', 'max:512'],
            'home_category_carousel' => ['nullable', 'array'],
            'home_category_carousel.title' => ['nullable', 'string', 'max:512'],
            'home_category_carousel.subtitle' => ['nullable', 'string', 'max:512'],
            'home_category_carousel.items' => ['nullable', 'array', 'max:20'],
            'home_category_carousel.items.*.image' => ['nullable', 'string', 'max:2048'],
            'home_category_carousel.items.*.overlay_text' => ['nullable', 'string', 'max:512'],
            'home_category_carousel.items.*.link_url' => ['nullable', 'string', 'max:2048'],
            'home_category_carousel.items.*.link_new_tab' => ['boolean'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function homeSettingsRules(): array
    {
        return array_merge(
            $this->sectionRules('featured_promos_section', false, false, true),
            $this->sectionRules('coupons_section', true),
            [
                'top_ranking_section.title' => ['nullable', 'string', 'max:512'],
                'top_ranking_section.subtitle' => ['nullable', 'string', 'max:512'],
            ],
            $this->sectionRules('info_section', true, true),
            $this->sectionRules('latest_promos_section', false, false, true),
            $this->sectionRules('guide_section', true, true),
            [
                'popular_locations_section.title' => ['nullable', 'string', 'max:512'],
                'popular_locations_section.subtitle' => ['nullable', 'string', 'max:512'],
                'popular_locations_section.regions' => ['nullable', 'array', 'max:20'],
                'popular_locations_section.regions.*.region_id' => ['nullable', 'integer', 'exists:regions,id'],
                'popular_locations_section.regions.*.is_visible' => ['boolean'],
                'popular_locations_section.regions.*.sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
                'popular_locations_section.regions.*.label_override' => ['nullable', 'string', 'max:120'],
                'popular_locations_section.shops_by_region' => ['nullable', 'array'],
                'popular_locations_section.shops_by_region.*' => ['nullable', 'array', 'max:5'],
                'popular_locations_section.shops_by_region.*.*.shop_id' => ['nullable', 'integer', 'exists:shops,id'],
                'popular_locations_section.shops_by_region.*.*.sort_order' => ['nullable', 'integer', 'min:1', 'max:5'],
                'features_section.title' => ['nullable', 'string', 'max:512'],
                'features_section.subtitle' => ['nullable', 'string', 'max:512'],
                'features_section.items' => ['nullable', 'array', 'max:3'],
                'features_section.items.*.image' => ['nullable', 'string', 'max:2048'],
                'features_section.items.*.label' => ['nullable', 'string', 'max:512'],
            ]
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

    protected function prepareForValidation(): void
    {
        $merge = [
            'top_banner_link_new_tab' => $this->boolean('top_banner_link_new_tab'),
            'clear_top_banner_desktop' => $this->boolean('clear_top_banner_desktop'),
            'clear_top_banner_tablet' => $this->boolean('clear_top_banner_tablet'),
            'clear_top_banner_mobile' => $this->boolean('clear_top_banner_mobile'),
        ];

        $heroSlides = $this->input('hero_slides');
        if (is_array($heroSlides)) {
            foreach ($heroSlides as $i => $row) {
                if (! is_array($row)) {
                    continue;
                }
                if (($row['link_url'] ?? '') === '') {
                    $heroSlides[$i]['link_url'] = null;
                }
                $heroSlides[$i]['link_new_tab'] = filter_var($row['link_new_tab'] ?? false, FILTER_VALIDATE_BOOLEAN);
            }
            $merge['hero_slides'] = $heroSlides;
        }

        $carousel = $this->input('home_category_carousel');
        if (is_array($carousel) && isset($carousel['items']) && is_array($carousel['items'])) {
            foreach ($carousel['items'] as $i => $row) {
                if (! is_array($row)) {
                    continue;
                }
                if (($row['link_url'] ?? '') === '') {
                    $carousel['items'][$i]['link_url'] = null;
                }
                $carousel['items'][$i]['link_new_tab'] = filter_var($row['link_new_tab'] ?? false, FILTER_VALIDATE_BOOLEAN);
            }
            $merge['home_category_carousel'] = $carousel;
        }

        $popular = $this->input('popular_locations_section');
        if (is_array($popular) && isset($popular['regions']) && is_array($popular['regions'])) {
            foreach ($popular['regions'] as $i => $row) {
                if (! is_array($row)) {
                    continue;
                }
                $popular['regions'][$i]['is_visible'] = filter_var($row['is_visible'] ?? true, FILTER_VALIDATE_BOOLEAN);
            }
            $merge['popular_locations_section'] = $popular;
        }

        $this->merge($merge);
    }
}
