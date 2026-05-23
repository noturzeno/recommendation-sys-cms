@if ($paginator->hasPages())
    <nav class="flex items-center justify-center space-x-1">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <span class="px-3 py-2 text-sm font-medium text-gray-400 bg-gray-100 border border-gray-300 rounded-md cursor-not-allowed">
                <i class="fas fa-chevron-left mr-1"></i>Previous
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50 hover:text-gray-700 transition-colors">
                <i class="fas fa-chevron-left mr-1"></i>Previous
            </a>
        @endif

        @php
            $currentPage = $paginator->currentPage();
            $lastPage = $paginator->lastPage();
            $totalPages = $lastPage;
            
            // Calculate page range to show
            $startPage = max(1, $currentPage - 2);
            $endPage = min($totalPages, $currentPage + 2);
            
            // Adjust range if we're near the beginning or end
            if ($currentPage <= 3) {
                $endPage = min(5, $totalPages);
            }
            if ($currentPage >= $totalPages - 2) {
                $startPage = max(1, $totalPages - 4);
            }
        @endphp

        {{-- First page --}}
        @if ($startPage > 1)
            <a href="{{ $paginator->url(1) }}" class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50 hover:text-gray-700 transition-colors">1</a>
            @if ($startPage > 2)
                <span class="px-3 py-2 text-sm font-medium text-gray-500">...</span>
            @endif
        @endif

        {{-- Page numbers in range --}}
        @for ($i = $startPage; $i <= $endPage; $i++)
            @if ($i == $currentPage)
                <span class="px-3 py-2 text-sm font-medium text-white bg-blue-600 border border-blue-600 rounded-md">{{ $i }}</span>
            @else
                <a href="{{ $paginator->url($i) }}" class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50 hover:text-gray-700 transition-colors">{{ $i }}</a>
            @endif
        @endfor

        {{-- Last page --}}
        @if ($endPage < $totalPages)
            @if ($endPage < $totalPages - 1)
                <span class="px-3 py-2 text-sm font-medium text-gray-500">...</span>
            @endif
            <a href="{{ $paginator->url($totalPages) }}" class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50 hover:text-gray-700 transition-colors">{{ $totalPages }}</a>
        @endif

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50 hover:text-gray-700 transition-colors">
                Next<i class="fas fa-chevron-right ml-1"></i>
            </a>
        @else
            <span class="px-3 py-2 text-sm font-medium text-gray-400 bg-gray-100 border border-gray-300 rounded-md cursor-not-allowed">
                Next<i class="fas fa-chevron-right ml-1"></i>
            </span>
        @endif

        {{-- Page info --}}
        <div class="ml-4 text-sm text-gray-500">
            Page {{ $currentPage }} of {{ $totalPages }} ({{ $paginator->total() }} total reviews)
        </div>
    </nav>
@endif
