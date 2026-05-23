@extends('admin.layouts.app')

@section('title', 'Merchant Submission #' . $profile->id)
@section('page-title', 'Merchant Submission')

@php
    use App\Models\MerchantProfile;
    use Illuminate\Support\Facades\Storage;

    $toPublicUrl = function (?string $path): ?string {
        if (!$path) return null;
        return str_starts_with($path, 'http://') || str_starts_with($path, 'https://')
            ? $path
            : Storage::disk('public')->url($path);
    };

    $requestTypeLabels = [
        MerchantProfile::REQUEST_TYPE_NEW_SHOP => '加入新店',
        MerchantProfile::REQUEST_TYPE_UPDATE_SHOP => '更新店舖資料',
        MerchantProfile::REQUEST_TYPE_SHOP_STATUS_CHANGE => '結業 / 裝修 / 重開',
    ];

    $triStateLabels = [
        MerchantProfile::TRI_STATE_YES => '是',
        MerchantProfile::TRI_STATE_NO => '否',
        MerchantProfile::TRI_STATE_NO_INFO => '沒有資料',
    ];

    $statusColors = [
        'approved' => 'bg-green-100 text-green-800',
        'rejected' => 'bg-red-100 text-red-700',
        'reviewed' => 'bg-blue-100 text-blue-700',
        'pending'  => 'bg-yellow-100 text-yellow-800',
    ];
    $adminStatus = $profile->admin_status ?? 'pending';
    $statusColor = $statusColors[$adminStatus] ?? $statusColors['pending'];

    $listDisplay = function (mixed $value): string {
        if (is_array($value)) {
            $parts = array_filter(array_map(fn ($v) => is_string($v) ? trim($v) : '', $value));
            return implode(', ', $parts) ?: '—';
        }
        return is_string($value) && $value !== '' ? $value : '—';
    };
@endphp

