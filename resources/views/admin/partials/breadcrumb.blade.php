<nav class="flex items-center gap-2 text-sm text-gray-500 mb-4" aria-label="Breadcrumb">
    <a href="{{ route('admin.dashboard') }}" class="hover:text-gray-700 transition-colors">Dashboard</a>
    @foreach($items ?? [] as $item)
        <span class="text-gray-300">/</span>
        @if(isset($item['url']))
            <a href="{{ $item['url'] }}" class="hover:text-gray-700 transition-colors">{{ $item['label'] }}</a>
        @else
            <span class="text-gray-900 font-medium">{{ $item['label'] }}</span>
        @endif
    @endforeach
</nav>
