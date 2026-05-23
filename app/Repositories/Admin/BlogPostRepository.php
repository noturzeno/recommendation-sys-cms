<?php

namespace App\Repositories\Admin;

use App\Models\BlogPost;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * BlogPostRepository handles all database operations for BlogPost model.
 * Part of the Content Management (blog module) system.
 */
class BlogPostRepository
{
    public function __construct(
        protected BlogPost $model
    ) {}

    /**
     * Get all blog posts with filtering and relations.
     *
     * @param  array<string, mixed>  $filters
     */
    public function getAll(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->newQuery()->with(['admin:id,name', 'category:id,name_en,slug']);

        if (isset($filters['status']) && $filters['status'] !== '') {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['blog_category_id']) && $filters['blog_category_id'] !== '') {
            $query->where('blog_category_id', (int) $filters['blog_category_id']);
        }

        if (isset($filters['search']) && trim($filters['search']) !== '') {
            $term = '%'.trim($filters['search']).'%';
            $query->where(function ($q) use ($term) {
                $q->where('title_en', 'like', $term)
                    ->orWhere('title_tc', 'like', $term)
                    ->orWhere('excerpt_en', 'like', $term)
                    ->orWhere('excerpt_tc', 'like', $term)
                    ->orWhere('content_en', 'like', $term)
                    ->orWhere('content_tc', 'like', $term)
                    ->orWhere('slug', 'like', $term);
            });
        }

        if (isset($filters['is_featured']) && $filters['is_featured'] !== '') {
            $query->where('is_featured', (bool) $filters['is_featured']);
        }

        $query->orderByDesc('created_at');

        return $query->paginate($perPage)->withQueryString();
    }

    public function findById(int $id): ?BlogPost
    {
        return $this->model->with(['admin', 'category'])->find($id);
    }

    public function findBySlug(string $slug): ?BlogPost
    {
        return $this->model->where('slug', $slug)->with(['admin', 'category'])->first();
    }

    /**
     * Check if a slug is already used (optionally excluding a post id).
     */
    public function slugExists(string $slug, ?int $excludeId = null): bool
    {
        $query = $this->model->where('slug', $slug);
        if ($excludeId !== null) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }

    public function create(array $data): BlogPost
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): bool
    {
        return $this->model->where('id', $id)->update($data);
    }

    public function delete(int $id): bool
    {
        return $this->model->destroy($id);
    }

    /**
     * @return array{total: int, published: int, draft: int, archived: int}
     */
    public function getStatistics(): array
    {
        return [
            'total' => $this->model->count(),
            'published' => $this->model->where('status', 'published')->count(),
            'draft' => $this->model->where('status', 'draft')->count(),
            'archived' => $this->model->where('status', 'archived')->count(),
        ];
    }
}
