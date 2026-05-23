@extends('admin.layouts.app')

@section('title', 'Blog Posts')

@section('content')
<div class="p-6 blog-admin-page">
    <div class="max-w-7xl mx-auto space-y-6">
    <div class="z-40 bg-white rounded-xl border border-black/10 px-6 py-5 blog-soft-shadow">
        <div class="flex justify-between items-center flex-wrap gap-4">
            <div>
                <h1 class="text-2xl font-bold text-[rgba(0,0,0,0.95)] tracking-[-0.25px]">Blog Posts</h1>
                <p class="text-[#615d59] mt-1">Manage xBirds blog content (情報區).</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.content.blog-categories.index') }}" class="inline-flex items-center px-4 py-2 bg-black/5 text-[rgba(0,0,0,0.95)] text-sm font-semibold rounded-md border border-black/10 hover:bg-black/10 transition-colors">
                    <i class="fas fa-folder mr-2"></i>Categories
                </a>
                <a href="{{ route('admin.content.blog-posts.create') }}" class="inline-flex items-center px-4 py-2 bg-[#0075de] text-white text-sm font-semibold rounded-md hover:bg-[#005bab] transition-colors">
                    <i class="fas fa-plus mr-2"></i>New Post
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 text-sm text-green-700 bg-green-50 border border-green-200 rounded-lg">{{ session('success') }}</div>
    @endif

    {{-- Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-lg border border-black/10 p-4 blog-soft-shadow-sm">
            <p class="text-sm text-[#615d59]">Total</p>
            <p class="text-2xl font-semibold text-[rgba(0,0,0,0.95)]">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-white rounded-lg border border-black/10 p-4 blog-soft-shadow-sm">
            <p class="text-sm text-[#615d59]">Published</p>
            <p class="text-2xl font-semibold text-green-600">{{ $stats['published'] }}</p>
        </div>
        <div class="bg-white rounded-lg border border-black/10 p-4 blog-soft-shadow-sm">
            <p class="text-sm text-[#615d59]">Draft</p>
            <p class="text-2xl font-semibold text-amber-600">{{ $stats['draft'] }}</p>
        </div>
        <div class="bg-white rounded-lg border border-black/10 p-4 blog-soft-shadow-sm">
            <p class="text-sm text-[#615d59]">Archived</p>
            <p class="text-2xl font-semibold text-gray-600">{{ $stats['archived'] }}</p>
        </div>
    </div>

    {{-- Filters --}}
    <form method="get" class="mb-4 flex flex-wrap gap-3 items-end bg-white rounded-xl border border-black/10 p-4 blog-soft-shadow-sm">
        <div>
            <label class="block text-xs font-medium text-[#615d59] mb-1">Search</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Title, excerpt, slug…"
                class="px-3 py-2 text-sm border border-[#dddddd] rounded-md w-48 focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8]">
        </div>
        <div>
            <label class="block text-xs font-medium text-[#615d59] mb-1">Status</label>
            <select name="status" class="px-3 py-2 text-sm border border-[#dddddd] rounded-md focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8]">
                <option value="">All</option>
                <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                <option value="archived" {{ request('status') === 'archived' ? 'selected' : '' }}>Archived</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-[#615d59] mb-1">Category</label>
            <select name="blog_category_id" class="px-3 py-2 text-sm border border-[#dddddd] rounded-md focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8]">
                <option value="">All</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('blog_category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name_en }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-[#615d59] mb-1">Featured</label>
            <select name="is_featured" class="px-3 py-2 text-sm border border-[#dddddd] rounded-md focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8]">
                <option value="">All</option>
                <option value="1" {{ request('is_featured') === '1' ? 'selected' : '' }}>Yes</option>
                <option value="0" {{ request('is_featured') === '0' ? 'selected' : '' }}>No</option>
            </select>
        </div>
        <button type="submit" class="px-4 py-2 bg-[#0075de] text-white text-sm font-semibold rounded-md hover:bg-[#005bab]">Filter</button>
        @if(request()->hasAny(['search','status','is_featured','blog_category_id']))
            <a href="{{ route('admin.content.blog-posts.index') }}" class="px-4 py-2 text-gray-600 text-sm hover:text-gray-900">Clear</a>
        @endif
    </form>

    <div class="bg-white rounded-xl border border-black/10 overflow-hidden blog-soft-shadow">
        @if($posts->isEmpty())
            <div class="p-8 text-center text-[#615d59]">No blog posts yet. <a href="{{ route('admin.content.blog-posts.create') }}" class="text-[#0075de] hover:underline">Create one</a>.</div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-black/10">
                    <thead class="bg-[#f6f5f4]">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-[#615d59] uppercase">Title</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-[#615d59] uppercase">Category</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-[#615d59] uppercase">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-[#615d59] uppercase">Featured</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-[#615d59] uppercase">Published</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-[#615d59] uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/10">
                        @foreach($posts as $post)
                            <tr class="hover:bg-[#f6f5f4]/60">
                                <td class="px-4 py-3">
                                    <a href="{{ route('admin.content.blog-posts.show', $post) }}" class="text-[#0075de] hover:underline font-medium">{{ $post->title_en ?: $post->title_tc }}</a>
                                    @if($post->slug)
                                        <span class="text-xs text-[#a39e98] block">{{ $post->slug }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-sm text-[#615d59]">{{ $post->category?->name_en ?? '—' }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-0.5 text-xs rounded-full
                                        {{ $post->status === 'published' ? 'bg-green-100 text-green-800' : ($post->status === 'archived' ? 'bg-gray-100 text-gray-800' : 'bg-amber-100 text-amber-800') }}">
                                        {{ $post->status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">{{ $post->is_featured ? '★' : '—' }}</td>
                                <td class="px-4 py-3 text-sm text-[#615d59]">{{ $post->published_at?->format('Y-m-d H:i') ?? '—' }}</td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('admin.content.blog-posts.edit', $post) }}" class="text-[#615d59] hover:text-[rgba(0,0,0,0.95)] text-sm mr-2">Edit</a>
                                    <a href="{{ route('admin.content.blog-posts.show', $post) }}" class="text-[#615d59] hover:text-[rgba(0,0,0,0.95)] text-sm mr-2">View</a>
                                    @if($post->status === 'published')
                                        <form action="{{ route('admin.content.blog-posts.unpublish', $post) }}" method="post" class="inline">
                                            @csrf
                                            @method('patch')
                                            <button type="submit" class="text-amber-600 hover:underline text-sm">Unpublish</button>
                                        </form>
                                    @else
                                        <form action="{{ route('admin.content.blog-posts.publish', $post) }}" method="post" class="inline">
                                            @csrf
                                            @method('patch')
                                            <button type="submit" class="text-green-600 hover:underline text-sm">Publish</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t border-black/10">
                {{ $posts->withQueryString()->links() }}
            </div>
        @endif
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

    .blog-soft-shadow-sm {
        box-shadow: rgba(0, 0, 0, 0.02) 0px 1px 3px;
    }
</style>
@endpush
@endsection
