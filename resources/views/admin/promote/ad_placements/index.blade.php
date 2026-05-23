@extends('admin.layouts.app')

@section('title', 'Ad placements')
@section('page-title', 'Ad placements')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="admin-system-card">
        <div class="admin-system-card-header px-6 py-4 border-b border-black/10">
            <h1 class="text-lg font-bold text-[rgba(0,0,0,0.95)] tracking-tight">Display ads</h1>
            <p class="text-sm text-[#615d59] mt-1">Manage Google AdSense and custom creatives per placement. Use the placement key in frontend templates.</p>
        </div>
        <div class="p-6">
            @if(session('success'))
                <div class="mb-4 p-4 text-sm bg-emerald-50 border-l-4 border-emerald-500 rounded-r-lg text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            <div class="rounded-lg border border-black/10 p-5 bg-[#fafafa] mb-8">
                <h2 class="text-sm font-semibold text-[rgba(0,0,0,0.95)] mb-1">Global Google AdSense client ID</h2>
                <p class="text-xs text-[#615d59] mb-4">Publisher ID (e.g. ca-pub-xxxxxxxxxxxxxxxx). Used with each placement’s ad slot when Google ads are enabled.</p>
                <form action="{{ route('admin.promote.ad-placements.global-client.update') }}" method="post" class="flex flex-col sm:flex-row gap-3 sm:items-end">
                    @csrf
                    <div class="flex-1 min-w-0">
                        <label for="google_ad_client" class="sr-only">Google AdSense client ID</label>
                        <input type="text" id="google_ad_client" name="google_ad_client" value="{{ old('google_ad_client', $googleAdClient) }}"
                            class="w-full px-3 py-2 border border-[#dddddd] rounded-md text-sm focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8]"
                            placeholder="ca-pub-xxxxxxxxxxxxxxxx" autocomplete="off">
                        @error('google_ad_client')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit" class="px-5 py-2 bg-[#0075de] text-white text-sm font-semibold rounded-md hover:bg-[#005bab] shrink-0">Save client ID</button>
                </form>
            </div>

            <div class="overflow-x-auto rounded-lg border border-black/10">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="bg-black/[0.03] text-left text-xs font-semibold uppercase tracking-wide text-[#615d59]">
                            <th class="px-4 py-3">Label</th>
                            <th class="px-4 py-3">Key</th>
                            <th class="px-4 py-3">Google</th>
                            <th class="px-4 py-3">Custom</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/10 bg-white">
                        @php
                            $homepagePlacements = $placements->filter(fn ($p) => str_starts_with($p->key, 'homepage_'));
                            $couponPlacements = $placements->filter(fn ($p) => str_starts_with($p->key, 'coupon_listing_'));
                            $searchResultPlacements = $placements->filter(fn ($p) => str_starts_with($p->key, 'search_result_'));
                            $guidePlacements = $placements->filter(fn ($p) => str_starts_with($p->key, 'guide_'));
                            $shopDetailPlacements = $placements->filter(fn ($p) => str_starts_with($p->key, 'shop_detail_'));
                        @endphp
                        @if($homepagePlacements->isNotEmpty())
                            <tr class="bg-[#f2f9ff]">
                                <td colspan="5" class="px-4 py-2 text-xs font-semibold uppercase tracking-wide text-[#0075de]">Homepage</td>
                            </tr>
                            @foreach($homepagePlacements as $placement)
                                @include('admin.promote.ad_placements.partials.row', ['placement' => $placement])
                            @endforeach
                        @endif
                        @if($couponPlacements->isNotEmpty())
                            <tr class="bg-[#f2f9ff]">
                                <td colspan="5" class="px-4 py-2 text-xs font-semibold uppercase tracking-wide text-[#0075de]">Coupon listing page</td>
                            </tr>
                            @foreach($couponPlacements as $placement)
                                @include('admin.promote.ad_placements.partials.row', ['placement' => $placement])
                            @endforeach
                        @endif
                        @if($searchResultPlacements->isNotEmpty())
                            <tr class="bg-[#f2f9ff]">
                                <td colspan="5" class="px-4 py-2 text-xs font-semibold uppercase tracking-wide text-[#0075de]">Search result page</td>
                            </tr>
                            @foreach($searchResultPlacements as $placement)
                                @include('admin.promote.ad_placements.partials.row', ['placement' => $placement])
                            @endforeach
                        @endif
                        @if($guidePlacements->isNotEmpty())
                            <tr class="bg-[#f2f9ff]">
                                <td colspan="5" class="px-4 py-2 text-xs font-semibold uppercase tracking-wide text-[#0075de]">Guide page</td>
                            </tr>
                            @foreach($guidePlacements as $placement)
                                @include('admin.promote.ad_placements.partials.row', ['placement' => $placement])
                            @endforeach
                        @endif
                        @if($shopDetailPlacements->isNotEmpty())
                            <tr class="bg-[#f2f9ff]">
                                <td colspan="5" class="px-4 py-2 text-xs font-semibold uppercase tracking-wide text-[#0075de]">Shop detail page</td>
                            </tr>
                            @foreach($shopDetailPlacements as $placement)
                                @include('admin.promote.ad_placements.partials.row', ['placement' => $placement])
                            @endforeach
                        @endif
                        @if($placements->isEmpty())
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-[#615d59]">No placements. Run <code class="text-xs bg-black/[0.05] px-1 rounded">php artisan db:seed --class=AdPlacementSeeder</code>.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <p class="text-xs text-[#a39e98] mt-4">If both Google and custom are enabled for one placement, your public site should define whether to show one or both (stacked).</p>
        </div>
    </div>
</div>
@endsection
