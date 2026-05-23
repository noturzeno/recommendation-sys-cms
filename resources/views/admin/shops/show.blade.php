@extends('admin.layouts.app')

@section('title', 'Shop Detail')
@section('page-title', 'Shop Detail')

@section('content')
@php
    $mainImage = $shop->gallery->sortBy('sort_order')->first();
    $mainImageUrl = $mainImage
        ? (str_starts_with($mainImage->image_url, 'http') ? $mainImage->image_url : asset('storage/'.$mainImage->image_url))
        : null;
@endphp
<div class="p-6 w-full">
    @include('admin.partials.breadcrumb', ['items' => [['label' => 'Shops', 'url' => route('admin.shops.index')], ['label' => $shop->label]]])
    @if(session('success'))
        <div class="mb-4 p-3 text-sm text-green-700 bg-green-50 border border-green-200 rounded-md">{{ session('success') }}</div>
    @endif
    <div class="flex flex-col lg:flex-row gap-6 mt-4">
        <div class="flex-1 min-w-0 max-w-4xl">
            {{-- Hero / header --}}
            <div class="mb-6 rounded-xl overflow-hidden bg-white border border-gray-200 shadow-sm">
                <div class="flex flex-col sm:flex-row">
                    <div class="sm:w-48 shrink-0 aspect-video sm:aspect-square bg-gray-100">
                        @if($mainImageUrl)
                            <img src="{{ $mainImageUrl }}" alt="" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14"/></svg>
                            </div>
                        @endif
                    </div>
                    <div class="flex-1 p-4 sm:p-5 flex flex-col justify-between min-h-[120px]">
                        <div>
                            <h1 class="text-xl font-semibold text-gray-900">{{ $shop->label }}</h1>
                            @if($shop->slug)
                                <p class="text-sm text-gray-500 mt-0.5 font-mono">{{ $shop->slug }}</p>
                            @endif
                            <div class="flex flex-wrap items-center gap-2 mt-3">
                                @if($shop->category)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-700">{{ $shop->category->label }}</span>
                                @endif
                                @if($shop->is_active)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">Active</span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-600">Inactive</span>
                                @endif
                                @if($shop->is_recommended)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-amber-100 text-amber-800">Recommended</span>
                                @endif
                                @if($shop->is_sponsored)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">Sponsored</span>
                                @endif
                            </div>
                        </div>
                        <div class="flex items-center gap-2 mt-4 pt-4 border-t border-gray-100">
                            <a href="{{ route('admin.shops.edit', $shop) }}" class="px-4 py-2 text-sm font-medium text-white bg-gray-800 rounded-md hover:bg-gray-700">Edit shop</a>
                            <a href="{{ route('admin.shops.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← Back to list</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="border border-gray-200 rounded-xl overflow-hidden bg-white shadow-sm">
                <div class="px-4 py-3 border-b border-gray-100 bg-gray-50">
                    <h2 class="text-sm font-semibold text-gray-800">Listing card</h2>
                </div>
                <div class="p-4 grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4">
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Card badge</p>
                        <p class="text-sm text-gray-900">{{ $shop->card_badge ?: '—' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Listing sort order</p>
                        <p class="text-sm text-gray-900">{{ $shop->listing_sort_order }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Promo highlights</p>
                        @php
                            $promoLines = array_values(array_filter([$shop->promo_highlight, $shop->promo_highlight_2]));
                        @endphp
                        @if($promoLines === [])
                            <p class="text-sm text-gray-900">—</p>
                        @else
                            <div class="flex flex-wrap gap-2">
                                @foreach($promoLines as $line)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-700">{{ $line }}</span>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Recommended</p>
                        @if($shop->is_recommended)
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-amber-100 text-amber-800">Yes</span>
                        @else
                            <span class="text-sm text-gray-900">No</span>
                        @endif
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Sponsored listing</p>
                        @if($shop->is_sponsored)
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">Yes (order {{ $shop->sponsorship_sort_order }})</span>
                        @else
                            <span class="text-sm text-gray-900">No</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                {{-- Basic info (6+6) --}}
                <div class="border border-gray-200 rounded-xl overflow-hidden bg-white shadow-sm">
                    <div class="px-4 py-3 border-b border-gray-100 bg-gray-50">
                        <h2 class="text-sm font-semibold text-gray-800">Basic info</h2>
                    </div>
                    <div class="p-4 grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4">
                        <div>
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Category</p>
                            <p class="text-sm text-gray-900">{{ $shop->category?->label ?? '—' }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Status</p>
                            @if($shop->is_active)
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">Active</span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-600">Inactive</span>
                            @endif
                        </div>
                        <div>
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Rating</p>
                            <p class="text-sm text-gray-900">{{ $shop->rating_avg !== null ? number_format($shop->rating_avg, 1) . ' / 5' : '—' }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Price range</p>
                            <p class="text-sm text-gray-900">{{ $shop->price_range_display ?: '—' }}</p>
                        </div>
                    </div>
                </div>

                {{-- Gallery thumbnails --}}
                @if($shop->gallery->isNotEmpty())
                    <div class="border border-gray-200 rounded-xl overflow-hidden bg-white shadow-sm">
                        <div class="px-4 py-3 border-b border-gray-100 bg-gray-50 flex items-center justify-between">
                            <h2 class="text-sm font-semibold text-gray-800">Gallery</h2>
                            <span class="text-xs text-gray-500">{{ $shop->gallery->count() }} image(s)</span>
                        </div>
                        <div class="p-4 flex flex-wrap gap-3">
                            @foreach($shop->gallery->sortBy('sort_order') as $index => $gallery)
                                @php
                                    $imgUrl = str_starts_with($gallery->image_url, 'http') ? $gallery->image_url : asset('storage/'.$gallery->image_url);
                                @endphp
                                <div class="relative group">
                                    <img src="{{ $imgUrl }}" alt="" class="w-20 h-20 object-cover rounded-lg border border-gray-200">
                                    @if($index === 0)
                                        <span class="absolute bottom-0 left-0 right-0 text-center text-[10px] bg-gray-800 text-white rounded-b-lg py-0.5">Main</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if($shop->description)
                    <div class="border border-gray-200 rounded-xl overflow-hidden bg-white shadow-sm">
                        <div class="px-4 py-3 border-b border-gray-100 bg-gray-50">
                            <h2 class="text-sm font-semibold text-gray-800">Description</h2>
                        </div>
                        <div class="p-4">
                            <p class="text-sm text-gray-700 whitespace-pre-line leading-relaxed">{{ $shop->description }}</p>
                        </div>
                    </div>
                @endif

                {{-- Location & hours (6+6) --}}
                <div class="border border-gray-200 rounded-xl overflow-hidden bg-white shadow-sm">
                    <div class="px-4 py-3 border-b border-gray-100 bg-gray-50">
                        <h2 class="text-sm font-semibold text-gray-800">Location & hours</h2>
                    </div>
                    <div class="p-4 grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4">
                        <div>
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Address</p>
                            <p class="text-sm text-gray-900">{{ $shop->address ?: '—' }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Phone</p>
                            <p class="text-sm text-gray-900">{{ $shop->phone ?: '—' }}</p>
                        </div>
                        <div class="sm:col-span-2">
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Business hours</p>
                            <p class="text-sm text-gray-900 whitespace-pre-line">{{ $shop->business_hours ?: '—' }}</p>
                        </div>
                        @if($shop->google_map_url)
                            <div class="sm:col-span-2">
                                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Google Map</p>
                                <a href="{{ $shop->google_map_url }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1 text-sm text-blue-600 hover:text-blue-800">
                                    View on map
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Sub-categories --}}
                @if($shop->categories->isNotEmpty())
                    <div class="border border-gray-200 rounded-xl overflow-hidden bg-white shadow-sm">
                        <div class="px-4 py-3 border-b border-gray-100 bg-gray-50">
                            <h2 class="text-sm font-semibold text-gray-800">Sub-categories</h2>
                        </div>
                        <div class="p-4">
                            <div class="flex flex-wrap gap-2">
                                @foreach($shop->categories as $cat)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-gray-100 text-gray-700">{{ $cat->label }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Amenities --}}
                @if($shop->filterOptions->isNotEmpty())
                    <div class="border border-gray-200 rounded-xl overflow-hidden bg-white shadow-sm">
                        <div class="px-4 py-3 border-b border-gray-100 bg-gray-50">
                            <h2 class="text-sm font-semibold text-gray-800">Amenities</h2>
                        </div>
                        <div class="p-4">
                            <div class="flex flex-wrap gap-2">
                                @foreach($shop->filterOptions as $opt)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-blue-50 text-blue-700 border border-blue-100">{{ $opt->label }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Content tabs (6+6 when multiple) --}}
                @if($shop->content_details || $shop->content_important_info || $shop->content_activities)
                    <div class="border border-gray-200 rounded-xl overflow-hidden bg-white shadow-sm">
                        <div class="px-4 py-3 border-b border-gray-100 bg-gray-50">
                            <h2 class="text-sm font-semibold text-gray-800">Content tabs</h2>
                        </div>
                        <div class="p-4 grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
                            @if($shop->content_details)
                                <div class="md:col-span-2">
                                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Details (详情)</p>
                                    <p class="text-sm text-gray-700 whitespace-pre-line leading-relaxed">{{ $shop->content_details }}</p>
                                </div>
                            @endif
                            @if($shop->content_important_info)
                                <div>
                                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Important info (须知)</p>
                                    <p class="text-sm text-gray-700 whitespace-pre-line leading-relaxed">{{ $shop->content_important_info }}</p>
                                </div>
                            @endif
                            @if($shop->content_activities)
                                <div>
                                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Activities (活动)</p>
                                    <p class="text-sm text-gray-700 whitespace-pre-line leading-relaxed">{{ $shop->content_activities }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                {{-- Products table --}}
                @if($shop->products->isNotEmpty())
                    <div class="border border-gray-200 rounded-xl overflow-hidden bg-white shadow-sm">
                        <div class="px-4 py-3 border-b border-gray-100 bg-gray-50 flex items-center justify-between">
                            <h2 class="text-sm font-semibold text-gray-800">Products / ticket types</h2>
                            <span class="text-xs text-gray-500">{{ $shop->products->count() }} item(s)</span>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wide">Name</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wide">Original</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wide">Promo</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wide">Stock</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 bg-white">
                                    @foreach($shop->products as $product)
                                        <tr class="hover:bg-gray-50/50">
                                            <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $product->name }}</td>
                                            <td class="px-4 py-3 text-sm text-gray-600 text-right">{{ $product->original_price !== null ? number_format($product->original_price, 2) : '—' }}</td>
                                            <td class="px-4 py-3 text-sm text-gray-600 text-right">{{ $product->promo_price !== null ? number_format($product->promo_price, 2) : '—' }}</td>
                                            <td class="px-4 py-3 text-sm text-gray-600 text-right">{{ $product->stock !== null ? $product->stock : '—' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Sidebar --}}
        <aside class="lg:w-72 shrink-0">
            <div class="border border-gray-200 rounded-xl overflow-hidden bg-white shadow-sm sticky top-4">
                <div class="px-4 py-3 border-b border-gray-100 bg-gray-50">
                    <h2 class="text-sm font-semibold text-gray-800">Summary</h2>
                </div>
                <ul class="divide-y divide-gray-100">
                    <li class="flex items-center justify-between px-4 py-3">
                        <span class="text-sm text-gray-600">Gallery images</span>
                        <span class="text-sm font-semibold text-gray-900">{{ $shop->gallery_count ?? $shop->gallery->count() }}</span>
                    </li>
                    <li class="flex items-center justify-between px-4 py-3">
                        <span class="text-sm text-gray-600">Promotions</span>
                        <a href="{{ route('admin.shops.promotions.index', $shop) }}" class="text-sm font-semibold text-blue-600 hover:text-blue-800">
                            {{ $shop->promotions_count ?? $shop->promotions->count() }}
                            <span class="text-gray-400">→</span>
                        </a>
                    </li>
                    <li class="flex items-center justify-between px-4 py-3">
                        <span class="text-sm text-gray-600">Reviews</span>
                        <a href="{{ route('admin.shops.reviews.index', $shop) }}" class="text-sm font-semibold text-blue-600 hover:text-blue-800">
                            {{ $shop->reviews_count ?? $shop->reviews->count() }}
                            <span class="text-gray-400">→</span>
                        </a>
                    </li>
                </ul>
                <div class="px-4 py-3 border-t border-gray-100 bg-gray-50/50 space-y-2">
                    <a href="{{ route('admin.shops.promotions.index', $shop) }}" class="block text-sm text-blue-600 hover:text-blue-800 font-medium">Manage promotions →</a>
                    <a href="{{ route('admin.shops.reviews.index', $shop) }}" class="block text-sm text-blue-600 hover:text-blue-800 font-medium">Manage reviews →</a>
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection
