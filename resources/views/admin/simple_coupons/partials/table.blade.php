<div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead>
                <tr class="border-b border-gray-200 bg-gray-50 text-left text-gray-500">
                    <th class="px-6 py-3 text-xs font-semibold uppercase tracking-wide">Title</th>
                    <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wide">Categories</th>
                    <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wide">Status</th>
                    <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wide">Expires</th>
                    <th class="px-6 py-3 text-xs font-semibold uppercase tracking-wide text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($coupons as $coupon)
                    <tr class="border-b border-gray-100 even:bg-gray-50/70 hover:bg-gray-100/80 transition-colors">
                        <td class="px-6 py-4 font-medium text-gray-900">
                            <button type="button"
                                class="text-left text-[#0075de] hover:underline font-medium"
                                data-coupon-preview>
                                {{ $coupon->title ?: '—' }}
                            </button>
                            @if($coupon->short_description)
                                <p class="mt-1 text-xs text-gray-500 line-clamp-2">{{ $coupon->short_description }}</p>
                            @endif
                            @php
                                $previewPayload = [
                                    'title' => $coupon->title ?: 'Coupon',
                                    'short_description' => $coupon->short_description,
                                    'thumbnail_image' => $coupon->thumbnail_image,
                                    'content_html' => $coupon->content_html,
                                    'expires_at' => $coupon->expires_at?->format('Y-m-d H:i'),
                                    'status' => $coupon->status,
                                ];
                            @endphp
                            <script type="application/json" data-coupon-preview-payload>
                                {!! json_encode($previewPayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
                            </script>
                        </td>
                        <td class="px-5 py-4 text-gray-600">{{ $coupon->categories->pluck('label')->join(', ') ?: '—' }}</td>
                        <td class="px-5 py-4">
                            @if($coupon->status === \App\Models\SimpleCoupon::STATUS_PUBLISHED)
                                <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-800">Published</span>
                            @else
                                <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-900">Draft</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-gray-600">{{ $coupon->expires_at?->format('Y-m-d H:i') ?? '—' }}</td>
                        <td class="px-6 py-4 text-right whitespace-nowrap">
                            <a href="{{ route('admin.simple_coupons.edit', $coupon) }}" class="inline-flex items-center rounded-md px-2 py-1 text-[#0075de] font-medium hover:bg-[#e8f3ff] transition-colors">Edit</a>
                            <form action="{{ route('admin.simple_coupons.destroy', $coupon) }}" method="post" class="inline js-delete-coupon-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center rounded-md px-2 py-1 text-red-600 font-medium hover:bg-red-50 transition-colors">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">No coupons yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($coupons->hasPages())
        <div class="px-6 py-3 border-t border-gray-200">
            {{ $coupons->links() }}
        </div>
    @endif
</div>
