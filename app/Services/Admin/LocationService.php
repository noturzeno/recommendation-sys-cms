<?php

namespace App\Services\Admin;

use App\Repositories\Admin\LocationRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * LocationService contains business logic for location management
 * This service handles regions, districts, and areas with hierarchy support
 * It uses LocationRepository for data operations and implements business rules
 */
class LocationService
{
    protected LocationRepository $locationRepository;

    public function __construct(LocationRepository $locationRepository)
    {
        $this->locationRepository = $locationRepository;
    }

    // Region methods
    public function getRegions(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->locationRepository->getAllRegions($filters, $perPage);
    }

    public function getRegionById(int $id): ?object
    {
        return $this->locationRepository->getRegionById($id);
    }

    public function createRegion(array $data): object
    {
        // Generate slug if not provided
        if (empty($data['slug'])) {
            $data['slug'] = $this->generateSlug($data['name'], 'regions');
        }

        return $this->locationRepository->createRegion($data);
    }

    public function updateRegion(int $id, array $data): bool
    {
        $region = $this->locationRepository->getRegionById($id);
        if (! $region) {
            throw new ValidationException('Region not found');
        }

        // Generate slug if name changed and slug not provided
        if (isset($data['name']) && ! isset($data['slug'])) {
            $data['slug'] = $this->generateSlug($data['name'], 'regions', $id);
        }

        return $this->locationRepository->updateRegion($id, $data);
    }

    public function deleteRegion(int $id): bool
    {
        $region = $this->locationRepository->getRegionById($id);
        if (! $region) {
            throw new ValidationException('Region not found');
        }

        // Check if region has districts
        if ($region->districts->count() > 0) {
            throw new ValidationException('Cannot delete region with associated districts');
        }

        return $this->locationRepository->deleteRegion($id);
    }

    public function toggleRegionStatus(int $id): bool
    {
        return $this->locationRepository->toggleRegionStatus($id);
    }

    // District methods
    public function getDistricts(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->locationRepository->getAllDistricts($filters, $perPage);
    }

    public function getDistrictById(int $id): ?object
    {
        return $this->locationRepository->getDistrictById($id);
    }

    public function createDistrict(array $data): object
    {
        // Generate slug if not provided
        if (empty($data['slug'])) {
            $data['slug'] = $this->generateSlug($data['name'], 'districts');
        }

        return $this->locationRepository->createDistrict($data);
    }

    public function updateDistrict(int $id, array $data): bool
    {
        $district = $this->locationRepository->getDistrictById($id);
        if (! $district) {
            throw new ValidationException('District not found');
        }

        // Generate slug if name changed and slug not provided
        if (isset($data['name']) && ! isset($data['slug'])) {
            $data['slug'] = $this->generateSlug($data['name'], 'districts', $id);
        }

        return $this->locationRepository->updateDistrict($id, $data);
    }

    public function deleteDistrict(int $id): bool
    {
        $district = $this->locationRepository->getDistrictById($id);
        if (! $district) {
            throw new ValidationException('District not found');
        }

        // Check if district has areas
        if ($district->areas->count() > 0) {
            throw new ValidationException('Cannot delete district with associated areas');
        }

        return $this->locationRepository->deleteDistrict($id);
    }

    public function toggleDistrictStatus(int $id): bool
    {
        return $this->locationRepository->toggleDistrictStatus($id);
    }

    // Area methods
    public function getAreas(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->locationRepository->getAllAreas($filters, $perPage);
    }

    public function getAreaById(int $id): ?object
    {
        return $this->locationRepository->getAreaById($id);
    }

    public function createArea(array $data): object
    {
        // Generate slug if not provided
        if (empty($data['slug'])) {
            $data['slug'] = $this->generateSlug($data['name'], 'areas');
        }

        return $this->locationRepository->createArea($data);
    }

    public function updateArea(int $id, array $data): bool
    {
        $area = $this->locationRepository->getAreaById($id);
        if (! $area) {
            throw new ValidationException('Area not found');
        }

        // Generate slug if name changed and slug not provided
        if (isset($data['name']) && ! isset($data['slug'])) {
            $data['slug'] = $this->generateSlug($data['name'], 'areas', $id);
        }

        return $this->locationRepository->updateArea($id, $data);
    }

    public function deleteArea(int $id): bool
    {
        $area = $this->locationRepository->getAreaById($id);
        if (! $area) {
            throw new ValidationException('Area not found');
        }

        return $this->locationRepository->deleteArea($id);
    }

    public function toggleAreaStatus(int $id): bool
    {
        return $this->locationRepository->toggleAreaStatus($id);
    }

    // Helper methods
    public function getFormData(): array
    {
        return [
            'regions' => $this->locationRepository->getAllRegionsList(),
        ];
    }

    public function getDistrictsByRegion(int $regionId): Collection
    {
        return $this->locationRepository->getDistrictsByRegion($regionId);
    }

    public function getAreasByDistrict(int $districtId): Collection
    {
        return $this->locationRepository->getAreasByDistrict($districtId);
    }

    /**
     * Generate a unique slug for the given name and table
     */
    protected function generateSlug(string $name, string $table, ?int $excludeId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;

        $modelClass = match ($table) {
            'regions' => \App\Models\Region::class,
            'districts' => \App\Models\District::class,
            'areas' => \App\Models\Area::class,
            default => throw new \InvalidArgumentException("Unknown table: {$table}"),
        };

        while ($modelClass::where('slug', $slug)
            ->when($excludeId, fn ($q) => $q->where('id', '!=', $excludeId))
            ->exists()) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
