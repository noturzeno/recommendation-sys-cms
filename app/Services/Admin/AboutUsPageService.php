<?php

namespace App\Services\Admin;

use App\Models\AboutUsPage;

class AboutUsPageService
{
    public function __construct(
        private NotificationSlideHtmlSanitizer $htmlSanitizer
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(AboutUsPage $page, array $data): AboutUsPage
    {
        $page->intro_text = $this->nullableTrim($data['intro_text'] ?? null);
        $page->philosophy = $this->normalizePhilosophy($data['philosophy'] ?? []);
        $page->core_values = $this->normalizeCoreValues($data['core_values'] ?? []);
        $page->vision = $this->normalizeVision($data['vision'] ?? []);
        $page->merchant_featured = $this->normalizeMerchantFeatured($data['merchant_featured'] ?? []);
        $page->video = $this->normalizeVideo($data['video'] ?? []);
        $page->collaboration = $this->normalizeCollaboration($data['collaboration'] ?? []);
        $page->partners = $this->normalizeLogoSection($data['partners'] ?? [], '合作夥伴');
        $page->clients = $this->normalizeLogoSection($data['clients'] ?? [], '我們的客戶');
        $page->faq_items = $this->normalizeFaqItems($data['faq_items'] ?? []);
        $page->contact_section = $this->normalizeContactSection($data['contact_section'] ?? []);
        $page->save();

        return $page;
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    private function normalizePhilosophy(array $payload): array
    {
        $defaults = AboutUsPage::defaultPhilosophy();
        $itemsIn = $payload['items'] ?? [];
        if (! is_array($itemsIn)) {
            $itemsIn = [];
        }
        $items = [];
        foreach (array_values($itemsIn) as $row) {
            if (! is_array($row)) {
                continue;
            }
            $image = $this->nullableImagePath($row['image'] ?? null);
            $title = $this->nullableTrim($row['title'] ?? null) ?? '';
            $description = $this->nullableTrim($row['description'] ?? null) ?? '';
            if ($image === null && $title === '' && $description === '') {
                continue;
            }
            $items[] = [
                'image' => $image,
                'title' => $title,
                'description' => $description,
            ];
        }

        return [
            'title' => $this->nullableTrim($payload['title'] ?? null) ?? $defaults['title'],
            'subtitle' => $this->nullableTrim($payload['subtitle'] ?? null) ?? '',
            'items' => $items,
        ];
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    private function normalizeCoreValues(array $payload): array
    {
        $defaults = AboutUsPage::defaultCoreValues();
        $itemsIn = $payload['items'] ?? [];
        if (! is_array($itemsIn)) {
            $itemsIn = [];
        }
        $accents = AboutUsPage::coreValueAccents();
        $items = [];
        foreach (array_values($itemsIn) as $row) {
            if (! is_array($row)) {
                continue;
            }
            $letter = strtoupper(substr($this->nullableTrim($row['letter'] ?? null) ?? '', 0, 1));
            $accent = $row['accent'] ?? AboutUsPage::ACCENT_YELLOW;
            if (! in_array($accent, $accents, true)) {
                $accent = AboutUsPage::ACCENT_YELLOW;
            }
            $items[] = [
                'letter' => $letter,
                'keyword' => $this->nullableTrim($row['keyword'] ?? null) ?? '',
                'title' => $this->nullableTrim($row['title'] ?? null) ?? '',
                'description' => $this->nullableTrim($row['description'] ?? null) ?? '',
                'icon_image' => $this->nullableImagePath($row['icon_image'] ?? null),
                'accent' => $accent,
            ];
        }

        return [
            'title' => $this->nullableTrim($payload['title'] ?? null) ?? $defaults['title'],
            'subtitle' => $this->nullableTrim($payload['subtitle'] ?? null) ?? '',
            'items' => $items,
        ];
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    private function normalizeVision(array $payload): array
    {
        $defaults = AboutUsPage::defaultVision();
        $overlaysIn = $payload['overlays'] ?? [];
        if (! is_array($overlaysIn)) {
            $overlaysIn = [];
        }
        $overlays = [];
        foreach (array_values($overlaysIn) as $line) {
            $t = is_string($line) ? trim($line) : '';
            if ($t !== '') {
                $overlays[] = $t;
            }
        }

        return [
            'title' => $this->nullableTrim($payload['title'] ?? null) ?? $defaults['title'],
            'subtitle' => $this->nullableTrim($payload['subtitle'] ?? null) ?? '',
            'image' => $this->nullableImagePath($payload['image'] ?? null),
            'overlays' => $overlays,
        ];
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    private function normalizeMerchantFeatured(array $payload): array
    {
        $defaults = AboutUsPage::defaultMerchantFeatured();
        $slidesIn = $payload['slides'] ?? [];
        if (! is_array($slidesIn)) {
            $slidesIn = [];
        }
        $slides = [];
        foreach (array_values($slidesIn) as $row) {
            if (! is_array($row)) {
                continue;
            }
            $image = $this->nullableImagePath($row['image'] ?? null);
            if ($image === null) {
                continue;
            }
            $slides[] = [
                'image' => $image,
                'link_url' => $this->nullableUrl($row['link_url'] ?? null),
                'link_new_tab' => (bool) ($row['link_new_tab'] ?? false),
            ];
        }

        return [
            'title' => $this->nullableTrim($payload['title'] ?? null) ?? $defaults['title'],
            'subtitle' => $this->nullableTrim($payload['subtitle'] ?? null) ?? '',
            'slides' => $slides,
            'cta_label' => $this->nullableTrim($payload['cta_label'] ?? null),
            'cta_url' => $this->nullableUrl($payload['cta_url'] ?? null),
        ];
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    private function normalizeVideo(array $payload): array
    {
        return [
            'enabled' => (bool) ($payload['enabled'] ?? true),
            'poster_image' => $this->nullableImagePath($payload['poster_image'] ?? null),
            'video_url' => $this->nullableUrl($payload['video_url'] ?? null),
        ];
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    private function normalizeCollaboration(array $payload): array
    {
        $defaults = AboutUsPage::defaultCollaboration();
        $cardsIn = $payload['cards'] ?? [];
        if (! is_array($cardsIn)) {
            $cardsIn = [];
        }
        $cards = [];
        foreach (array_values($cardsIn) as $row) {
            if (! is_array($row)) {
                continue;
            }
            $image = $this->nullableImagePath($row['image'] ?? null);
            $label = $this->nullableTrim($row['label'] ?? null) ?? '';
            if ($image === null && $label === '') {
                continue;
            }
            $cards[] = ['image' => $image, 'label' => $label];
        }

        return [
            'title' => $this->nullableTrim($payload['title'] ?? null) ?? $defaults['title'],
            'subtitle' => $this->nullableTrim($payload['subtitle'] ?? null) ?? '',
            'cards' => $cards,
            'cta_label' => $this->nullableTrim($payload['cta_label'] ?? null),
            'cta_url' => $this->nullableUrl($payload['cta_url'] ?? null),
        ];
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    private function normalizeLogoSection(array $payload, string $defaultTitle): array
    {
        $logosIn = $payload['logos'] ?? [];
        if (! is_array($logosIn)) {
            $logosIn = [];
        }
        $logos = [];
        foreach (array_values($logosIn) as $row) {
            if (! is_array($row)) {
                continue;
            }
            $image = $this->nullableImagePath($row['image'] ?? null);
            if ($image === null) {
                continue;
            }
            $logos[] = [
                'image' => $image,
                'alt' => $this->nullableTrim($row['alt'] ?? null) ?? '',
                'url' => $this->nullableUrl($row['url'] ?? null),
            ];
        }

        return [
            'title' => $this->nullableTrim($payload['title'] ?? null) ?? $defaultTitle,
            'logos' => $logos,
        ];
    }

    /**
     * @param  array<int, mixed>  $itemsIn
     * @return array<int, array{question: string, answer_html: string, is_active: bool}>
     */
    private function normalizeFaqItems(array $itemsIn): array
    {
        if (! is_array($itemsIn)) {
            return [];
        }
        $out = [];
        foreach (array_values($itemsIn) as $row) {
            if (! is_array($row)) {
                continue;
            }
            $question = $this->nullableTrim($row['question'] ?? null) ?? '';
            $answer = $this->htmlSanitizer->sanitizePromotionRich($row['answer_html'] ?? '');
            if ($question === '' && $answer === '') {
                continue;
            }
            $out[] = [
                'question' => $question,
                'answer_html' => $answer,
                'is_active' => (bool) ($row['is_active'] ?? true),
            ];
        }

        return $out;
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    private function normalizeContactSection(array $payload): array
    {
        $defaults = AboutUsPage::defaultContactSection();

        return [
            'heading_line_1' => $this->nullableTrim($payload['heading_line_1'] ?? null) ?? $defaults['heading_line_1'],
            'heading_line_2' => $this->nullableTrim($payload['heading_line_2'] ?? null) ?? $defaults['heading_line_2'],
            'background_image' => $this->nullableImagePath($payload['background_image'] ?? null),
        ];
    }

    private function nullableTrim(mixed $val): ?string
    {
        if (! is_string($val)) {
            return null;
        }
        $t = trim($val);

        return $t === '' ? null : $t;
    }

    private function nullableImagePath(mixed $val): ?string
    {
        return $this->nullableTrim($val);
    }

    private function nullableUrl(mixed $val): ?string
    {
        $t = $this->nullableTrim($val);
        if ($t === null) {
            return null;
        }
        if (str_starts_with($t, '/') || filter_var($t, FILTER_VALIDATE_URL)) {
            return $t;
        }

        return null;
    }
}
