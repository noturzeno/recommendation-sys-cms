<?php

namespace App\Http\Controllers;

use App\Http\Requests\MerchantSubmissionRequest;
use App\Models\MerchantProfile;
use App\Models\Region;
use App\Services\Admin\MerchantProfileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MerchantSubmissionController extends Controller
{
    public function __construct(
        private MerchantProfileService $service
    ) {}

    public function create(): View
    {
        return view('merchant-submission.create', [
            'regions' => Region::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(['id', 'name']),
            'defaultMerchantCategories' => MerchantProfile::defaultMerchantCategories(),
            'defaultOpeningHours' => MerchantProfile::defaultOpeningHours(),
        ]);
    }

    public function store(MerchantSubmissionRequest $request): RedirectResponse
    {
        $profile = $this->service->create($request->validated());
        $profile->admin_status = 'pending';
        $profile->submitted_at = now();
        $profile->save();

        return redirect()
            ->route('merchant-submission.thanks')
            ->with('success', '感謝您的提交！我們會盡快跟進。');
    }

    public function thanks(): View
    {
        return view('merchant-submission.thanks');
    }
}
