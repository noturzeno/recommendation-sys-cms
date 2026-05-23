<?php

namespace App\Http\Requests\Admin;

use App\Models\AboutUsPage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AboutUsPageUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return array_merge($this->heroBannerRules(), [
            'intro_text' => ['nullable', 'string', 'max:5000'],
            'philosophy' => ['nullable', 'array'],
            'philosophy.title' => ['nullable', 'string', 'max:200'],
            'philosophy.subtitle' => ['nullable', 'string', 'max:1000'],
            'philosophy.items' => ['nullable', 'array', 'max:6'],
            'philosophy.items.*.image' => ['nullable', 'string', 'max:2048'],
            'philosophy.items.*.title' => ['nullable', 'string', 'max:200'],
            'philosophy.items.*.description' => ['nullable', 'string', 'max:2000'],
            'core_values' => ['nullable', 'array'],
            'core_values.title' => ['nullable', 'string', 'max:200'],
            'core_values.subtitle' => ['nullable', 'string', 'max:1000'],
            'core_values.items' => ['nullable', 'array', 'max:6'],
            'core_values.items.*.letter' => ['nullable', 'string', 'max:1'],
            'core_values.items.*.keyword' => ['nullable', 'string', 'max:120'],
            'core_values.items.*.title' => ['nullable', 'string', 'max:200'],
            'core_values.items.*.description' => ['nullable', 'string', 'max:2000'],
            'core_values.items.*.icon_image' => ['nullable', 'string', 'max:2048'],
            'core_values.items.*.accent' => ['nullable', Rule::in(AboutUsPage::coreValueAccents())],
            'vision' => ['nullable', 'array'],
            'vision.title' => ['nullable', 'string', 'max:200'],
            'vision.subtitle' => ['nullable', 'string', 'max:1000'],
            'vision.image' => ['nullable', 'string', 'max:2048'],
            'vision.overlays' => ['nullable', 'array', 'max:5'],
            'vision.overlays.*' => ['nullable', 'string', 'max:120'],
            'merchant_featured' => ['nullable', 'array'],
            'merchant_featured.title' => ['nullable', 'string', 'max:200'],
            'merchant_featured.subtitle' => ['nullable', 'string', 'max:1000'],
            'merchant_featured.slides' => ['nullable', 'array', 'max:12'],
            'merchant_featured.slides.*.image' => ['nullable', 'string', 'max:2048'],
            'merchant_featured.slides.*.link_url' => ['nullable', 'string', 'max:2048'],
            'merchant_featured.slides.*.link_new_tab' => ['boolean'],
            'merchant_featured.cta_label' => ['nullable', 'string', 'max:120'],
            'merchant_featured.cta_url' => ['nullable', 'string', 'max:2048'],
            'video' => ['nullable', 'array'],
            'video.enabled' => ['boolean'],
            'video.poster_image' => ['nullable', 'string', 'max:2048'],
            'video.video_url' => ['nullable', 'string', 'max:2048'],
            'collaboration' => ['nullable', 'array'],
            'collaboration.title' => ['nullable', 'string', 'max:200'],
            'collaboration.subtitle' => ['nullable', 'string', 'max:1000'],
            'collaboration.cards' => ['nullable', 'array', 'max:8'],
            'collaboration.cards.*.image' => ['nullable', 'string', 'max:2048'],
            'collaboration.cards.*.label' => ['nullable', 'string', 'max:200'],
            'collaboration.cta_label' => ['nullable', 'string', 'max:120'],
            'collaboration.cta_url' => ['nullable', 'string', 'max:2048'],
            'partners' => ['nullable', 'array'],
            'partners.title' => ['nullable', 'string', 'max:200'],
            'partners.logos' => ['nullable', 'array', 'max:24'],
            'partners.logos.*.image' => ['nullable', 'string', 'max:2048'],
            'partners.logos.*.alt' => ['nullable', 'string', 'max:200'],
            'partners.logos.*.url' => ['nullable', 'string', 'max:2048'],
            'clients' => ['nullable', 'array'],
            'clients.title' => ['nullable', 'string', 'max:200'],
            'clients.logos' => ['nullable', 'array', 'max:24'],
            'clients.logos.*.image' => ['nullable', 'string', 'max:2048'],
            'clients.logos.*.alt' => ['nullable', 'string', 'max:200'],
            'clients.logos.*.url' => ['nullable', 'string', 'max:2048'],
            'faq_items' => ['nullable', 'array', 'max:30'],
            'faq_items.*.question' => ['nullable', 'string', 'max:500'],
            'faq_items.*.answer_html' => ['nullable', 'string', 'max:50000'],
            'faq_items.*.is_active' => ['boolean'],
            'contact_section' => ['nullable', 'array'],
            'contact_section.heading_line_1' => ['nullable', 'string', 'max:200'],
            'contact_section.heading_line_2' => ['nullable', 'string', 'max:200'],
            'contact_section.background_image' => ['nullable', 'string', 'max:2048'],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function heroBannerRules(): array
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

        if ($this->has('video')) {
            $video = $this->input('video');
            if (is_array($video)) {
                $video['enabled'] = filter_var($video['enabled'] ?? false, FILTER_VALIDATE_BOOLEAN);
                $merge['video'] = $video;
            }
        }

        $this->mergeBooleansInNested('merchant_featured', 'slides', 'link_new_tab', $merge);
        $this->mergeBooleansInNested('faq_items', null, 'is_active', $merge);

        $this->merge($merge);
    }

    /**
     * @param  array<string, mixed>  $merge
     */
    private function mergeBooleansInNested(string $rootKey, ?string $listKey, string $boolField, array &$merge): void
    {
        $root = $this->input($rootKey);
        if (! is_array($root)) {
            return;
        }
        $list = $listKey === null ? $root : ($root[$listKey] ?? null);
        if (! is_array($list)) {
            return;
        }
        foreach ($list as $i => $row) {
            if (! is_array($row)) {
                continue;
            }
            $list[$i][$boolField] = filter_var($row[$boolField] ?? false, FILTER_VALIDATE_BOOLEAN);
        }
        if ($listKey === null) {
            $merge[$rootKey] = $list;
        } else {
            $root[$listKey] = $list;
            $merge[$rootKey] = $root;
        }
    }
}
