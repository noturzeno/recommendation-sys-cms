@if ($paginator->hasPages())
    <div class="pagination-wrapper bg-white border-t border-gray-200 px-4 py-3" id="{{ $containerId ?? 'pagination-container' }}">
        <div class="flex items-center justify-center w-full">
            <div class="rounded-lg p-2">
                {{ $paginator->appends(request()->query())->links('pagination.custom') }}
            </div>
        </div>
    </div>
@else
    <div id="{{ $containerId ?? 'pagination-container' }}" class="hidden">
        <!-- Pagination will be loaded here -->
    </div>
@endif

