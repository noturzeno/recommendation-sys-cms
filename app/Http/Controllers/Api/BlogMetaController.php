<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\JsonResponse;

class BlogMetaController extends Controller
{
    /**
     * Filters and tab metadata for the blog listing page.
     */
    public function index(): JsonResponse
    {
        return response()->json([
            'blog_categories' => BlogCategory::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get(['id', 'name_en', 'slug'])
                ->map(fn ($cat) => [
                    'id' => $cat->id,
                    'name' => $cat->name_en,
                    'slug' => $cat->slug,
                ])
                ->values(),
            'marketplace_categories' => Category::query()
                ->where('is_active', true)
                ->orderBy('label')
                ->get(['id', 'label', 'parent_id'])
                ->map(fn ($cat) => [
                    'id' => $cat->id,
                    'label' => $cat->label,
                    'parent_id' => $cat->parent_id,
                ])
                ->values(),
            'tags' => Tag::query()
                ->orderBy('name')
                ->get(['id', 'name']),
            'sort_options' => [
                ['value' => 'latest', 'label' => 'Latest'],
                ['value' => 'ranking', 'label' => '綜合排名'],
                ['value' => 'popular', 'label' => 'Popular'],
            ],
        ]);
    }
}
