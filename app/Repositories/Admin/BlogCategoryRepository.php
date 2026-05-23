<?php

namespace App\Repositories\Admin;

use App\Models\BlogCategory;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class BlogCategoryRepository
{
    public function __construct(
        protected BlogCategory $model
    ) {}

    /**
     * @param  array<string, mixed>  $filters
     */
    public function getAll(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->newQuery()->withCount('blogPosts')->orderBy('sort_order')->orderBy('id');

        if (isset($filters['search']) && trim($filters['search']) !== '') {
            $term = '%'.trim($filters['search']).'%';
            $query->where('name_en', 'like', $term);
        }

        if (isset($filters['is_active']) && $filters['is_active'] !== '') {
            $query->where('is_active', (bool) $filters['is_active']);
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function findById(int $id): ?BlogCategory
    {
        return $this->model->withCount('blogPosts')->find($id);
    }

    public function findBySlug(string $slug): ?BlogCategory
    {
        return $this->model->where('slug', $slug)->first();
    }

    /**
     * Active categories for dropdowns (blog post form).
     *
     * @return Collection<int, BlogCategory>
     */
    public function getActiveForSelect(): Collection
    {
        return $this->model->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['id', 'name_en', 'slug']);
    }

    public function create(array $data): BlogCategory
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
}
