<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SitePageCollaborationUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            // Hero
            'hero.heading_line1'  => ['nullable', 'string', 'max:255'],
            'hero.heading_line2'  => ['nullable', 'string', 'max:255'],
            'hero.tagline'        => ['nullable', 'string', 'max:255'],
            'hero.image_path'     => ['nullable', 'string', 'max:2048'],

            // Collaboration tabs
            'collaboration_tabs'                          => ['nullable', 'array', 'max:10'],
            'collaboration_tabs.*.label'                  => ['nullable', 'string', 'max:100'],
            'collaboration_tabs.*.items'                  => ['nullable', 'array', 'max:20'],
            'collaboration_tabs.*.items.*.title'          => ['nullable', 'string', 'max:200'],
            'collaboration_tabs.*.items.*.image_path'     => ['nullable', 'string', 'max:2048'],
            'collaboration_tabs.*.items.*.contact_url'    => ['nullable', 'string', 'max:2048'],
            'collaboration_tabs.*.items.*.download_label' => ['nullable', 'string', 'max:120'],
            'collaboration_tabs.*.items.*.download_url'   => ['nullable', 'string', 'max:2048'],

            // Merchant section
            'merchant_section.title'      => ['nullable', 'string', 'max:255'],
            'merchant_section.subtitle'   => ['nullable', 'string', 'max:1024'],
            'merchant_section.image_path' => ['nullable', 'string', 'max:2048'],
            'merchant_section.cta_label'  => ['nullable', 'string', 'max:120'],
            'merchant_section.cta_url'    => ['nullable', 'string', 'max:2048'],

            // FAQ section
            'faq_section.title'               => ['nullable', 'string', 'max:255'],
            'faq_section.see_more_label'      => ['nullable', 'string', 'max:120'],
            'faq_section.see_more_url'        => ['nullable', 'string', 'max:2048'],
            'faq_section.items'               => ['nullable', 'array', 'max:50'],
            'faq_section.items.*.question'    => ['nullable', 'string', 'max:512'],
            'faq_section.items.*.answer'      => ['nullable', 'string', 'max:10000'],
            'faq_section.items.*.images'      => ['nullable', 'array', 'max:10'],
            'faq_section.items.*.images.*'    => ['nullable', 'string', 'max:2048'],
        ];
    }
}
