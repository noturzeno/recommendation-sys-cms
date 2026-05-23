@extends('admin.layouts.app')

@section('title', 'Shop Reviews')
@section('page-title', 'Shop Reviews')

@section('content')
<div class="p-6">
    @include('admin.partials.breadcrumb', [
        'items' => [
            ['label' => 'Shops', 'url' => route('admin.shops.index')],
            ['label' => $shop->label, 'url' => route('admin.shops.show', $shop)],
            ['label' => 'Reviews'],
        ]
    ])
    <div class="mb-6 flex items-center justify-between mt-4">
        <div>
            <h1 class="text-xl font-semibold text-gray-900">Reviews</h1>
            <p class="text-sm text-gray-500 mt-0.5">{{ $shop->label }}</p>
        </div>
        <a href="{{ route('admin.shops.show', $shop) }}" class="text-sm text-gray-500 hover:text-gray-700">← Back to shop</a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 text-sm text-green-700 bg-green-50 border border-green-200 rounded-md">{{ session('success') }}</div>
    @endif

    <div class="border border-gray-200 rounded-xl overflow-hidden bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">User / Date</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rating</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Comment</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($reviews as $review)
                        <tr class="hover:bg-gray-50/50">
                            <td class="px-4 py-3">
                                <span class="text-sm text-gray-900">{{ $review->customer?->name ?? 'Guest' }}</span>
                                <span class="block text-xs text-gray-500">{{ $review->created_at->format('M j, Y H:i') }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="text-sm text-amber-600">{{ $review->rating }}/5</span>
                            </td>
                            <td class="px-4 py-3 max-w-xs">
                                <p class="text-sm text-gray-700 line-clamp-2">{{ $review->comment ?: '—' }}</p>
                                @if($review->images && count($review->images))
                                    <span class="text-xs text-gray-400">{{ count($review->images) }} image(s)</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if($review->status === \App\Models\ShopReview::STATUS_APPROVED)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">Approved</span>
                                @elseif($review->status === \App\Models\ShopReview::STATUS_HIDDEN)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-600">Hidden</span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-amber-100 text-amber-800">Pending</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <button type="button" data-review-id="{{ $review->id }}" class="text-sm text-blue-600 hover:text-blue-800">Edit</button>
                            </td>
                        </tr>
                        @if($review->admin_reply)
                            <tr class="bg-blue-50/50">
                                <td colspan="4" class="px-4 py-2 text-sm text-gray-600">
                                    <span class="font-medium text-gray-700">Admin reply:</span> {{ Str::limit($review->admin_reply, 120) }}
                                </td>
                                <td class="px-4 py-2"></td>
                            </tr>
                        @endif
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-sm text-gray-500">No reviews yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($reviews->hasPages())
            <div class="px-4 py-3 border-t border-gray-100">
                {{ $reviews->links() }}
            </div>
        @endif
    </div>

    {{-- Inline edit forms per review (optional: could be modal) --}}
    @foreach($reviews as $review)
        <div id="review-{{ $review->id }}" class="mt-4 border border-gray-200 rounded-lg p-4 bg-gray-50 hidden review-edit-form">
            <h3 class="text-sm font-medium text-gray-800 mb-2">Update review #{{ $review->id }}</h3>
            <form action="{{ route('admin.shops.reviews.update', [$shop, $review]) }}" method="POST" class="space-y-3">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Status</label>
                    <select name="status" class="w-full max-w-xs px-3 py-2 text-sm border border-gray-200 rounded-md">
                        <option value="{{ \App\Models\ShopReview::STATUS_PENDING }}" {{ $review->status === \App\Models\ShopReview::STATUS_PENDING ? 'selected' : '' }}>Pending</option>
                        <option value="{{ \App\Models\ShopReview::STATUS_APPROVED }}" {{ $review->status === \App\Models\ShopReview::STATUS_APPROVED ? 'selected' : '' }}>Approved</option>
                        <option value="{{ \App\Models\ShopReview::STATUS_HIDDEN }}" {{ $review->status === \App\Models\ShopReview::STATUS_HIDDEN ? 'selected' : '' }}>Hidden</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Title</label>
                    <input type="text" name="title" value="{{ old('title', $review->title) }}" maxlength="255"
                        class="w-full px-3 py-2 text-sm border border-gray-200 rounded-md" placeholder="Review title">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Tags (comma-separated, max 5)</label>
                    <input type="text" name="tags" value="{{ old('tags', is_array($review->tags) ? implode(', ', $review->tags) : '') }}"
                        class="w-full px-3 py-2 text-sm border border-gray-200 rounded-md" placeholder="e.g. 親子, 情侶">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Visit date</label>
                        <input type="date" name="visit_date" value="{{ old('visit_date', $review->visit_date?->format('Y-m-d')) }}"
                            class="w-full px-3 py-2 text-sm border border-gray-200 rounded-md">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Helpful count</label>
                        <input type="number" name="helpful_count" min="0" value="{{ old('helpful_count', $review->helpful_count ?? 0) }}"
                            class="w-full px-3 py-2 text-sm border border-gray-200 rounded-md">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Admin reply</label>
                    <textarea name="admin_reply" rows="3" class="w-full px-3 py-2 text-sm border border-gray-200 rounded-md" placeholder="Optional reply to the customer">{{ old('admin_reply', $review->admin_reply) }}</textarea>
                </div>
                <button type="submit" class="px-3 py-1.5 text-sm font-medium text-white bg-gray-800 rounded-md hover:bg-gray-700">Save</button>
            </form>
        </div>
    @endforeach
</div>

@push('scripts')
<script>
document.querySelectorAll('[data-review-id]').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var id = this.getAttribute('data-review-id');
        var form = document.getElementById('review-' + id);
        if (form) {
            form.classList.toggle('hidden');
        }
    });
});
</script>
@endpush
@endsection
