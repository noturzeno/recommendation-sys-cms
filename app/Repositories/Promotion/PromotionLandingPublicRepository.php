<?php

namespace App\Repositories\Promotion;

use App\Models\PromotionLandingPage;
use Illuminate\Support\Facades\Storage;

class PromotionLandingPublicRepository
{
    public function findPublishedBySlug(string $slug): ?array
    {
        $page = PromotionLandingPage::query()
            ->published()
            ->where('slug', $slug)
            ->first();

        if (! $page) {
            return null;
        }

        return [
            'id' => $page->id,
            'slug' => $page->slug,
            'title' => $page->title,
            'meta_title' => $page->meta_title,
            'meta_description' => $page->meta_description,
            'card_image_url' => $this->resolveAssetUrl($page->card_image_url),
            'card_alt_text' => $page->card_alt_text,
            'published_at' => $page->published_at?->toIso8601String(),
            'blocks' => is_array($page->blocks) ? $page->blocks : [],
        ];
    }

    private function resolveAssetUrl(?string $path): ?string
    {
        if ($path === null || trim($path) === '') {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return $path;
        }

        return Storage::disk('public')->url($path);
    }
}
