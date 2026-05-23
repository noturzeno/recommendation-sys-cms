<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdPlacements\AdPlacementGlobalClientRequest;
use App\Http\Requests\Admin\AdPlacements\AdPlacementUpdateRequest;
use App\Models\AdPlacement;
use App\Services\Admin\AdPlacementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdPlacementController extends Controller
{
    public function __construct(
        protected AdPlacementService $adPlacementService
    ) {}

    public function index(): View
    {
        $placements = $this->adPlacementService->listPlacements();
        $googleAdClient = $this->adPlacementService->getGoogleAdClient() ?? '';

        return view('admin.promote.ad_placements.index', compact('placements', 'googleAdClient'));
    }

    public function updateGlobalClient(AdPlacementGlobalClientRequest $request): RedirectResponse
    {
        $this->adPlacementService->setGoogleAdClient(
            $request->validated('google_ad_client') ?: null
        );

        return redirect()
            ->route('admin.promote.ad-placements.index')
            ->with('success', 'Google AdSense client ID saved.');
    }

    public function edit(AdPlacement $adPlacement): View
    {
        return view('admin.promote.ad_placements.edit', [
            'adPlacement' => $adPlacement,
            'googleAdClient' => $this->adPlacementService->getGoogleAdClient() ?? '',
        ]);
    }

    public function update(AdPlacementUpdateRequest $request, AdPlacement $adPlacement): RedirectResponse
    {
        $this->adPlacementService->updatePlacement($adPlacement, $request->validated());

        return redirect()
            ->route('admin.promote.ad-placements.index')
            ->with('success', 'Ad placement updated.');
    }
}
