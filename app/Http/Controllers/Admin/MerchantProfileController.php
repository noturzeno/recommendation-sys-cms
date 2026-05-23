<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MerchantProfile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MerchantProfileController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        if ($request->has('draw')) {
            $search = trim((string) $request->input('search.value', ''));
            $statusFilter = (string) $request->input('status', '');
            $start = max(0, (int) $request->input('start', 0));
            $length = (int) $request->input('length', 15);
            $length = $length > 0 ? $length : 15;
            $orderColumn = (int) $request->input('order.0.column', 0);
            $orderDir = strtolower((string) $request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';

            $orderableColumns = [
                0 => 'submitted_at',
                1 => 'name_tc',
                2 => 'request_type',
                3 => 'contact_name',
                4 => 'admin_status',
                5 => 'submitted_at',
            ];
            $orderBy = $orderableColumns[$orderColumn] ?? 'submitted_at';

            $query = MerchantProfile::query();
            $recordsTotal = MerchantProfile::query()->count();

            if ($search !== '') {
                $query->where(function ($builder) use ($search): void {
                    $builder->where('name_tc', 'like', "%{$search}%")
                        ->orWhere('name_en', 'like', "%{$search}%")
                        ->orWhere('contact_name', 'like', "%{$search}%")
                        ->orWhere('contact_email', 'like', "%{$search}%")
                        ->orWhere('address_tc', 'like', "%{$search}%");
                });
            }

            $validStatuses = ['pending', 'reviewed', 'approved', 'rejected'];
            if (in_array($statusFilter, $validStatuses, true)) {
                $query->where('admin_status', $statusFilter);
            }

            $recordsFiltered = (clone $query)->count();

            $profiles = $query
                ->orderBy($orderBy, $orderDir)
                ->orderBy('id', 'desc')
                ->skip($start)
                ->take($length)
                ->get();

            $requestTypeLabels = [
                MerchantProfile::REQUEST_TYPE_NEW_SHOP => '加入新店',
                MerchantProfile::REQUEST_TYPE_UPDATE_SHOP => '更新資料',
                MerchantProfile::REQUEST_TYPE_SHOP_STATUS_CHANGE => '狀態變更',
            ];

            $statusBadge = function (string $status): string {
                return match ($status) {
                    'approved' => '<span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-800">Approved</span>',
                    'rejected' => '<span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-700">Rejected</span>',
                    'reviewed' => '<span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">Reviewed</span>',
                    default => '<span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">Pending</span>',
                };
            };

            $data = $profiles->map(function (MerchantProfile $profile) use ($requestTypeLabels, $statusBadge): array {
                return [
                    $profile->submitted_at?->format('Y-m-d H:i') ?? '—',
                    e($profile->name_tc) . ($profile->name_en ? '<br><span class="text-xs text-[#a39e98]">'.e($profile->name_en).'</span>' : ''),
                    e($requestTypeLabels[$profile->request_type] ?? $profile->request_type),
                    e($profile->contact_name ?? '—'),
                    $statusBadge($profile->admin_status ?? 'pending'),
                    '<a href="'.route('admin.merchant-profiles.show', $profile).'" class="inline-flex items-center rounded-md px-2 py-1 text-[#0075de] font-medium hover:bg-[#e8f3ff] transition-colors text-xs">查看詳情</a>',
                ];
            });

            return response()->json([
                'draw' => (int) $request->input('draw'),
                'recordsTotal' => $recordsTotal,
                'recordsFiltered' => $recordsFiltered,
                'data' => $data->values(),
            ]);
        }

        return view('admin.merchant_profiles.index');
    }

    public function show(MerchantProfile $merchantProfile): View
    {
        $merchantProfile->loadMissing('region');

        return view('admin.merchant_profiles.show', [
            'profile' => $merchantProfile,
        ]);
    }
}
