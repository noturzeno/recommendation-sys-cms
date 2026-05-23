<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CategoryListingPageUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'listing_hero_alt_text' => ['nullable', 'string', 'max:512'],
            'clear_listing_hero_desktop' => ['boolean'],
            'clear_listing_hero_tablet' => ['boolean'],
            'clear_listing_hero_mobile' => ['boolean'],
            'current_listing_hero_image_desktop' => ['nullable', 'string', 'max:2048'],
            'current_listing_hero_image_tablet' => ['nullable', 'string', 'max:2048'],
            'current_listing_hero_image_mobile' => ['nullable', 'string', 'max:2048'],
            'carousel' => ['nullable', 'array'],
            'carousel.*.option_id' => ['nullable', 'integer', 'exists:category_filter_options,id'],
            'carousel.*.is_carousel_featured' => ['nullable', 'boolean'],
            'carousel.*.carousel_sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'carousel.*.thumbnail_url' => ['nullable', 'string', 'max:2048'],
            'top_rankings' => ['nullable', 'array', 'max:3'],
            'top_rankings.*.shop_id' => ['nullable', 'integer', 'exists:shops,id'],
            'top_rankings.*.sort_order' => ['nullable', 'integer', 'min:1', 'max:3'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'clear_listing_hero_desktop' => $this->boolean('clear_listing_hero_desktop'),
            'clear_listing_hero_tablet' => $this->boolean('clear_listing_hero_tablet'),
            'clear_listing_hero_mobile' => $this->boolean('clear_listing_hero_mobile'),
        ]);

        $carousel = $this->input('carousel', []);
        if (is_array($carousel)) {
            foreach ($carousel as $idx => $row) {
                if (! is_array($row)) {
                    continue;
                }
                $carousel[$idx]['is_carousel_featured'] = filter_var($row['is_carousel_featured'] ?? false, FILTER_VALIDATE_BOOLEAN);
            }
            $this->merge(['carousel' => $carousel]);
        }
    }
}
