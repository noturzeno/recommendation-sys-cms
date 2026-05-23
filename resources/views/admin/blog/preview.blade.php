@extends('admin.layouts.app')

@section('title', ($preview['title'] ?: __('Blog Post')) . ' – ' . __('Preview'))

@section('content')
{{-- Preview mode bar: article preview (public site removed; shown inside admin) --}}
<div class="bg-[#f2f9ff] text-[#097fe8] border-b border-[#097fe8]/20 text-center py-2 px-4 text-sm font-medium flex items-center justify-center gap-4 flex-wrap">
    <span><i class="fas fa-eye mr-1"></i> {{ __('Preview') }} — {{ __('This is how your post will look when published. Not live on the public site.') }}</span>
    <a href="{{ route('admin.content.blog-posts.index') }}" class="underline hover:no-underline font-semibold">{{ __('Back to admin') }}</a>
</div>

<div class="bg-[#f6f5f4] min-h-screen text-[rgba(0,0,0,0.95)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {{-- Breadcrumb --}}
        <nav class="text-sm text-[#615d59] mb-6" aria-label="Breadcrumb">
            <ol class="flex flex-wrap items-center gap-1">
                <li><a href="{{ route('admin.dashboard') }}" class="hover:text-[#0075de] transition-colors">{{ __('Dashboard') }}</a></li>
                @if(!empty($preview['category_name']))
                    <li><span class="mx-1">/</span><span>{{ $preview['category_name'] }}</span></li>
                @endif
                <li><span class="mx-1">/</span><span class="text-[#31302e] font-medium">{{ __('Full article') }}</span></li>
            </ol>
        </nav>

        {{-- Title & excerpt (below breadcrumb, above hero) --}}
        <header class="mb-6">
            <h1 class="text-3xl md:text-4xl font-bold text-[rgba(0,0,0,0.95)] leading-tight mb-3">
                {{ $preview['title'] ?: '—' }}
            </h1>
            @if(!empty($preview['excerpt']))
                <p class="text-lg text-[#615d59] leading-relaxed max-w-4xl">
                    {{ $preview['excerpt'] }}
                </p>
            @endif
        </header>

        {{-- Hero / featured image --}}
        @if(!empty($preview['featured_image_url']))
            <div class="w-full rounded-xl overflow-hidden shadow-lg mb-8 bg-white border border-black/10">
                <img src="{{ $preview['featured_image_url'] }}" alt="" class="w-full h-auto object-cover max-h-[28rem]" onerror="this.parentElement.parentElement.style.display='none'">
            </div>
        @endif

        {{-- Meta line (date, status) --}}
        <div class="flex flex-wrap items-center gap-3 text-sm text-[#615d59] mb-8">
            <span>{{ $preview['published_at'] ?? now()->format('Y-m-d') }}</span>
            @if(!empty($preview['category_name']))
                <span class="text-[#a39e98]">·</span>
                <span class="text-[#0075de] font-medium">{{ $preview['category_name'] }}</span>
            @endif
            <span class="text-[#a39e98]">·</span>
            <span class="px-2 py-0.5 rounded-full {{ ($preview['status'] ?? 'draft') === 'published' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">
                {{ ($preview['status'] ?? 'draft') === 'published' ? __('Published') : __('Draft') }}
            </span>
            @if(!empty($preview['is_featured']))
                <span class="text-[#a39e98]">·</span>
                <span class="text-[#097fe8] font-medium"><i class="fas fa-star mr-1"></i>{{ __('Featured') }}</span>
            @endif
        </div>

        {{-- Two-column: main content + sidebar --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10">
            {{-- Main article content --}}
            <article class="lg:col-span-8">
                @if(!empty($preview['image_url']) && empty($preview['featured_image_url']))
                    <div class="rounded-xl overflow-hidden shadow-md mb-8">
                        <img src="{{ $preview['image_url'] }}" alt="" class="w-full h-auto object-cover max-h-80" onerror="this.style.display='none'">
                    </div>
                @endif

                <div class="prose prose-lg max-w-none text-[#31302e] prose-headings:text-[rgba(0,0,0,0.95)] prose-a:text-[#0075de] prose-img:rounded-lg prose-img:shadow-md">
                    @if(!empty($preview['content']))
                        {!! $preview['content'] !!}
                    @else
                        <p class="text-[#a39e98] italic">{{ __('No content yet.') }}</p>
                    @endif
                </div>

                {{-- Social share placeholder (frontend-style) --}}
                <div class="mt-10 pt-8 border-t border-black/10">
                    <p class="text-sm text-[#615d59] mb-3">{{ __('Share') }}</p>
                    <div class="flex gap-3">
                        <span class="w-10 h-10 rounded-full bg-white border border-black/10 flex items-center justify-center text-[#615d59]"><i class="fab fa-facebook-f"></i></span>
                        <span class="w-10 h-10 rounded-full bg-white border border-black/10 flex items-center justify-center text-[#615d59]"><i class="fab fa-instagram"></i></span>
                        <span class="w-10 h-10 rounded-full bg-white border border-black/10 flex items-center justify-center text-[#615d59]"><i class="fab fa-line"></i></span>
                    </div>
                </div>
            </article>

            {{-- Sidebar (frontend-style: CTA + related) --}}
            <aside class="lg:col-span-4 space-y-6">
                <div class="bg-white rounded-xl shadow-md border border-black/10 overflow-hidden p-6 sticky top-24">
                    @if(!empty($preview['image_url']))
                        <div class="rounded-lg overflow-hidden mb-4">
                            <img src="{{ $preview['image_url'] }}" alt="" class="w-full h-40 object-cover" onerror="this.parentElement.parentElement.style.display='none'">
                        </div>
                    @endif
                    <p class="text-sm text-[#615d59] mb-4">{{ __('Preview') }} — {{ __('Card image') }}</p>
                    <a href="#" class="block w-full text-center py-3 px-4 bg-[#0075de] hover:bg-[#005bab] text-white font-semibold rounded-md transition-colors">
                        {{ __('Book now') }}
                    </a>
                </div>

                <div class="bg-white rounded-xl shadow-md border border-black/10 p-6">
                    <h3 class="text-lg font-semibold text-[rgba(0,0,0,0.95)] mb-4">{{ __('Related articles') }}</h3>
                    <p class="text-sm text-[#615d59]">{{ __('Related posts will appear here on the live page.') }}</p>
                </div>
            </aside>
        </div>

        {{-- Optional "You might like" section (frontend-style placeholder) --}}
        <section class="mt-16 pt-12 border-t border-black/10">
            <h2 class="text-2xl font-bold text-[rgba(0,0,0,0.95)] mb-6">{{ __('You might like') }}</h2>
            <p class="text-[#615d59] text-sm">{{ __('Related items will appear here on the live page.') }}</p>
        </section>
    </div>
</div>
@endsection
