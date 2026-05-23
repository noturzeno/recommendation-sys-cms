@extends('admin.layouts.app')

@section('title', 'Blog Categories')

@section('content')
<div class="p-6 blog-admin-page">
    <div class="max-w-7xl mx-auto space-y-6">
    <div class="z-40 bg-white rounded-xl border border-black/10 px-6 py-5 blog-soft-shadow">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-[rgba(0,0,0,0.95)] tracking-[-0.25px]">Blog Categories</h1>
                <p class="text-[#615d59] mt-1">Categories for blog posts (e.g. New Info, Points Reward).</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.content.blog-posts.index') }}" class="inline-flex items-center px-4 py-2 bg-black/5 text-[rgba(0,0,0,0.95)] text-sm font-semibold rounded-md border border-black/10 hover:bg-black/10">Blog Posts</a>
                <a href="{{ route('admin.content.blog-categories.create') }}" class="inline-flex items-center px-4 py-2 bg-[#0075de] text-white text-sm font-semibold rounded-md hover:bg-[#005bab]">
                    <i class="fas fa-plus mr-2"></i>New Category
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 text-sm text-green-700 bg-green-50 border border-green-200 rounded-lg">{{ session('success') }}</div>
    @endif

    <form method="get" class="mb-4 flex flex-wrap gap-3 items-end bg-white rounded-xl border border-black/10 p-4 blog-soft-shadow-sm">
        <div>
            <label class="block text-xs font-medium text-[#615d59] mb-1">Search</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Name…" class="px-3 py-2 text-sm border border-[#dddddd] rounded-md w-48 focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8]">
        </div>
        <div>
            <label class="block text-xs font-medium text-[#615d59] mb-1">Active</label>
            <select name="is_active" class="px-3 py-2 text-sm border border-[#dddddd] rounded-md focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8]">
                <option value="">All</option>
                <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>Yes</option>
                <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>No</option>
            </select>
        </div>
        <button type="submit" class="px-4 py-2 bg-[#0075de] text-white text-sm font-semibold rounded-md hover:bg-[#005bab]">Filter</button>
    </form>

    <div class="bg-white rounded-xl border border-black/10 overflow-hidden blog-soft-shadow">
        @if($categories->isEmpty())
            <div class="p-8 text-center text-[#615d59]">No categories yet. <a href="{{ route('admin.content.blog-categories.create') }}" class="text-[#0075de] hover:underline">Create one</a>.</div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-black/10">
                    <thead class="bg-[#f6f5f4]">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-[#615d59] uppercase">Name</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-[#615d59] uppercase">Slug</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-[#615d59] uppercase">Sort</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-[#615d59] uppercase">Posts</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-[#615d59] uppercase">Active</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-[#615d59] uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/10">
                        @foreach($categories as $cat)
                            <tr class="hover:bg-[#f6f5f4]/60">
                                <td class="px-4 py-3 font-medium">{{ $cat->name_en }}</td>
                                <td class="px-4 py-3 text-sm text-[#615d59] font-mono">{{ $cat->slug }}</td>
                                <td class="px-4 py-3 text-sm">{{ $cat->sort_order }}</td>
                                <td class="px-4 py-3 text-sm">{{ $cat->blog_posts_count ?? 0 }}</td>
                                <td class="px-4 py-3">{{ $cat->is_active ? 'Yes' : 'No' }}</td>
                                <td class="px-4 py-3 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.content.blog-categories.edit', $cat) }}" class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-[#0075de] border border-[#0075de]/25 bg-[#f2f9ff] rounded-md hover:bg-[#e6f3ff]">Edit</a>
                                        <form action="{{ route('admin.content.blog-categories.destroy', $cat) }}" method="post" class="inline" onsubmit="return confirm('Delete this category?');">
                                            @csrf
                                            @method('delete')
                                            <button type="submit" class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-[#dd5b00] border border-[#dd5b00]/25 bg-[#fff8f0] rounded-md hover:bg-[#ffefe4]">
                                                <i class="fas fa-trash mr-1.5"></i>Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t border-black/10">
                {{ $categories->withQueryString()->links() }}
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
