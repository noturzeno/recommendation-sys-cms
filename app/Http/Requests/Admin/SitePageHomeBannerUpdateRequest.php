<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SitePageHomeBannerUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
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

        $this->merge($merge);
    }

    public function attributes(): array
    {
        return [
            'current_top_banner_image_desktop' => 'desktop banner image',
            'current_top_banner_image_tablet' => 'tablet banner image',
            'current_top_banner_image_mobile' => 'mobile banner image',
            'hero_slides.*.image_desktop' => 'hero slide desktop image',
            'hero_slides.*.image_tablet' => 'hero slide tablet image',
            'hero_slides.*.image_mobile' => 'hero slide mobile image',
            'hero_slides.*.link_url' => 'hero slide link URL',
            'hero_slides.*.alt' => 'hero slide alt text',
            'home_category_carousel.title' => 'category carousel title',
            'home_category_carousel.subtitle' => 'category carousel subtitle',
            'home_category_carousel.items.*.image' => 'category carousel image',
            'home_category_carousel.items.*.overlay_text' => 'category carousel overlay text',
            'home_category_carousel.items.*.link_url' => 'category carousel link URL',
        ];
    }
}
