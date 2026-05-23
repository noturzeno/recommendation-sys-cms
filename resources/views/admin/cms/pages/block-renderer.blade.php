@php
    $c = $content ?? [];
    // Extract custom CSS classes
    $customClasses = $c['custom_classes'] ?? '';
    $customClassesAttr = $customClasses ? ' class="' . htmlspecialchars($customClasses, ENT_QUOTES) . '"' : '';
@endphp

@if($type === 'heading')
    @php
        $level = $c['level'] ?? 'h2';
        if(is_numeric($level)) {
            $level = 'h' . min(6, max(1, $level));
        } elseif(is_string($level) && !str_starts_with($level, 'h')) {
            $level = 'h' . min(6, max(1, (int)$level ?: 2));
        }
        if(!str_starts_with($level, 'h')) $level = 'h2';
        $alignment = $c['alignment'] ?? 'left';
        $alignClass = $alignment === 'center' ? 'text-center' : ($alignment === 'right' ? 'text-right' : 'text-left');
        $sizeClasses = [
            'h1' => 'text-4xl',
            'h2' => 'text-3xl',
            'h3' => 'text-2xl',
            'h4' => 'text-xl',
            'h5' => 'text-lg',
            'h6' => 'text-base'
        ];
        $sizeClass = $sizeClasses[$level] ?? 'text-3xl';
        
        // Get styling properties
        $fontColor = $c['fontColor'] ?? '#000000';
        $height = $c['height'] ?? 'auto';
        $backgroundType = $c['backgroundType'] ?? 'none';
        $hasBackgroundImage = $backgroundType === 'image' && !empty($c['backgroundImage']);
        $hasBackgroundColor = $backgroundType === 'color' && !empty($c['backgroundColor']);
        $hasCustomHeight = $height !== 'auto' && !empty($height);
        
        // Build container styles if needed (for backgrounds or height)
        $needsContainer = $hasBackgroundImage || $hasBackgroundColor || $hasCustomHeight;
        $containerStyles = [];
        // Use !important to override Tailwind CSS classes
        $textStyles = ["color: {$fontColor} !important"];
        
        if($hasBackgroundImage) {
            // Resolve image URL
            $bgImage = $c['backgroundImage'];
            if(!str_starts_with($bgImage, 'data:image/') && 
               !str_starts_with($bgImage, 'http://') && 
               !str_starts_with($bgImage, 'https://') && 
               !str_starts_with($bgImage, '//') &&
               !str_starts_with($bgImage, '/')) {
                $bgImage = '/storage/' . $bgImage;
            }
            $containerStyles[] = "background-image: url('" . htmlspecialchars($bgImage, ENT_QUOTES) . "')";
            $containerStyles[] = "background-size: cover";
            $containerStyles[] = "background-position: center";
            $containerStyles[] = "background-repeat: no-repeat";
        }
        
        if($hasBackgroundColor) {
            // Don't escape here - just use the value directly for CSS
            $bgColor = trim($c['backgroundColor']);
            $containerStyles[] = "background-color: {$bgColor}";
        }
        
        if($hasCustomHeight) {
            if($needsContainer) {
                $containerStyles[] = "min-height: {$height}";
            } else {
                $textStyles[] = "min-height: {$height}";
            }
        }
        
        // Build style attributes - CSS values are safe, so we can output directly
        $containerStyleAttr = '';
        if($needsContainer && !empty($containerStyles)) {
            $containerStyleString = implode('; ', $containerStyles);
            $containerStyleAttr = ' style="' . $containerStyleString . '"';
        }
        
        // Add inline style directly for font color
        $fontColorHex = trim($fontColor);
        $inlineColorStyle = "color: {$fontColorHex} !important;";
        
        // Add additional styles for height if needed
        $additionalStyles = [];
        if($hasCustomHeight && !$needsContainer) {
            $additionalStyles[] = "min-height: {$height}";
        }
        $allStyles = $inlineColorStyle . (!empty($additionalStyles) ? ' ' . implode('; ', $additionalStyles) . ';' : '');
        
        // Container classes for background display
        if($needsContainer) {
            $justifyClass = $alignment === 'center' ? 'justify-center' : ($alignment === 'right' ? 'justify-end' : 'justify-start');
            $containerClass = "flex items-center {$justifyClass} mb-4 rounded px-4 py-2";
            // Add custom classes if provided
            if($customClasses) {
                $containerClass .= ' ' . $customClasses;
            }
        }
    @endphp
    @if($needsContainer)
        <div class="{{ $containerClass }}"{!! $containerStyleAttr !!}>
            <{{ $level }} class="{{ $sizeClass }} font-semibold {{ $alignClass }}" style="{{ $allStyles }}">{{ $c['text'] ?? 'Heading' }}</{{ $level }}>
        </div>
    @else
        <{{ $level }} class="{{ $sizeClass }} font-semibold {{ $alignClass }} mb-4{{ $customClasses ? ' ' . $customClasses : '' }}" style="{{ $allStyles }}">{{ $c['text'] ?? 'Heading' }}</{{ $level }}>
    @endif
