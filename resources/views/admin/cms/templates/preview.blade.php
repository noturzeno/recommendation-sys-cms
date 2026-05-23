<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview: {{ $template->name }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: system-ui, -apple-system, sans-serif;
        }
    </style>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('assets/zenobuilder/zenopreview.css') }}">
    {{-- Custom CSS with highest priority - loaded last to override all other styles --}}
    <style id="custom-template-css">
        /* Custom Template CSS - Highest Priority */
        @if(!empty($template->custom_css))
        {!! $template->custom_css !!}
        @endif
    </style>
    {{-- Background colors - loaded AFTER custom CSS to ensure they override custom CSS --}}
    <style>
        @if(!empty($template->body_bg_color))
        body {
            background-color: {{ $template->body_bg_color }} !important;
            background: {{ $template->body_bg_color }} !important;
        }
        @endif
        @if(!empty($template->card_bg_color))
        #page-container {
            background-color: {{ $template->card_bg_color }} !important;
        }
        @endif
    </style>
    <script src="{{ asset('assets/zenobuilder/zenopreview.js') }}"></script>
    <script>
        // Initialize preview with template-specific data
        const customCssData = {
            customCss: {!! json_encode($template->custom_css ?? '') !!}
        };
        
        const backgroundColors = {
            bodyBgColor: {!! json_encode($template->body_bg_color ?? null) !!},
            cardBgColor: {!! json_encode($template->card_bg_color ?? null) !!}
        };
        
        // Initialize preview functionality
        initializePreview(customCssData, backgroundColors);
    </script>
</head>

<body class="bg-gray-50">
    <div id="page-container" class="container mx-auto px-4 py-8 max-w-6xl">
        {{-- <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $template->name }}</h1>
            @if($template->description)
            <p class="text-gray-600">{{ $template->description }}</p>
            @endif
        </div> --}}

        <div class="space-y-6">
            @forelse($blocksData as $index => $block)
            @php
            $content = is_array($block['content'] ?? null) ? $block['content'] : (isset($block['content']) ?
            json_decode($block['content'], true) : []);
            $width = $block['width'] ?? 'full';
            $type = $block['block_type'] ?? $block['type'] ?? 'unknown';
            
            // Width class mapping for visual display (blocks appear at their selected width but still stack)
            $widthClasses = [
                'full' => 'w-full',
                'two-thirds' => 'w-full max-w-2xl mx-auto',
                'half' => 'w-full max-w-xl mx-auto',
                'third' => 'w-full max-w-md mx-auto',
                'quarter' => 'w-full max-w-sm mx-auto'
            ];
            $widthClass = $widthClasses[$width] ?? 'w-full';
            @endphp

            {{-- Always stack blocks vertically - layout blocks (two_column, three_column) handle side-by-side placement --}}
            {{-- Apply width class to show blocks at their selected width visually --}}
            <div class="{{ $widthClass }}">
                @include('admin.cms.pages.block-renderer', ['type' => $type, 'content' => $content, 'width' => $width])
            </div>
            @empty
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-8 text-center">
                <p class="text-gray-500">No blocks to display. Add blocks in the builder to preview them here.</p>
            </div>
            @endforelse
        </div>
    </div>
</body>

</html>