@php
    /** @var \Illuminate\Support\Collection<int, \App\Models\SimpleCoupon> $previewCoupons */
@endphp
<div class="mb-6 bg-white rounded-xl border border-black/10 p-4 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
    <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
        <div>
            <h3 class="text-sm font-semibold text-[#31302e]">Card grid preview</h3>
            <p class="text-xs text-[#615d59] mt-0.5">Published coupons only, ordered by sort → HIT (max 12). Matches Figma voucher cards.</p>
        </div>
        <a href="{{ route('admin.page.coupons.edit') }}" class="text-xs font-semibold text-[#0075de] hover:underline">Edit listing hero</a>
    </div>
    @if($previewCoupons->isEmpty())
        <p class="text-xs text-[#a39e98] py-6 text-center">No published coupons to preview. Publish coupons to see them here.</p>
    @else
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
            @foreach($previewCoupons as $coupon)
                @php
                    $thumb = $coupon->thumbnail_image;
                    if (is_string($thumb) && str_starts_with($thumb, '/storage/')) {
                        $thumb = \Illuminate\Support\Facades\Storage::disk('public')->url(ltrim($thumb, '/storage/'));
                    }
                    $ctaClass = $coupon->cta_type === \App\Models\SimpleCoupon::CTA_DISABLED
                        ? 'bg-[#ffc9c9] text-[#5c5c5c] cursor-default'
                        : 'bg-[#ff3131] text-white hover:brightness-95';
                @endphp
                <article class="flex flex-col rounded-2xl border-2 border-[#8c52ff] bg-white overflow-hidden text-center shadow-sm">
                    <div class="p-3 pt-4 flex-1 flex flex-col items-center gap-2">
                        @if($thumb)
                            <img src="{{ $thumb }}" alt="" class="h-[72px] w-[72px] rounded-full object-cover border border-[#8c52ff]/30" onerror="this.classList.add('hidden')">
                        @else
                            <div class="h-[72px] w-[72px] rounded-full bg-[#f6f5f4] border border-[#8c52ff]/30 flex items-center justify-center text-[10px] text-[#a39e98]">No image</div>
                        @endif
                        <h4 class="text-xs font-bold text-black line-clamp-3 leading-snug px-1">{{ $coupon->title ?: 'Untitled' }}</h4>
                        @if($coupon->brand_name)
                            <p class="text-[10px] text-[#5c5c5c] line-clamp-1">{{ $coupon->brand_name }}</p>
                        @endif
                        @if($coupon->short_description)
                            <p class="text-[10px] text-black/80 line-clamp-2">{{ $coupon->short_description }}</p>
                        @endif
                        <button type="button" class="text-[10px] text-[#0000ff] underline self-end" disabled>詳情</button>
                    </div>
                    <div class="px-3 pb-3">
                        <span class="block w-full py-1.5 rounded-full text-xs font-bold {{ $ctaClass }}">{{ $coupon->displayCtaLabel() }}</span>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>