@elseif($type === 'richtext')
    @php
        $backgroundType = $c['backgroundType'] ?? 'none';
        $backgroundColor = $c['backgroundColor'] ?? '';
        $backgroundImage = $c['backgroundImage'] ?? '';
        $height = $c['height'] ?? 'auto';
        $padding = $c['padding'] ?? '';
        
        $styles = [];
        
        // Height
        if($height !== 'auto' && !empty($height)) {
            $styles[] = "min-height: {$height}";
        }
        
        // Padding
        if(!empty($padding)) {
            $styles[] = "padding: {$padding}";
        }
        
        // Background
        if($backgroundType === 'color' && !empty($backgroundColor)) {
            $styles[] = "background-color: {$backgroundColor}";
        } else if($backgroundType === 'image' && !empty($backgroundImage)) {
            $bgImageEscaped = htmlspecialchars($backgroundImage, ENT_QUOTES);
            $styles[] = "background-image: url('{$bgImageEscaped}')";
            $styles[] = "background-size: cover";
            $styles[] = "background-position: center";
            $styles[] = "background-repeat: no-repeat";
        }
        
        $styleAttr = !empty($styles) ? ' style="' . implode('; ', $styles) . '"' : '';
        // Add custom classes if provided
        $richtextClasses = $customClasses ? ' ' . $customClasses : '';
    @endphp
    <div class="prose max-w-none{{ $richtextClasses }}"{!! $styleAttr !!}>
        {!! $c['html'] ?? '<p>...</p>' !!}
    </div>
@elseif($type === 'image')
    @php
        $src = $c['src'] ?? '';
        $alt = $c['alt'] ?? '';
        $caption = $c['caption'] ?? '';
        $imgWidth = $c['width'] ?? 'full';
        // Width class mapping for images
        $imgWidthClasses = [
            'full' => 'w-full',
            'two-thirds' => 'w-full md:w-2/3 mx-auto',
            'half' => 'w-full md:w-1/2 mx-auto',
            'third' => 'w-full md:w-1/3 mx-auto',
            'quarter' => 'w-full md:w-1/4 mx-auto'
        ];
        $widthClass = $imgWidthClasses[$imgWidth] ?? 'w-full';
        
        function resolveImageUrl($url) {
            if(empty($url)) return '';
            if(str_starts_with($url, 'data:image/')) return $url;
            if(str_starts_with($url, 'http://') || str_starts_with($url, 'https://') || str_starts_with($url, '//')) return $url;
            if(str_starts_with($url, '/')) return $url;
            return '/storage/' . $url;
        }
        $resolvedSrc = resolveImageUrl($src);
        // Add custom classes if provided
        $imageWrapperClasses = $customClasses ? ' ' . $customClasses : '';
    @endphp
    @if(empty($src) || $src === '/images/sample.jpg')
        {{-- Empty image - no visual indicator needed --}}
        @if($caption)
            <p class="text-sm text-gray-600 italic text-center{{ $imageWrapperClasses }}">{{ $caption }}</p>
        @elseif($customClasses)
            <div class="{{ $imageWrapperClasses }}"></div>
        @endif
    @else
        <div class="{{ $widthClass }}{{ $imageWrapperClasses }}">
            <img src="{{ $resolvedSrc }}" alt="{{ $alt }}" class="w-full rounded">
            @if($caption)
                <p class="text-sm text-gray-600 mt-2 text-center italic">{{ $caption }}</p>
            @endif
        </div>
    @endif
