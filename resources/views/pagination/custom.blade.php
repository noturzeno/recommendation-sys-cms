@if ($paginator->hasPages())
    <nav class="flex items-center justify-center space-x-1">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <span class="w-8 h-8 flex items-center justify-center text-xs font-medium text-gray-400 bg-gray-100 border border-gray-300 rounded-md cursor-not-allowed">
                <i class="fas fa-chevron-left"></i>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="w-8 h-8 flex items-center justify-center text-xs font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-blue-50 hover:text-orange-600 hover:border-orange-500 transition-all duration-200 hover:shadow-md hover:-translate-y-0.5">
                <i class="fas fa-chevron-left"></i>
            </a>
        @endif

        @php
            $currentPage = $paginator->currentPage();
            $lastPage = $paginator->lastPage();
            $totalPages = $lastPage;
            
            // Number of pages to show on each side of current page
            $onEachSide = 2;
            $window = $onEachSide * 2;
            
            // Calculate page range to show
            if ($totalPages <= $window + 6) {
                // Show all pages if total is small
                $startPage = 1;
                $endPage = $totalPages;
            } else {
                // Calculate window around current page
                $startPage = max(1, $currentPage - $onEachSide);
                $endPage = min($totalPages, $currentPage + $onEachSide);
                
                // Adjust if we're near the beginning
                if ($currentPage <= $onEachSide + 1) {
                    $startPage = 1;
                    $endPage = min($window + 1, $totalPages);
                }
                
                // Adjust if we're near the end
                if ($currentPage >= $totalPages - $onEachSide) {
                    $startPage = max(1, $totalPages - $window);
                    $endPage = $totalPages;
                }
            }
        @endphp

        {{-- First page --}}
        @if ($startPage > 1)
            <a href="{{ $paginator->url(1) }}" class="w-8 h-8 flex items-center justify-center text-xs font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-blue-50 hover:text-orange-600 hover:border-orange-500 transition-all duration-200 hover:shadow-md hover:-translate-y-0.5">1</a>
            @if ($startPage > 2)
                <span class="w-8 h-8 flex items-center justify-center text-xs font-medium text-gray-500" aria-hidden="true">...</span>
            @endif
        @endif

        {{-- Page numbers in range --}}
        @for ($i = $startPage; $i <= $endPage; $i++)
            @if ($i == $currentPage)
                <span class="w-8 h-8 flex items-center justify-center text-xs font-medium text-white bg-blue-500 rounded-md font-bold" style="background: #FDA203 !important; border: none !important; box-shadow: none !important; outline: none !important; margin: 0 !important;">{{ $i }}</span>
            @else
                <a href="{{ $paginator->url($i) }}" class="w-8 h-8 flex items-center justify-center text-xs font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-blue-50 hover:text-orange-600 hover:border-orange-500 transition-all duration-200 hover:shadow-md hover:-translate-y-0.5" style="margin: 0 !important;">{{ $i }}</a>
            @endif
        @endfor

        {{-- Last page --}}
        @if ($endPage < $totalPages)
            @if ($endPage < $totalPages - 1)
                <span class="w-8 h-8 flex items-center justify-center text-xs font-medium text-gray-500" aria-hidden="true">...</span>
            @endif
            <a href="{{ $paginator->url($totalPages) }}" class="w-8 h-8 flex items-center justify-center text-xs font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-blue-50 hover:text-orange-600 hover:border-orange-500 transition-all duration-200 hover:shadow-md hover:-translate-y-0.5">{{ $totalPages }}</a>
        @endif

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="w-8 h-8 flex items-center justify-center text-xs font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-blue-50 hover:text-orange-600 hover:border-orange-500 transition-all duration-200 hover:shadow-md hover:-translate-y-0.5">
                <i class="fas fa-chevron-right"></i>
            </a>
        @else
            <span class="w-8 h-8 flex items-center justify-center text-xs font-medium text-gray-400 bg-gray-100 border border-gray-300 rounded-md cursor-not-allowed">
                <i class="fas fa-chevron-right"></i>
            </span>
        @endif
    </nav>
@endif
