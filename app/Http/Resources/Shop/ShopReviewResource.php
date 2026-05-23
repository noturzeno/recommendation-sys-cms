<?php

namespace App\Http\Resources\Shop;

use App\Models\ShopReview;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

/** @mixin ShopReview */
class ShopReviewResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'rating' => (int) $this->rating,
            'title' => $this->title,
            'comment' => $this->comment,
            'tags' => is_array($this->tags) ? array_values($this->tags) : [],
            'visit_date' => $this->visit_date?->toDateString(),
            'helpful_count' => (int) ($this->helpful_count ?? 0),
            'images' => $this->resolveImages(),
            'author_name' => $this->whenLoaded('customer', fn () => $this->customer?->name ?? '匿名', '匿名'),
            'admin_reply' => $this->admin_reply,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }

    /**
     * @return array<int, string>
     */
    protected function resolveImages(): array
    {
        $images = is_array($this->images) ? $this->images : [];

        return collect($images)
            ->filter(fn ($path) => is_string($path) && trim($path) !== '')
            ->map(function (string $path) {
                if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
                    return $path;
                }

                return Storage::disk('public')->url($path);
            })
            ->values()
            ->all();
    }
}