@elseif($type === 'gallery')
    @php
        $images = $c['images'] ?? [];
        $display = $c['display'] ?? 'grid';
        // Add custom classes if provided
        $galleryClasses = $customClasses ? ' ' . $customClasses : '';
    @endphp
    @if(empty($images))
        @if($customClasses)
            <div class="{{ $galleryClasses }}"></div>
        @endif
    @elseif($display === 'slider')
        <div class="relative{{ $galleryClasses }}">
            <div class="flex overflow-x-auto gap-2 snap-x snap-mandatory" style="scroll-behavior: smooth;">
                @foreach($images as $img)
                    @php
                        $imgSrc = str_starts_with($img['src'] ?? '', 'data:') ? $img['src'] : 
                                 (str_starts_with($img['src'] ?? '', 'http') ? $img['src'] : 
                                 (str_starts_with($img['src'] ?? '', '/') ? $img['src'] : '/storage/' . ($img['src'] ?? '')));
                    @endphp
                    <div class="flex-none w-full snap-start">
                        <img src="{{ $imgSrc }}" alt="{{ $img['alt'] ?? '' }}" class="w-full h-64 object-cover rounded border">
                    </div>
                @endforeach
            </div>
        </div>
    @else
        @php
            $gridCols = count($images) === 1 ? 'grid-cols-1' : (count($images) === 2 ? 'grid-cols-2' : (count($images) <= 4 ? 'grid-cols-2' : 'grid-cols-3'));
        @endphp
        <div class="grid {{ $gridCols }} gap-4{{ $galleryClasses }}">
            @foreach($images as $img)
                @php
                    $imgSrc = str_starts_with($img['src'] ?? '', 'data:') ? $img['src'] : 
                             (str_starts_with($img['src'] ?? '', 'http') ? $img['src'] : 
                             (str_starts_with($img['src'] ?? '', '/') ? $img['src'] : '/storage/' . ($img['src'] ?? '')));
                @endphp
                <div class="relative">
                    <img src="{{ $imgSrc }}" alt="{{ $img['alt'] ?? '' }}" class="w-full h-48 object-cover rounded border">
                </div>
            @endforeach
        </div>
    @endif
@elseif($type === 'code')
    @php
        $code = $c['code'] ?? '';
        // Add custom classes if provided
        $codeClasses = $customClasses ? ' ' . $customClasses : '';
    @endphp
    @if(!empty($code))
        <div class="border rounded bg-gray-900 text-green-400 p-4 text-sm font-mono overflow-x-auto{{ $codeClasses }}">
            <pre class="whitespace-pre-wrap">{{ $code }}</pre>
        </div>
    @elseif($customClasses)
        <div class="{{ $codeClasses }}"></div>
    @endif
@elseif($type === 'map')
    @php
        $lat = $c['latitude'] ?? 34.0522;
        $lng = $c['longitude'] ?? -118.2437;
        $zoom = $c['zoom'] ?? 12;
        $address = $c['address'] ?? '';
        // Add custom classes if provided
        $mapClasses = $customClasses ? ' ' . $customClasses : '';
    @endphp
    <div class="border rounded bg-gray-100 relative{{ $mapClasses }}" style="height: 400px;">
        <div class="absolute inset-0 flex items-center justify-center">
            <div class="text-center p-4">
                <i class="fas fa-map-marker-alt text-4xl text-gray-500 mb-2"></i>
                @if($address)
                    <p class="text-sm font-medium text-gray-700">{{ $address }}</p>
                @endif
            </div>
        </div>
        @if($address)
            <div class="absolute bottom-2 left-2 bg-white px-2 py-1 rounded text-xs shadow">{{ $address }}</div>
        @endif
    </div>
