<?php

namespace App\Repositories\Admin;

use App\Models\Area;
use App\Models\District;
use App\Models\Region;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class LocationRepository
{
    protected Region $regionModel;

    protected District $districtModel;

    protected Area $areaModel;

    public function __construct(Region $regionModel, District $districtModel, Area $areaModel)
    {
        $this->regionModel = $regionModel;
        $this->districtModel = $districtModel;
        $this->areaModel = $areaModel;
    }

    // Region methods
    public function getAllRegions(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->regionModel->withCount(['districts', 'areas']);

        if (isset($filters['search'])) {
            $query->where('name', 'like', '%'.$filters['search'].'%');
        }

        if (isset($filters['status']) && $filters['status'] !== '') {
            $isActive = $filters['status'] === '1' || $filters['status'] === 'active';
            $query->where('is_active', $isActive);
        }

        return $query->orderBy('sort_order')
            ->orderBy('name')
            ->paginate($perPage);
    }

    public function getRegionById(int $id): ?Region
    {
        return $this->regionModel->with(['districts.areas'])->find($id);
    }

    public function createRegion(array $data): Region
    {
        return $this->regionModel->create($data);
    }

    public function updateRegion(int $id, array $data): bool
    {
        return $this->regionModel->where('id', $id)->update($data);
    }

    public function deleteRegion(int $id): bool
    {
        return $this->regionModel->destroy($id);
    }

    public function toggleRegionStatus(int $id): bool
    {
        $region = $this->regionModel->find($id);
        if (! $region) {
            return false;
        }

        return $region->update(['is_active' => ! $region->is_active]);
    }

    // District methods
    public function getAllDistricts(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->districtModel->with(['region'])->withCount('areas');

        if (isset($filters['search'])) {
            $query->where('name', 'like', '%'.$filters['search'].'%');
        }

        if (isset($filters['region_id']) && $filters['region_id'] !== '') {
            $query->where('region_id', $filters['region_id']);
        }

        if (isset($filters['status']) && $filters['status'] !== '') {
            $isActive = $filters['status'] === '1' || $filters['status'] === 'active';
            $query->where('is_active', $isActive);
        }

        return $query->orderBy('sort_order')
            ->orderBy('name')
            ->paginate($perPage);
    }

    public function getDistrictById(int $id): ?District
    {
        return $this->districtModel->with(['region', 'areas'])->find($id);
    }

    public function createDistrict(array $data): District
    {
        return $this->districtModel->create($data);
    }

    public function updateDistrict(int $id, array $data): bool
    {
        return $this->districtModel->where('id', $id)->update($data);
    }

    public function deleteDistrict(int $id): bool
    {
        return $this->districtModel->destroy($id);
    }

    public function toggleDistrictStatus(int $id): bool
    {
        $district = $this->districtModel->find($id);
        if (! $district) {
            return false;
        }

        return $district->update(['is_active' => ! $district->is_active]);
    }

    // Area methods
    public function getAllAreas(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->areaModel->with(['district.region']);

        if (isset($filters['search'])) {
            $query->where('name', 'like', '%'.$filters['search'].'%');
        }

        if (isset($filters['district_id']) && $filters['district_id'] !== '') {
            $query->where('district_id', $filters['district_id']);
        }

        if (isset($filters['region_id']) && $filters['region_id'] !== '') {
            $query->whereHas('district', function ($q) use ($filters) {
                $q->where('region_id', $filters['region_id']);
            });
        }

        if (isset($filters['status']) && $filters['status'] !== '') {
            $isActive = $filters['status'] === '1' || $filters['status'] === 'active';
            $query->where('is_active', $isActive);
        }

        return $query->orderBy('sort_order')
            ->orderBy('name')
            ->paginate($perPage);
    }

    public function getAreaById(int $id): ?Area
    {
        return $this->areaModel->with(['district.region'])->find($id);
    }

    public function createArea(array $data): Area
    {
        return $this->areaModel->create($data);
    }

    public function updateArea(int $id, array $data): bool
    {
        return $this->areaModel->where('id', $id)->update($data);
    }

    public function deleteArea(int $id): bool
    {
        return $this->areaModel->destroy($id);
    }

    public function toggleAreaStatus(int $id): bool
    {
        $area = $this->areaModel->find($id);
        if (! $area) {
            return false;
        }

        return $area->update(['is_active' => ! $area->is_active]);
    }

    // Helper methods
    public function getAllRegionsList(): Collection
    {
        return $this->regionModel->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name']);
    }

    public function getDistrictsByRegion(int $regionId): Collection
    {
        return $this->districtModel->where('region_id', $regionId)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'region_id']);
    }

    public function getAreasByDistrict(int $districtId): Collection
    {
        return $this->areaModel->where('district_id', $districtId)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'district_id']);
    }

    public function getAllDistrictsList(): Collection
    {
        return $this->districtModel->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'region_id']);
    }

    public function getAllAreasList(): Collection
    {
        return $this->areaModel->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'district_id']);
    }
}
