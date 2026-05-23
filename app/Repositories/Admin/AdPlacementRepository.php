<?php

namespace App\Repositories\Admin;

use App\Models\AdPlacement;
use Illuminate\Database\Eloquent\Collection;

class AdPlacementRepository
{
    public function __construct(
        protected AdPlacement $model
    ) {}

    /**
     * @return Collection<int, AdPlacement>
     */
    public function allOrdered(): Collection
    {
        return $this->model->newQuery()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    public function findById(int $id): ?AdPlacement
    {
        return $this->model->newQuery()->find($id);
    }

    public function update(AdPlacement $placement, array $data): AdPlacement
    {
        $placement->fill($data);
        $placement->save();

        return $placement->fresh();
    }
}