@section('content')
<div class="p-6">
    @include('admin.partials.breadcrumb', [
        'items' => [
            ['label' => 'Merchant Submissions', 'url' => route('admin.merchant-profiles.index')],
            ['label' => '#' . $profile->id . ' ' . e($profile->name_tc), 'url' => null],
        ],
    ])

    @if(session('success'))
        <div class="mb-4 p-4 text-sm rounded-lg border border-black/10 bg-[#f2f9ff] text-[rgba(0,0,0,0.95)]">
            {{ session('success') }}
        </div>
    @endif

    <div class="max-w-4xl space-y-6">

        {{-- Header meta --}}
        <div class="bg-white rounded-xl border border-black/10 p-5 shadow-[0px_4px_18px_rgba(0,0,0,0.04)] flex flex-wrap items-start justify-between gap-4">
            <div>
                <h2 class="text-lg font-semibold text-[rgba(0,0,0,0.95)]">{{ $profile->name_tc }}{{ $profile->name_en ? ' / ' . $profile->name_en : '' }}</h2>
                <p class="text-sm text-[#615d59] mt-1">
                    {{ $requestTypeLabels[$profile->request_type] ?? $profile->request_type }}
                    &middot; Submitted {{ $profile->submitted_at?->format('Y-m-d H:i') ?? 'unknown' }}
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold {{ $statusColor }}">
                    {{ ucfirst($adminStatus) }}
                </span>
                <a href="{{ route('admin.merchant-profiles.index') }}"
                   class="inline-flex items-center px-3 py-2 rounded-lg border border-black/10 text-xs font-semibold text-[#615d59] hover:bg-[#f6f5f4]">
                    ← Back to list
                </a>
            </div>
        </div>

        {{-- Basic info --}}
        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
            <h3 class="text-sm font-semibold text-[#31302e] uppercase tracking-wide mb-4">基本資料</h3>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3 text-sm">
                <div>
                    <dt class="text-xs font-medium text-[#a39e98] mb-0.5">名稱 (中文)</dt>
                    <dd class="text-[rgba(0,0,0,0.95)]">{{ $profile->name_tc ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-[#a39e98] mb-0.5">名稱 (英文)</dt>
                    <dd class="text-[rgba(0,0,0,0.95)]">{{ $profile->name_en ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-[#a39e98] mb-0.5">地區</dt>
                    <dd class="text-[rgba(0,0,0,0.95)]">{{ $profile->region?->name ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-[#a39e98] mb-0.5">主要電話</dt>
                    <dd class="text-[rgba(0,0,0,0.95)]">{{ $profile->phone_primary ?: '—' }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs font-medium text-[#a39e98] mb-0.5">地址 (中文)</dt>
                    <dd class="text-[rgba(0,0,0,0.95)]">{{ $profile->address_tc ?: '—' }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs font-medium text-[#a39e98] mb-0.5">地址 (英文)</dt>
                    <dd class="text-[rgba(0,0,0,0.95)]">{{ $profile->address_en ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-[#a39e98] mb-0.5">第二電話</dt>
                    <dd class="text-[rgba(0,0,0,0.95)]">
                        {{ $profile->phone_secondary ?: '—' }}
                        @if($profile->phone_secondary && $profile->phone_secondary_is_whatsapp)
                            <span class="ml-1 inline-flex px-1.5 py-0.5 rounded text-xs bg-green-100 text-green-700">WhatsApp</span>
                        @endif
                    </dd>
                </div>
            </dl>
        </div>

        {{-- Merchant categories --}}
        @php
            $categories = $profile->merchant_categories ?? [];
            $enabledCategories = array_filter(is_array($categories) ? $categories : [], fn ($c) => !empty($c['enabled']));
        @endphp
        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
            <h3 class="text-sm font-semibold text-[#31302e] uppercase tracking-wide mb-4">商戶 / 機的種類</h3>
            @if(count($enabledCategories) === 0)
                <p class="text-sm text-[#a39e98]">未選擇任何種類。</p>
            @else
                <div class="space-y-3">
                    @foreach($enabledCategories as $cat)
                        @php $cat = is_array($cat) ? $cat : []; @endphp
                        <div class="border border-black/10 rounded-lg p-4 bg-[#f9fafb]">
                            <p class="text-sm font-semibold text-[rgba(0,0,0,0.95)] mb-2">{{ $cat['label'] ?? '—' }}</p>
                            <dl class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                                <div>
                                    <dt class="text-[#a39e98] mb-0.5">類型</dt>
                                    <dd class="text-[#31302e]">{{ $listDisplay($cat['types'] ?? []) }}</dd>
                                </div>
                                <div>
                                    <dt class="text-[#a39e98] mb-0.5">數量</dt>
                                    <dd class="text-[#31302e]">{{ $cat['quantity'] ?: '—' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-[#a39e98] mb-0.5">服務</dt>
                                    <dd class="text-[#31302e]">{{ $listDisplay($cat['services'] ?? []) }}</dd>
                                </div>
                                <div>
                                    <dt class="text-[#a39e98] mb-0.5">其他</dt>
                                    <dd class="text-[#31302e]">{{ trim(implode('; ', array_filter([$cat['other_type'] ?? '', $cat['other_service'] ?? '']))) ?: '—' }}</dd>
                                </div>
                            </dl>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Opening hours --}}
        @php
            $hours = $profile->opening_hours ?? [];
            $enabledHours = array_filter(is_array($hours) ? $hours : [], fn ($r) => !empty($r['enabled']));
        @endphp
        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
            <h3 class="text-sm font-semibold text-[#31302e] uppercase tracking-wide mb-4">營業時間</h3>
            @if(count($enabledHours) === 0)
                <p class="text-sm text-[#a39e98]">未填寫營業時間。</p>
            @else
                <div class="space-y-2">
                    @foreach($enabledHours as $row)
                        @php $row = is_array($row) ? $row : []; @endphp
                        <div class="flex flex-wrap items-center gap-4 text-sm border-b border-black/[0.05] pb-2 last:border-b-0 last:pb-0">
                            <span class="w-20 font-medium text-[rgba(0,0,0,0.95)]">{{ $row['label'] ?? '—' }}</span>
                            @if(!empty($row['is_24_hours']))
                                <span class="text-[#615d59]">24小時</span>
                            @else
                                <span class="text-[#615d59]">
                                    {{ $row['open_time'] ?? '?' }} – {{ $row['close_time'] ?? '?' }}
                                </span>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Other info --}}
        @php $otherInfo = $profile->other_info ?? []; @endphp
        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
            <h3 class="text-sm font-semibold text-[#31302e] uppercase tracking-wide mb-4">其他資料</h3>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                @foreach([
                    'products_facilities' => '商品 / 設施',
                    'services' => '服務',
                    'offers_rewards' => '優惠及獎賞',
                    'payment_methods' => '付款方式',
                ] as $sectionKey => $sectionLabel)
                    <div>
                        <dt class="text-xs font-medium text-[#a39e98] mb-1">{{ $sectionLabel }}</dt>
                        <dd class="text-[#31302e]">{{ $listDisplay(data_get($otherInfo, "{$sectionKey}.tags", [])) }}</dd>
                        @if(data_get($otherInfo, "{$sectionKey}.other"))
                            <dd class="text-[#615d59] text-xs mt-0.5">其他: {{ data_get($otherInfo, "{$sectionKey}.other") }}</dd>
                        @endif
                    </div>
                @endforeach
            </dl>
        </div>

        {{-- Images --}}
        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
            <h3 class="text-sm font-semibold text-[#31302e] uppercase tracking-wide mb-4">上傳圖片</h3>
            @php
                $shopFrontUrl = $toPublicUrl($profile->shop_front_image_path);
                $bannerUrl = $toPublicUrl($profile->account_banner_image_path);
            @endphp
            <div class="flex flex-wrap gap-6">
                <div>
                    <p class="text-xs font-medium text-[#a39e98] mb-2">門面相片</p>
                    @if($shopFrontUrl)
                        <img src="{{ $shopFrontUrl }}" alt="Shop front" class="h-32 w-32 rounded-lg border border-black/10 object-cover bg-[#f6f5f4]">
                    @else
                        <p class="text-sm text-[#a39e98]">未上傳</p>
                    @endif
                </div>
                <div>
                    <p class="text-xs font-medium text-[#a39e98] mb-2">帳戶橫幅</p>
                    @if($bannerUrl)
                        <img src="{{ $bannerUrl }}" alt="Account banner" class="h-32 w-48 rounded-lg border border-black/10 object-cover bg-[#f6f5f4]">
                    @else
                        <p class="text-sm text-[#a39e98]">未上傳</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Contact --}}
        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
            <h3 class="text-sm font-semibold text-[#31302e] uppercase tracking-wide mb-4">提交者資料</h3>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3 text-sm">
                <div>
                    <dt class="text-xs font-medium text-[#a39e98] mb-0.5">姓名</dt>
                    <dd class="text-[rgba(0,0,0,0.95)]">{{ $profile->contact_name ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-[#a39e98] mb-0.5">電郵</dt>
                    <dd class="text-[rgba(0,0,0,0.95)]">
                        @if($profile->contact_email)
                            <a href="mailto:{{ $profile->contact_email }}" class="text-[#0075de] hover:underline">{{ $profile->contact_email }}</a>
                        @else
                            —
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-[#a39e98] mb-0.5">聯絡電話</dt>
                    <dd class="text-[rgba(0,0,0,0.95)]">{{ $profile->contact_phone ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-[#a39e98] mb-0.5">是否商戶負責人</dt>
                    <dd class="text-[rgba(0,0,0,0.95)]">{{ $profile->is_owner_contact ? '是' : '否' }}</dd>
                </div>
            </dl>
        </div>

        {{-- Supplementary info --}}
        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
            <h3 class="text-sm font-semibold text-[#31302e] uppercase tracking-wide mb-4">補充資料</h3>
            <div class="space-y-4 text-sm">
                @if($profile->merchant_overview)
                    <div>
                        <p class="text-xs font-medium text-[#a39e98] mb-1">商戶概述</p>
                        <p class="text-[rgba(0,0,0,0.95)] whitespace-pre-wrap">{{ $profile->merchant_overview }}</p>
                    </div>
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach([
                        'online_booking_status' => ['label' => '網上預訂', 'note' => 'online_booking_note'],
                        'accessibility_status' => ['label' => '無障礙設施', 'note' => 'accessibility_note'],
                        'pet_friendly_status' => ['label' => '寵物友善', 'note' => 'pet_friendly_note'],
                        'sea_view_status' => ['label' => '海景景觀', 'note' => 'sea_view_note'],
                        'parking_status' => ['label' => '泊車', 'note' => 'parking_note'],
                    ] as $stateKey => $meta)
                        <div class="flex items-start gap-3">
                            <span class="text-[#a39e98] w-24 text-xs pt-0.5">{{ $meta['label'] }}</span>
                            <div>
                                @php $triVal = $profile->{$stateKey} ?? MerchantProfile::TRI_STATE_NO_INFO; @endphp
                                <span class="inline-flex px-2 py-0.5 rounded text-xs font-medium
                                    {{ $triVal === MerchantProfile::TRI_STATE_YES ? 'bg-green-100 text-green-700' : ($triVal === MerchantProfile::TRI_STATE_NO ? 'bg-red-100 text-red-600' : 'bg-gray-100 text-gray-500') }}">
                                    {{ $triStateLabels[$triVal] ?? $triVal }}
                                </span>
                                @if($profile->{$meta['note']})
                                    <p class="text-xs text-[#615d59] mt-0.5">{{ $profile->{$meta['note']} }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                @if($profile->interest_tags || $profile->interest_other)
                    <div>
                        <p class="text-xs font-medium text-[#a39e98] mb-1">感興趣的項目</p>
                        <p class="text-[rgba(0,0,0,0.95)]">{{ $listDisplay($profile->interest_tags ?? []) }}</p>
                        @if($profile->interest_other)
                            <p class="text-xs text-[#615d59] mt-0.5">其他: {{ $profile->interest_other }}</p>
                        @endif
                    </div>
                @endif

                @if($profile->customer_tip)
                    <div>
                        <p class="text-xs font-medium text-[#a39e98] mb-1">溫馨提示</p>
                        <p class="text-[rgba(0,0,0,0.95)] whitespace-pre-wrap">{{ $profile->customer_tip }}</p>
                    </div>
                @endif

                @if($profile->internal_note)
                    <div>
                        <p class="text-xs font-medium text-[#a39e98] mb-1">留言給我們</p>
                        <p class="text-[rgba(0,0,0,0.95)] whitespace-pre-wrap">{{ $profile->internal_note }}</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Admin note --}}
        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
            <h3 class="text-sm font-semibold text-[#31302e] uppercase tracking-wide mb-3">Admin Status</h3>
            <p class="text-sm text-[#615d59] mb-1">Current status: <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold {{ $statusColor }}">{{ ucfirst($adminStatus) }}</span></p>
            <p class="text-xs text-[#a39e98]">To update status, use the database or extend this view with an update form.</p>
        </div>

    </div>
</div>
@endsection
