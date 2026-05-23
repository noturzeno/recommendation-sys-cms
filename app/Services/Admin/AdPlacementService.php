<?php

namespace App\Services\Admin;

use App\Models\AdPlacement;
use App\Models\SystemSetting;
use App\Repositories\Admin\AdPlacementRepository;
use Illuminate\Database\Eloquent\Collection;

class AdPlacementService
{
    public const GOOGLE_AD_CLIENT_SETTING_KEY = 'google_ad_client';

    public function __construct(
        protected AdPlacementRepository $adPlacementRepository
    ) {}

    /**
     * @return Collection<int, AdPlacement>
     */
    public function listPlacements(): Collection
    {
        return $this->adPlacementRepository->allOrdered();
    }

    public function findPlacement(int $id): ?AdPlacement
    {
        return $this->adPlacementRepository->findById($id);
    }

    public function updatePlacement(AdPlacement $placement, array $data): AdPlacement
    {
        return $this->adPlacementRepository->update($placement, $data);
    }

    public function getGoogleAdClient(): ?string
    {
        $value = SystemSetting::get(self::GOOGLE_AD_CLIENT_SETTING_KEY, '');

        return $value !== '' ? (string) $value : null;
    }

    public function setGoogleAdClient(?string $clientId): void
    {
        SystemSetting::set(
            self::GOOGLE_AD_CLIENT_SETTING_KEY,
            $clientId ?? '',
            'string',
            'Google AdSense publisher ID (ca-pub-xxx)'
        );
        SystemSetting::clearCache();
    }
}
