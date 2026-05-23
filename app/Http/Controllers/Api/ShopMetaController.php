<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Shop\ShopListingTaxonomyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ShopMetaController extends Controller
{
    public function __construct(
        protected ShopListingTaxonomyService $taxonomyService
    ) {}

    /**
     * Tabs (marketplace root categories) and 機種 filters for the shop listing page.
     */
    public function index(Request $request): JsonResponse
    {
        $tabId = $request->query('tab_id');
        $rootTabId = is_numeric($tabId) ? (int) $tabId : null;

        return response()->json([
            'tabs' => $this->taxonomyService->listingTabs(),
            'machine_types' => $this->taxonomyService->machineTypesForTab($rootTabId),
            'amenity_options' => $this->taxonomyService->amenityOptionsForTab($rootTabId),
            'max_tabs' => ShopListingTaxonomyService::MAX_LISTING_TABS,
        ]);
    }
}
