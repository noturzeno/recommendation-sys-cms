@extends('admin.layouts.app')

@section('title', $blogPost->title_en ?: $blogPost->title_tc)

@section('content')
<div class="p-6 blog-admin-page">
    <div class="max-w-7xl mx-auto space-y-6">
    <div class="z-40 bg-white rounded-xl border border-black/10 px-6 py-5 blog-soft-shadow">
        <div class="flex justify-between items-center flex-wrap gap-4">
            <div>
                <h1 class="text-2xl font-bold text-[rgba(0,0,0,0.95)] tracking-[-0.25px]">{{ $blogPost->title_en ?: $blogPost->title_tc }}</h1>
                <p class="text-[#615d59] mt-1">
                    @if($blogPost->slug)<span class="text-sm text-[#a39e98]">{{ $blogPost->slug }}</span> · @endif
                    {{ $blogPost->published_at ? $blogPost->published_at->format('Y-m-d H:i') : 'Draft' }}
                    @if($blogPost->admin)
                        · {{ $blogPost->admin->name }}
                    @endif
                    · Views: {{ $blogPost->views_count }} · Likes: {{ $blogPost->likes_count }}
                </p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.content.blog-posts.edit', $blogPost) }}" class="inline-flex items-center px-4 py-2 bg-[#0075de] text-white text-sm font-semibold rounded-md hover:bg-[#005bab]">Edit</a>
                <a href="{{ route('admin.content.blog-posts.index') }}" class="inline-flex items-center px-4 py-2 bg-black/5 text-[rgba(0,0,0,0.95)] text-sm font-semibold rounded-md border border-black/10 hover:bg-black/10">← Back</a>
            </div>
        </div>
    </div>

    <div class="space-y-6">
        <div class="bg-white rounded-xl border border-black/10 p-6 blog-soft-shadow">
            <h3 class="text-sm font-medium text-[#615d59] mb-2">Basic info</h3>
            <dl class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
                <div><dt class="text-[#615d59]">Category</dt><dd class="font-medium">{{ $blogPost->category?->name_en ?? '—' }}</dd></div>
                <div><dt class="text-[#615d59]">Status</dt><dd><span class="px-2 py-0.5 rounded-full {{ $blogPost->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">{{ $blogPost->status }}</span></dd></div>
                <div><dt class="text-[#615d59]">Featured</dt><dd>{{ $blogPost->is_featured ? 'Yes' : 'No' }}</dd></div>
                <div><dt class="text-[#615d59]">Slug</dt><dd class="font-mono text-[#31302e]">{{ $blogPost->slug ?? '—' }}</dd></div>
            </dl>
            @if($blogPost->image_url)
                <div class="mt-4">
                    <dt class="text-[#615d59] text-sm mb-1">Card image</dt>
                    <dd><img src="{{ $blogPost->image_url }}" alt="" class="max-h-32 rounded-lg border border-black/10" onerror="this.style.display='none'"></dd>
                </div>
            @endif
            @if($blogPost->featured_image_url)
                <div class="mt-4">
                    <dt class="text-[#615d59] text-sm mb-1">Hero image</dt>
                    <dd><img src="{{ $blogPost->featured_image_url }}" alt="" class="max-h-48 rounded-lg border border-black/10" onerror="this.style.display='none'"></dd>
                </div>
            @endif
        </div>

        @if($blogPost->excerpt_en || $blogPost->excerpt_tc)
            <div class="bg-white rounded-xl border border-black/10 p-6 blog-soft-shadow">
                <h3 class="text-sm font-medium text-[#615d59] mb-2">Excerpt</h3>
                <p class="text-[#31302e]">{{ $blogPost->excerpt_en ?: $blogPost->excerpt_tc }}</p>
            </div>
        @endif

        <div class="bg-white rounded-xl border border-black/10 p-6 blog-soft-shadow">
            <h3 class="text-sm font-medium text-[#615d59] mb-2">Content</h3>
            <div class="prose max-w-none text-[#31302e]">
                {!! $blogPost->content_en ?: $blogPost->content_tc ?: '<p class="text-[#a39e98]">—</p>' !!}
            </div>
        </div>
    </div>
</div>
</div>

@push('styles')
<style>
    .blog-admin-page {
        color: rgba(0, 0, 0, 0.95);
    }

    .blog-soft-shadow {
        box-shadow: rgba(0, 0, 0, 0.04) 0px 4px 18px,
                    rgba(0, 0, 0, 0.027) 0px 2.025px 7.84688px,
                    rgba(0, 0, 0, 0.02) 0px 0.8px 2.925px,
                    rgba(0, 0, 0, 0.01) 0px 0.175px 1.04062px;
    }
</style>
@endpush
@endsection