@elseif($type === 'testimonial')
    @php
        $quote = $c['quote'] ?? 'Great service!';
        $author = $c['author'] ?? 'Jane Doe';
        $source = $c['source'] ?? '';
        $image = $c['image'] ?? '';
        
        function resolveTestimonialImage($src) {
            if(empty($src)) return null;
            if(str_starts_with($src, 'data:')) return $src;
            if(str_starts_with($src, 'http://') || str_starts_with($src, 'https://')) return $src;
            if(str_starts_with($src, '/')) return $src;
            return '/storage/' . $src;
        }
        $imgUrl = resolveTestimonialImage($image);
        // Add custom classes if provided
        $testimonialClasses = $customClasses ? ' ' . $customClasses : '';
    @endphp
    <div class="border rounded bg-white p-6 shadow-sm{{ $testimonialClasses }}">
        <div class="flex items-start space-x-4">
            @if($imgUrl)
                <img src="{{ $imgUrl }}" alt="{{ $author }}" class="w-16 h-16 rounded-full object-cover border-2 border-gray-200 flex-shrink-0">
            @else
                <div class="w-16 h-16 rounded-full bg-gray-200 border-2 border-gray-200 flex-shrink-0 flex items-center justify-center">
                    <i class="fas fa-user  text-gray-400 text-xl"></i>
                </div>
            @endif
            <div class="flex-1">
                <div class="mb-3">
                    <svg class="w-8 h-8 text-blue-500 mb-2" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.996 2.151c-3.312.817-5.546 3.133-5.546 6.688 0 3.41 2.364 5.985 5.546 6.688v7.391h-10zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-3.312.817-5.546 3.133-5.546 6.688 0 3.41 2.361 5.985 5.546 6.688v7.391h-10z"/>
                    </svg>
                    <p class="text-gray-700 italic text-base leading-relaxed">"{{ $quote }}"</p>
                </div>
                <div class="border-t pt-3">
                    <p class="font-semibold text-gray-900">{{ $author }}</p>
                    @if($source)
                        <p class="text-sm text-gray-600">{{ $source }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@elseif($type === 'two_column' || $type === 'three_column')
    @php
        $columns = $c['columns'] ?? [];
        $gridCols = $type === 'two_column' ? 'grid-cols-2' : 'grid-cols-3';
        // Add custom classes if provided
        $columnClasses = $customClasses ? ' ' . $customClasses : '';
    @endphp
    @if(empty($columns))
        @if($customClasses)
            <div class="{{ $columnClasses }}"></div>
        @endif
    @else
        <div class="grid {{ $gridCols }} gap-4{{ $columnClasses }}">
            @foreach($columns as $idx => $col)
                @php
                    $blocks = $col['blocks'] ?? [];
                @endphp
                <div>
                    @if(empty($blocks))
                        {{-- Empty column - no visual indicator needed --}}
                    @else
                        @foreach($blocks as $nestedBlock)
                            <div class="mb-2">
                                @include('admin.cms.pages.block-renderer', [
                                    'type' => $nestedBlock['type'] ?? 'unknown',
                                    'content' => $nestedBlock['content'] ?? [],
                                    'width' => 'full'
                                ])
                            </div>
                        @endforeach
                    @endif
                </div>
            @endforeach
        </div>
    @endif
@elseif($type === 'blog_list')
    @php
        $limit = $c['limit'] ?? 3;
        $layout = $c['layout'] ?? 'cards';
        $items = [];
        for($i = 1; $i <= $limit; $i++) {
            $items[] = ['title' => "Blog Post $i", 'excerpt' => 'Short excerpt...'];
        }
    @endphp
    @if($layout === 'list')
        <div class="space-y-2">
            @foreach($items as $item)
                <div class="py-3 border-b">
                    <div class="font-medium">{{ $item['title'] }}</div>
                    <div class="text-gray-600 text-sm">{{ $item['excerpt'] }}</div>
                </div>
            @endforeach
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($items as $item)
                <div class="border rounded p-4">
                    <div class="font-medium mb-1">{{ $item['title'] }}</div>
                    <div class="text-gray-600 text-sm">{{ $item['excerpt'] }}</div>
                </div>
            @endforeach
        </div>
    @endif
@elseif($type === 'blog_featured')
    {{-- Blog featured block - content will be rendered by CMS --}}
    <div class="border rounded p-4 bg-yellow-50">
        <div class="font-semibold">Featured Post</div>
    </div>
@elseif($type === 'divider')
    @php
        $style = $c['style'] ?? 'solid';
        $color = $c['color'] ?? '#ccc';
        $divWidth = $c['width'] ?? 'full';
        $borderStyle = $style === 'dashed' ? 'dashed' : ($style === 'dotted' ? 'dotted' : 'solid');
        // Width percentage mapping for divider
        $divWidthMap = [
            'full' => '100%',
            'two-thirds' => '66.67%',
            'half' => '50%',
            'third' => '33.33%',
            'quarter' => '25%'
        ];
        $divWidthPercent = $divWidthMap[$divWidth] ?? '100%';
        // Add custom classes if provided
        $dividerClasses = $customClasses ? ' ' . $customClasses : '';
    @endphp
    <div class="{{ $dividerClasses }}" style="border-top: 2px {{ $borderStyle }} {{ $color }}; margin: 20px 0; width: {{ $divWidthPercent }}"></div>
@elseif($type === 'spacer')
    @php
        $height = $c['height'] ?? '40px';
        if(!$height && isset($c['size'])) {
            $sizeMap = ['small' => '20px', 'medium' => '40px', 'large' => '60px', 'xlarge' => '80px'];
            $height = $sizeMap[$c['size']] ?? '40px';
        }
        // Add custom classes if provided
        $spacerClasses = $customClasses ? ' ' . $customClasses : '';
    @endphp
    <div class="{{ $spacerClasses }}" style="height: {{ $height }};"></div>
@elseif($type === 'button')
    @php
        $text = $c['text'] ?? 'Click Me';
        $url = $c['url'] ?? '#';
        $target = $c['target'] ?? '_self';
        $btnStyle = $c['style'] ?? 'primary';
        $position = $c['position'] ?? 'left';
        $styleClasses = [
            'primary' => 'bg-blue-600 hover:bg-blue-700 text-white',
            'secondary' => 'bg-gray-600 hover:bg-gray-700 text-white',
            'danger' => 'bg-red-600 hover:bg-red-700 text-white',
            'success' => 'bg-green-600 hover:bg-green-700 text-white',
            'warning' => 'bg-yellow-600 hover:bg-yellow-700 text-white',
            'outline' => 'border-2 border-blue-600 text-blue-600 hover:bg-blue-50',
            'link' => 'text-blue-600 hover:underline'
        ];
        $btnClass = $styleClasses[$btnStyle] ?? $styleClasses['primary'];
        $alignClass = $position === 'center' ? 'text-center' : ($position === 'right' ? 'text-right' : 'text-left');
        // Add custom classes if provided
        $buttonWrapperClasses = $customClasses ? ' ' . $customClasses : '';
    @endphp
    <div class="{{ $alignClass }}{{ $buttonWrapperClasses }}">
        <a href="{{ $url }}" target="{{ $target }}" class="inline-block px-6 py-3 rounded-lg font-medium transition-colors {{ $btnClass }}">{{ $text }}</a>
    </div>
@elseif($type === 'video')
    @php
        $videoType = $c['type'] ?? 'youtube';
        $id = $c['id'] ?? '';
        $src = $c['src'] ?? '';
        $autoplay = $c['autoplay'] ?? false;
        $loop = $c['loop'] ?? false;
        $mute = $c['mute'] ?? false;
        // Add custom classes if provided
        $videoClasses = $customClasses ? ' ' . $customClasses : '';
    @endphp
    @if($videoType === 'youtube' && $id)
        @php
            $params = [];
            if($autoplay) $params[] = 'autoplay=1';
            if($loop) $params[] = 'loop=1';
            if($mute) $params[] = 'mute=1';
            $params[] = 'rel=0';
            $url = 'https://www.youtube.com/embed/' . $id . '?' . implode('&', $params);
        @endphp
        <div class="relative w-full{{ $videoClasses }}" style="padding-bottom: 56.25%;">
            <iframe class="absolute top-0 left-0 w-full h-full border rounded" src="{{ $url }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
        </div>
    @elseif($videoType === 'vimeo' && $id)
        @php
            $params = [];
            if($autoplay) $params[] = 'autoplay=1';
            if($loop) $params[] = 'loop=1';
            if($mute) $params[] = 'muted=1';
            $url = 'https://player.vimeo.com/video/' . $id . '?' . implode('&', $params);
        @endphp
        <div class="relative w-full{{ $videoClasses }}" style="padding-bottom: 56.25%;">
            <iframe class="absolute top-0 left-0 w-full h-full border rounded" src="{{ $url }}" frameborder="0" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe>
        </div>
    @elseif($videoType === 'self_hosted' && $src)
        @php
            $attrs = [];
            if($autoplay) $attrs[] = 'autoplay';
            if($loop) $attrs[] = 'loop';
            if($mute) $attrs[] = 'muted';
        @endphp
        <video class="w-full border rounded{{ $videoClasses }}" controls {{ implode(' ', $attrs) }}>
            <source src="{{ $src }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    @else
        @if($customClasses)
            <div class="{{ $videoClasses }}"></div>
        @endif
    @endif
@elseif($type === 'hero_section')
    @php
        $heading = $c['heading'] ?? 'Welcome';
        $subheading = $c['subheading'] ?? '';
        $backgroundType = $c['background_type'] ?? 'color';
        $backgroundImageUrl = $c['background_image_url'] ?? '';
        $backgroundVideoUrl = $c['background_video_url'] ?? '';
        $backgroundColor = $c['background_color'] ?? '#000000';
        $overlayColor = $c['overlay_color'] ?? '#000000';
        $overlayOpacity = isset($c['overlay_opacity']) ? (float) $c['overlay_opacity'] : 0.5;
        $buttonText = $c['button_text'] ?? '';
        $buttonUrl = $c['button_url'] ?? '#';
        $buttonStyle = $c['button_style'] ?? '';
        $buttonTarget = $c['button_target'] ?? '_self';
        $alignment = $c['alignment'] ?? 'center';
        $height = $c['height'] ?? 'medium';
        $textColor = $c['text_color'] ?? '#ffffff';
        
        // Height classes
        $heightClasses = [
            'small' => 'min-h-[300px]',
            'medium' => 'min-h-[400px]',
            'large' => 'min-h-[600px]',
            'full_screen' => 'min-h-screen'
        ];
        $heightClass = $heightClasses[$height] ?? $heightClasses['medium'];
        
        // Alignment classes
        $alignClasses = [
            'left' => 'text-left items-start',
            'center' => 'text-center items-center',
            'right' => 'text-right items-end'
        ];
        $alignClass = $alignClasses[$alignment] ?? $alignClasses['center'];
        
        // Build container styles
        $containerStyles = [];
        
        // Background styles
        if($backgroundType === 'color') {
            $containerStyles[] = "background-color: {$backgroundColor}";
        } elseif($backgroundType === 'image' && !empty($backgroundImageUrl)) {
            $bgImage = $backgroundImageUrl;
            if(!str_starts_with($bgImage, 'data:image/') && 
               !str_starts_with($bgImage, 'http://') && 
               !str_starts_with($bgImage, 'https://') && 
               !str_starts_with($bgImage, '//') &&
               !str_starts_with($bgImage, '/')) {
                $bgImage = '/storage/' . $bgImage;
            }
            $containerStyles[] = "background-image: url('" . htmlspecialchars($bgImage, ENT_QUOTES) . "')";
            $containerStyles[] = "background-size: cover";
            $containerStyles[] = "background-position: center";
            $containerStyles[] = "background-repeat: no-repeat";
        }
        
        $containerStyleAttr = !empty($containerStyles) ? ' style="' . implode('; ', $containerStyles) . '"' : '';
        
        // Add custom classes if provided
        $heroClasses = $customClasses ? ' ' . $customClasses : '';
        
        // Overlay style
        $overlayStyle = '';
        if($overlayOpacity > 0) {
            // Helper function to convert hex to rgba
            if(!function_exists('hexToRgba')) {
                function hexToRgba($hex, $opacity) {
                    $hex = str_replace('#', '', $hex);
                    $r = hexdec(substr($hex, 0, 2));
                    $g = hexdec(substr($hex, 2, 2));
                    $b = hexdec(substr($hex, 4, 2));
                    return "rgba({$r}, {$g}, {$b}, {$opacity})";
                }
            }
            $overlayRgba = hexToRgba($overlayColor, $overlayOpacity);
            $overlayStyle = "background-color: {$overlayRgba}";
        }
    @endphp
    @php
        $justifyClass = $alignment === 'center' ? 'justify-center' : ($alignment === 'right' ? 'justify-end' : 'justify-start');
    @endphp
    <div class="relative flex {{ $heightClass }} {{ $alignClass }} {{ $justifyClass }} px-4 py-8{{ $heroClasses }}"{!! $containerStyleAttr !!}>
        @if($backgroundType === 'video' && !empty($backgroundVideoUrl))
            <video autoplay muted loop playsinline class="absolute inset-0 w-full h-full object-cover">
                <source src="{{ $backgroundVideoUrl }}" type="video/mp4">
            </video>
        @endif
        @if($overlayOpacity > 0)
            <div class="absolute inset-0" style="{{ $overlayStyle }}"></div>
        @endif
        <div class="relative z-10 max-w-4xl w-full" style="color: {{ $textColor }};">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-4">{{ $heading }}</h1>
            @if(!empty($subheading))
                <p class="text-xl md:text-2xl mb-6">{{ $subheading }}</p>
            @endif
            @if(!empty($buttonText))
                <a href="{{ $buttonUrl }}" target="{{ $buttonTarget }}" class="inline-block px-8 py-3 rounded-lg font-semibold text-white bg-blue-600 hover:bg-blue-700 transition-colors{{ !empty($buttonStyle) ? ' ' . $buttonStyle : '' }}">{{ $buttonText }}</a>
            @endif
        </div>
    </div>
@else
    <div class="p-4 border rounded bg-gray-100">
        <pre class="text-xs">{{ json_encode($c, JSON_PRETTY_PRINT) }}</pre>
    </div>
@endif

