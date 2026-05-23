@extends('admin.layouts.app')

@section('title', 'Shop Promotions')
@section('page-title', 'Shop Promotions')

@section('content')
<div class="p-6">
    @include('admin.partials.breadcrumb', [
        'items' => [
            ['label' => 'Shops', 'url' => route('admin.shops.index')],
            ['label' => $shop->label, 'url' => route('admin.shops.show', $shop)],
            ['label' => 'Promotions'],
        ],
    ])

    <div class="mb-6 flex items-center justify-between mt-4">
        <div>
            <h1 class="text-xl font-semibold text-gray-900">Promotions</h1>
            <p class="text-sm text-gray-500 mt-0.5">{{ $shop->label }} — banners for 精選優惠 / featured promo sections.</p>
        </div>
        <a href="{{ route('admin.shops.show', $shop) }}" class="text-sm text-gray-500 hover:text-gray-700">← Back to shop</a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 text-sm text-green-700 bg-green-50 border border-green-200 rounded-md">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="mb-4 p-4 text-sm bg-red-50 border-l-4 border-red-500 rounded-r-md">
            <ul class="list-disc list-inside text-red-700">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="border border-gray-200 rounded-xl overflow-hidden bg-white shadow-sm mb-6">
        <div class="px-4 py-3 border-b border-gray-100 bg-gray-50">
            <h2 class="text-sm font-semibold text-gray-800">Add promotion</h2>
        </div>
        <form action="{{ route('admin.shops.promotions.store', $shop) }}" method="post" enctype="multipart/form-data" class="p-4 space-y-4">
            @csrf
            @include('admin.shops.partials.promotion-form-fields')
            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-gray-800 rounded-md hover:bg-gray-700">Add promotion</button>
        </form>
    </div>

    <div class="border border-gray-200 rounded-xl overflow-hidden bg-white shadow-sm">
        <div class="px-4 py-3 border-b border-gray-100 bg-gray-50 flex items-center justify-between">
            <h2 class="text-sm font-semibold text-gray-800">Existing promotions</h2>
            <span class="text-xs text-gray-500">{{ $promotions->count() }} total</span>
        </div>
        @if($promotions->isEmpty())
            <p class="px-4 py-8 text-sm text-gray-500 text-center">No promotions yet. Add one above.</p>
        @else
            <div class="divide-y divide-gray-100">
                @foreach($promotions as $promotion)
                    @php
                        $banner = $promotion->banner_url;
                        $bannerDisplay = $banner
                            ? (str_starts_with($banner, 'http') ? $banner : asset('storage/'.$banner))
                            : null;
                    @endphp
                    <div class="p-4">
                        <div class="flex flex-wrap gap-4 items-start justify-between mb-4">
                            <div class="flex gap-4 min-w-0">
                                @if($bannerDisplay)
                                    <img src="{{ $bannerDisplay }}" alt="" class="w-24 h-14 object-cover rounded-lg border border-gray-200 shrink-0">
                                @else
                                    <div class="w-24 h-14 rounded-lg border border-dashed border-gray-200 bg-gray-50 shrink-0 flex items-center justify-center text-xs text-gray-400">No banner</div>
                                @endif
                                <div>
                                    <p class="font-medium text-gray-900">{{ $promotion->title }}</p>
                                    <p class="text-xs text-gray-500 mt-1">
                                        Sort {{ $promotion->sort_order }}
                                        · {{ $promotion->is_active ? 'Active' : 'Inactive' }}
                                        @if($promotion->expiry_date)
                                            · Expires {{ $promotion->expiry_date->format('M j, Y') }}
                                            @if($promotion->isExpired())
                                                <span class="text-red-600 font-medium">(expired)</span>
                                            @endif
                                        @else
                                            · No expiry
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <form action="{{ route('admin.shops.promotions.destroy', [$shop, $promotion]) }}" method="post" onsubmit="return confirm('Delete this promotion?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm text-red-600 hover:text-red-800">Delete</button>
                            </form>
                        </div>
                        <details class="group">
                            <summary class="cursor-pointer text-sm text-[#0075de] font-medium list-none [&::-webkit-details-marker]:hidden">
                                Edit promotion
                            </summary>
                            <form action="{{ route('admin.shops.promotions.update', [$shop, $promotion]) }}" method="post" enctype="multipart/form-data" class="mt-4 pt-4 border-t border-gray-100 space-y-4">
                                @csrf
                                @method('PUT')
                                @include('admin.shops.partials.promotion-form-fields', ['promotion' => $promotion])
                                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-gray-800 rounded-md hover:bg-gray-700">Save changes</button>
                            </form>
                        </details>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
