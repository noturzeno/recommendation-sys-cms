<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>提供商戶資料 - {{ config('app.name', 'Laravel') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; background: #f6f5f4; }
    </style>
</head>
<body class="min-h-screen bg-[#f6f5f4] antialiased">

<div class="max-w-3xl mx-auto px-4 py-10">
    <div class="mb-8 text-center">
        <h1 class="text-2xl font-bold text-[rgba(0,0,0,0.95)] mb-2">提供商戶 / 機資料</h1>
        <p class="text-sm text-[#615d59]">幫助我們更準確呈現您的資料，讓更多用戶找到您。</p>
    </div>

    @if(session('error'))
        <div class="mb-6 p-4 text-sm rounded-lg border border-red-200 bg-red-50 text-red-800">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 p-4 text-sm bg-red-50 border-l-4 border-red-500 rounded-r-lg">
            <p class="font-semibold text-red-800 mb-2">請修正以下問題：</p>
            <ul class="list-disc list-inside text-red-700 space-y-0.5">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        use App\Models\MerchantProfile;

        $requestType = old('request_type', MerchantProfile::REQUEST_TYPE_NEW_SHOP);

        $listToInput = function ($value): string {
            if (is_array($value)) {
                $parts = array_filter(array_map(fn ($v) => is_string($v) ? trim($v) : '', $value));
                return implode(', ', $parts);
            }
            return is_string($value) ? $value : '';
        };

        $triStateValue = function (string $key): string {
            $value = old($key, MerchantProfile::TRI_STATE_NO_INFO);
            return is_string($value) && in_array($value, MerchantProfile::triStateOptions(), true)
                ? $value
                : MerchantProfile::TRI_STATE_NO_INFO;
        };

        $categories = old('merchant_categories', $defaultMerchantCategories);
        if (! is_array($categories) || $categories === []) {
            $categories = $defaultMerchantCategories;
        }

        $openingHours = old('opening_hours', $defaultOpeningHours);
        if (! is_array($openingHours) || $openingHours === []) {
            $openingHours = $defaultOpeningHours;
        }

        $otherInfoDefault = [
            'products_facilities' => ['tags' => [], 'other' => ''],
            'services' => ['tags' => [], 'other' => ''],
            'offers_rewards' => ['tags' => [], 'other' => ''],
            'payment_methods' => ['tags' => [], 'other' => ''],
        ];
        $otherInfo = old('other_info', $otherInfoDefault);
        if (! is_array($otherInfo)) {
            $otherInfo = $otherInfoDefault;
        }
    @endphp

    <form action="{{ route('merchant-submission.store') }}" method="post" enctype="multipart/form-data"
          class="space-y-6" id="merchantSubmissionForm">
        @csrf

        {{-- Request type --}}
        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-sm">
            <h2 class="text-base font-semibold text-[rgba(0,0,0,0.95)] mb-3">想通知我們什麼？ <span class="text-red-500">*</span></h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                @foreach([
                    MerchantProfile::REQUEST_TYPE_NEW_SHOP => '加入新店',
                    MerchantProfile::REQUEST_TYPE_UPDATE_SHOP => '更新店舖資料',
                    MerchantProfile::REQUEST_TYPE_SHOP_STATUS_CHANGE => '結業 / 裝修 / 重開',
                ] as $value => $label)
                    <label class="merchant-request-type block border rounded-xl px-4 py-3 cursor-pointer transition-all {{ $requestType === $value ? 'border-[#0075de] bg-[#f2f9ff]' : 'border-black/10 bg-white' }}">
                        <input type="radio" name="request_type" value="{{ $value }}" class="sr-only" @checked($requestType === $value)>
                        <span class="text-sm font-semibold text-[rgba(0,0,0,0.95)]">{{ $label }}</span>
                    </label>
                @endforeach
            </div>
            @error('request_type')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Basic info --}}
        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-sm">
            <h2 class="text-base font-semibold text-[rgba(0,0,0,0.95)] mb-4">基本資料</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-[#31302e] mb-1">商戶 / 機的名稱 (中文) <span class="text-red-500">*</span></label>
                    <input type="text" name="name_tc" value="{{ old('name_tc') }}"
                           class="w-full px-3 py-2 border @error('name_tc') border-red-400 @else border-black/10 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#097fe8]">
                    @error('name_tc')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#31302e] mb-1">商戶 / 機的名稱 (英文)</label>
                    <input type="text" name="name_en" value="{{ old('name_en') }}"
                           class="w-full px-3 py-2 border border-black/10 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#097fe8]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#31302e] mb-1">地區 <span class="text-red-500">*</span></label>
                    <select name="region_id" class="w-full px-3 py-2 border @error('region_id') border-red-400 @else border-black/10 @enderror rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#097fe8]">
                        <option value="">請選擇地區</option>
                        @foreach($regions as $region)
                            <option value="{{ $region->id }}" @selected((string) old('region_id') === (string) $region->id)>{{ $region->name }}</option>
                        @endforeach
                    </select>
                    @error('region_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#31302e] mb-1">主要聯絡電話</label>
                    <input type="text" name="phone_primary" value="{{ old('phone_primary') }}"
                           class="w-full px-3 py-2 border border-black/10 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#097fe8]">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-[#31302e] mb-1">地址 (中文) <span class="text-red-500">*</span></label>
                    <input type="text" name="address_tc" value="{{ old('address_tc') }}"
                           class="w-full px-3 py-2 border @error('address_tc') border-red-400 @else border-black/10 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#097fe8]">
                    @error('address_tc')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-[#31302e] mb-1">地址 (英文)</label>
                    <input type="text" name="address_en" value="{{ old('address_en') }}"
                           class="w-full px-3 py-2 border border-black/10 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#097fe8]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#31302e] mb-1">第二電話 (如適用)</label>
                    <input type="text" name="phone_secondary" value="{{ old('phone_secondary') }}"
                           class="w-full px-3 py-2 border border-black/10 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#097fe8]">
                </div>
                <div class="flex items-center gap-2 pt-6">
                    <input type="hidden" name="phone_secondary_is_whatsapp" value="0">
                    <input type="checkbox" id="phone_secondary_is_whatsapp" name="phone_secondary_is_whatsapp" value="1"
                           @checked((bool) old('phone_secondary_is_whatsapp'))
                           class="w-4 h-4 rounded border-black/20 text-[#0075de] focus:ring-[#097fe8]">
                    <label for="phone_secondary_is_whatsapp" class="text-sm text-[#615d59]">此電話為 WhatsApp</label>
                </div>
            </div>
        </div>

        {{-- Merchant categories --}}
        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-sm">
            <h2 class="text-base font-semibold text-[rgba(0,0,0,0.95)] mb-4">商戶 / 機的種類</h2>
            <div class="space-y-4">
                @foreach($categories as $idx => $category)
                    @php $category = is_array($category) ? $category : []; @endphp
                    <div class="border border-black/10 rounded-lg p-4 bg-[#f9fafb]">
                        <div class="flex items-center gap-3 mb-3">
                            <input type="hidden" name="merchant_categories[{{ $idx }}][key]" value="{{ $category['key'] ?? '' }}">
                            <input type="hidden" name="merchant_categories[{{ $idx }}][label]" value="{{ $category['label'] ?? '' }}">
                            <label class="inline-flex items-center gap-2 text-sm font-semibold text-[#31302e] cursor-pointer">
                                <input type="hidden" name="merchant_categories[{{ $idx }}][enabled]" value="0">
                                <input type="checkbox" name="merchant_categories[{{ $idx }}][enabled]" value="1"
                                       @checked((bool) ($category['enabled'] ?? false))
                                       class="w-4 h-4 rounded border-black/20 text-[#0075de]">
                                {{ $category['label'] ?? 'Category' }}
                            </label>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-[#615d59] mb-1">類型 (以逗號分隔)</label>
                                <input type="text" name="merchant_categories[{{ $idx }}][types]"
                                       value="{{ old("merchant_categories.{$idx}.types", $listToInput($category['types'] ?? [])) }}"
                                       class="w-full px-3 py-2 border border-black/10 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#097fe8]">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-[#615d59] mb-1">數量</label>
                                <input type="text" name="merchant_categories[{{ $idx }}][quantity]"
                                       value="{{ old("merchant_categories.{$idx}.quantity", $category['quantity'] ?? '') }}"
                                       class="w-full px-3 py-2 border border-black/10 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#097fe8]">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-[#615d59] mb-1">服務 (以逗號分隔)</label>
                                <input type="text" name="merchant_categories[{{ $idx }}][services]"
                                       value="{{ old("merchant_categories.{$idx}.services", $listToInput($category['services'] ?? [])) }}"
                                       class="w-full px-3 py-2 border border-black/10 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#097fe8]">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-[#615d59] mb-1">其他補充</label>
                                <input type="text" name="merchant_categories[{{ $idx }}][other_type]"
                                       value="{{ old("merchant_categories.{$idx}.other_type", $category['other_type'] ?? '') }}"
                                       placeholder="類型其他"
                                       class="w-full px-3 py-2 border border-black/10 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#097fe8] mb-2">
                                <input type="text" name="merchant_categories[{{ $idx }}][other_service]"
                                       value="{{ old("merchant_categories.{$idx}.other_service", $category['other_service'] ?? '') }}"
                                       placeholder="服務其他"
                                       class="w-full px-3 py-2 border border-black/10 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#097fe8]">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Opening hours --}}
        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-sm">
            <h2 class="text-base font-semibold text-[rgba(0,0,0,0.95)] mb-4">營業時間</h2>
            <div class="space-y-3">
                @foreach($openingHours as $idx => $row)
                    @php $row = is_array($row) ? $row : []; @endphp
                    <div class="border border-black/10 rounded-lg p-3 flex flex-wrap items-center gap-3 bg-[#f9fafb]">
                        <input type="hidden" name="opening_hours[{{ $idx }}][day_key]" value="{{ $row['day_key'] ?? '' }}">
                        <input type="hidden" name="opening_hours[{{ $idx }}][label]" value="{{ $row['label'] ?? '' }}">
                        <span class="w-20 text-sm font-medium text-[#31302e]">{{ $row['label'] ?? 'Day' }}</span>
                        <label class="inline-flex items-center gap-1.5 text-sm text-[#615d59] cursor-pointer">
                            <input type="hidden" name="opening_hours[{{ $idx }}][enabled]" value="0">
                            <input type="checkbox" name="opening_hours[{{ $idx }}][enabled]" value="1"
                                   @checked((bool) ($row['enabled'] ?? false))
                                   class="w-4 h-4 rounded border-black/20 text-[#0075de]">
                            啟用
                        </label>
                        <label class="inline-flex items-center gap-1.5 text-sm text-[#615d59] cursor-pointer">
                            <input type="hidden" name="opening_hours[{{ $idx }}][is_24_hours]" value="0">
                            <input type="checkbox" name="opening_hours[{{ $idx }}][is_24_hours]" value="1"
                                   @checked((bool) ($row['is_24_hours'] ?? false))
                                   class="w-4 h-4 rounded border-black/20 text-[#0075de]">
                            24小時
                        </label>
                        <input type="time" name="opening_hours[{{ $idx }}][open_time]"
                               value="{{ old("opening_hours.{$idx}.open_time", $row['open_time'] ?? '') }}"
                               class="px-2 py-1.5 border border-black/10 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#097fe8]">
                        <span class="text-[#a39e98]">–</span>
                        <input type="time" name="opening_hours[{{ $idx }}][close_time]"
                               value="{{ old("opening_hours.{$idx}.close_time", $row['close_time'] ?? '') }}"
                               class="px-2 py-1.5 border border-black/10 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#097fe8]">
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Other info --}}
        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-sm">
            <h2 class="text-base font-semibold text-[rgba(0,0,0,0.95)] mb-4">其他資料</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach([
                    'products_facilities' => '商品 / 設施',
                    'services' => '服務',
                    'offers_rewards' => '優惠及獎賞',
                    'payment_methods' => '付款方式',
                ] as $sectionKey => $sectionLabel)
                    <div>
                        <label class="block text-sm font-medium text-[#31302e] mb-1">{{ $sectionLabel }} (標籤以逗號分隔)</label>
                        <input type="text" name="other_info[{{ $sectionKey }}][tags]"
                               value="{{ old("other_info.{$sectionKey}.tags", $listToInput(data_get($otherInfo, "{$sectionKey}.tags", []))) }}"
                               class="w-full px-3 py-2 border border-black/10 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#097fe8] mb-2">
                        <input type="text" name="other_info[{{ $sectionKey }}][other]"
                               value="{{ old("other_info.{$sectionKey}.other", data_get($otherInfo, "{$sectionKey}.other", '')) }}"
                               placeholder="其他（請列明）"
                               class="w-full px-3 py-2 border border-black/10 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#097fe8]">
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Images --}}
        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-sm">
            <h2 class="text-base font-semibold text-[rgba(0,0,0,0.95)] mb-4">圖片上傳 <span class="text-xs font-normal text-[#615d59]">(最大 2MB，JPG / PNG / WebP)</span></h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-[#31302e] mb-1">門面相片</label>
                    <input type="file" id="shop_front_image" name="shop_front_image" accept=".jpg,.jpeg,.png,.webp"
                           class="block w-full text-sm border border-black/10 rounded-lg px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-[#097fe8]">
                    <div id="shop-front-preview-wrap" class="mt-3 hidden">
                        <div class="relative inline-block">
                            <img id="shop-front-preview" src="" alt="" class="h-24 w-24 rounded-lg border border-black/10 object-cover bg-[#f6f5f4]">
                            <button type="button" id="shop-front-remove-btn"
                                    class="absolute -top-2 -right-2 bg-red-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center leading-none">×</button>
                        </div>
                    </div>
                    @error('shop_front_image')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#31302e] mb-1">帳戶橫幅圖片</label>
                    <input type="file" id="account_banner_image" name="account_banner_image" accept=".jpg,.jpeg,.png,.webp"
                           class="block w-full text-sm border border-black/10 rounded-lg px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-[#097fe8]">
                    <div id="account-banner-preview-wrap" class="mt-3 hidden">
                        <div class="relative inline-block">
                            <img id="account-banner-preview" src="" alt="" class="h-24 w-24 rounded-lg border border-black/10 object-cover bg-[#f6f5f4]">
                            <button type="button" id="account-banner-remove-btn"
                                    class="absolute -top-2 -right-2 bg-red-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center leading-none">×</button>
                        </div>
                    </div>
                    @error('account_banner_image')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        {{-- Contact --}}
        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-sm">
            <h2 class="text-base font-semibold text-[rgba(0,0,0,0.95)] mb-4">您的資料</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-[#31302e] mb-1">您的姓名</label>
                    <input type="text" name="contact_name" value="{{ old('contact_name') }}"
                           class="w-full px-3 py-2 border border-black/10 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#097fe8]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#31302e] mb-1">您的電郵</label>
                    <input type="email" name="contact_email" value="{{ old('contact_email') }}"
                           class="w-full px-3 py-2 border @error('contact_email') border-red-400 @else border-black/10 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#097fe8]">
                    @error('contact_email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="flex items-center gap-2">
                    <input type="hidden" name="is_owner_contact" value="0">
                    <input type="checkbox" id="is_owner_contact" name="is_owner_contact" value="1"
                           @checked((bool) old('is_owner_contact'))
                           class="w-4 h-4 rounded border-black/20 text-[#0075de]">
                    <label for="is_owner_contact" class="text-sm text-[#31302e] cursor-pointer">您是商戶 / 機的負責人嗎？</label>
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#31302e] mb-1">聯絡電話</label>
                    <input type="text" name="contact_phone" value="{{ old('contact_phone') }}"
                           class="w-full px-3 py-2 border border-black/10 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#097fe8]">
                </div>
            </div>
        </div>

        {{-- Supplementary info --}}
        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-sm">
            <h2 class="text-base font-semibold text-[rgba(0,0,0,0.95)] mb-4">補充資料</h2>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-[#31302e] mb-1">商戶概述 (最多 500 字)</label>
                    <textarea name="merchant_overview" maxlength="500" rows="4"
                              class="w-full px-3 py-2 border border-black/10 rounded-lg text-sm resize-y focus:outline-none focus:ring-2 focus:ring-[#097fe8]">{{ old('merchant_overview') }}</textarea>
                </div>

                @foreach([
                    'online_booking_status' => ['label' => '網上預訂', 'note' => 'online_booking_note'],
                    'accessibility_status' => ['label' => '無障礙設施', 'note' => 'accessibility_note'],
                    'pet_friendly_status' => ['label' => '寵物友善', 'note' => 'pet_friendly_note'],
                    'sea_view_status' => ['label' => '海景景觀', 'note' => 'sea_view_note'],
                    'parking_status' => ['label' => '泊車', 'note' => 'parking_note'],
                ] as $stateKey => $meta)
                    @php $currentTriState = $triStateValue($stateKey); @endphp
                    <div class="border border-black/10 rounded-lg p-3">
                        <div class="flex flex-wrap items-center gap-3 mb-2">
                            <span class="text-sm font-medium text-[#31302e] w-24">{{ $meta['label'] }}</span>
                            <div class="tri-state-group inline-flex rounded-lg border border-black/10 overflow-hidden" data-input="{{ $stateKey }}">
                                @foreach([
                                    MerchantProfile::TRI_STATE_NO_INFO => '沒有資料',
                                    MerchantProfile::TRI_STATE_YES => '是',
                                    MerchantProfile::TRI_STATE_NO => '否',
                                ] as $stateValue => $stateLabel)
                                    <button type="button"
                                            class="tri-state-option px-4 py-1.5 text-sm border-r border-black/10 last:border-r-0 transition-colors {{ $currentTriState === $stateValue ? 'bg-[#0075de] text-white' : 'bg-white text-[#31302e] hover:bg-[#f6f5f4]' }}"
                                            data-value="{{ $stateValue }}">{{ $stateLabel }}</button>
                                @endforeach
                            </div>
                        </div>
                        <input type="hidden" name="{{ $stateKey }}" value="{{ $currentTriState }}">
                        <input type="text" name="{{ $meta['note'] }}" value="{{ old($meta['note']) }}"
                               placeholder="(可提供更多資料)"
                               class="w-full px-3 py-2 border border-black/10 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#097fe8]">
                    </div>
                @endforeach

                <div>
                    <label class="block text-sm font-medium text-[#31302e] mb-1">你感興趣的項目 (以逗號分隔)</label>
                    <input type="text" name="interest_tags" value="{{ old('interest_tags') }}"
                           class="w-full px-3 py-2 border border-black/10 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#097fe8] mb-2">
                    <input type="text" name="interest_other" value="{{ old('interest_other') }}"
                           placeholder="其他（請列明）"
                           class="w-full px-3 py-2 border border-black/10 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#097fe8]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#31302e] mb-1">溫馨提示 (最多 500 字)</label>
                    <textarea name="customer_tip" maxlength="500" rows="3"
                              class="w-full px-3 py-2 border border-black/10 rounded-lg text-sm resize-y focus:outline-none focus:ring-2 focus:ring-[#097fe8]">{{ old('customer_tip') }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#31302e] mb-1">還有什麼想告訴我們？</label>
                    <textarea name="internal_note" maxlength="2000" rows="4"
                              class="w-full px-3 py-2 border border-black/10 rounded-lg text-sm resize-y focus:outline-none focus:ring-2 focus:ring-[#097fe8]">{{ old('internal_note') }}</textarea>
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-3 pb-8">
            <button type="submit"
                    class="px-8 py-3 bg-[#0075de] text-white text-sm font-semibold rounded-xl hover:bg-[#005bab] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2 transition-colors">
                提交資料
            </button>
        </div>
    </form>
</div>

<script>
(function () {
    document.querySelectorAll('.merchant-request-type').forEach(function (card) {
        card.addEventListener('click', function () {
            document.querySelectorAll('.merchant-request-type').forEach(function (node) {
                node.classList.remove('border-[#0075de]', 'bg-[#f2f9ff]');
                node.classList.add('border-black/10', 'bg-white');
            });
            card.classList.remove('border-black/10', 'bg-white');
            card.classList.add('border-[#0075de]', 'bg-[#f2f9ff]');
            var input = card.querySelector('input[type="radio"]');
            if (input) input.checked = true;
        });
    });

    document.querySelectorAll('.tri-state-group').forEach(function (group) {
        var hiddenInput = document.querySelector('input[name="' + group.dataset.input + '"]');
        group.addEventListener('click', function (e) {
            var option = e.target.closest('.tri-state-option');
            if (!option || !hiddenInput) return;
            hiddenInput.value = option.dataset.value || 'no_info';
            group.querySelectorAll('.tri-state-option').forEach(function (btn) {
                btn.classList.remove('bg-[#0075de]', 'text-white');
                btn.classList.add('bg-white', 'text-[#31302e]', 'hover:bg-[#f6f5f4]');
            });
            option.classList.remove('bg-white', 'text-[#31302e]', 'hover:bg-[#f6f5f4]');
            option.classList.add('bg-[#0075de]', 'text-white');
        });
    });

    function setupImageUpload(inputId, previewWrapId, previewId, removeBtnId) {
        var input = document.getElementById(inputId);
        var wrap = document.getElementById(previewWrapId);
        var img = document.getElementById(previewId);
        var removeBtn = document.getElementById(removeBtnId);
        var objectUrl = null;

        input.addEventListener('change', function () {
            if (objectUrl) { URL.revokeObjectURL(objectUrl); objectUrl = null; }
            var file = input.files && input.files[0] ? input.files[0] : null;
            if (!file) { wrap.classList.add('hidden'); return; }
            objectUrl = URL.createObjectURL(file);
            img.src = objectUrl;
            wrap.classList.remove('hidden');
        });

        removeBtn.addEventListener('click', function () {
            if (objectUrl) { URL.revokeObjectURL(objectUrl); objectUrl = null; }
            var dt = new DataTransfer();
            input.files = dt.files;
            img.src = '';
            wrap.classList.add('hidden');
        });
    }

    setupImageUpload('shop_front_image', 'shop-front-preview-wrap', 'shop-front-preview', 'shop-front-remove-btn');
    setupImageUpload('account_banner_image', 'account-banner-preview-wrap', 'account-banner-preview', 'account-banner-remove-btn');
})();
</script>
</body>
</html>
