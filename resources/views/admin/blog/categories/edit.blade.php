@extends('admin.layouts.app')

@section('title', 'Edit Blog Category')

@section('content')
<div class="p-6 blog-admin-page">
    <div class="max-w-4xl mx-auto space-y-6">
    <div class="z-40 bg-white rounded-xl border border-black/10 px-6 py-5 blog-soft-shadow">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-[rgba(0,0,0,0.95)] tracking-[-0.25px]">Edit Blog Category</h1>
                <p class="text-[#615d59] mt-1">{{ $blogCategory->name_en }}</p>
            </div>
            <a href="{{ route('admin.content.blog-categories.index') }}" class="text-[#615d59] hover:text-[rgba(0,0,0,0.95)]">← Back to list</a>
        </div>
    </div>

    @if($errors->any())
        <div class="mb-4 p-4 text-sm bg-red-50 border-l-4 border-red-500 rounded-r-lg">
            <ul class="list-disc list-inside text-red-700">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.content.blog-categories.update', $blogCategory) }}" method="post" class="space-y-6 max-w-xl">
        @csrf
        @method('put')

        <div class="bg-white rounded-xl border border-black/10 p-6 blog-soft-shadow">
            <div class="space-y-4">
                <div>
                    <label for="name_en" class="block text-sm font-medium text-[#31302e] mb-1">Name <span class="text-red-500">*</span></label>
                    <input type="text" id="name_en" name="name_en" value="{{ old('name_en', $blogCategory->name_en) }}" required
                        class="w-full px-3 py-2 border border-[#dddddd] rounded-md focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8]" placeholder="e.g. New Info">
                </div>
                <div>
                    <label for="slug" class="block text-sm font-medium text-[#31302e] mb-1">Slug <span class="text-red-500">*</span></label>
                    <input type="text" id="slug" name="slug" value="{{ old('slug', $blogCategory->slug) }}" required
                        class="w-full px-3 py-2 border border-[#dddddd] rounded-md focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8]">
                </div>
                <div>
                    <label for="icon_url" class="block text-sm font-medium text-[#31302e] mb-1">Icon URL</label>
                    <input type="url" id="icon_url" name="icon_url" value="{{ old('icon_url', $blogCategory->icon_url) }}"
                        class="w-full px-3 py-2 border border-[#dddddd] rounded-md focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8]">
                </div>
                <div>
                    <label for="sort_order" class="block text-sm font-medium text-[#31302e] mb-1">Sort order</label>
                    <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $blogCategory->sort_order) }}" min="0"
                        class="w-full px-3 py-2 border border-[#dddddd] rounded-md focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8]">
                </div>
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $blogCategory->is_active) ? 'checked' : '' }}
                        class="rounded border-gray-300 text-[#0075de] focus:ring-[#097fe8]">
                    <span class="text-sm text-[#31302e]">Active</span>
                </label>
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.content.blog-categories.index') }}" class="px-6 py-2 bg-black/5 text-[rgba(0,0,0,0.95)] font-semibold rounded-md border border-black/10 hover:bg-black/10">Cancel</a>
            <button type="submit" class="px-6 py-2 bg-[#0075de] text-white font-semibold rounded-md hover:bg-[#005bab]">Update Category</button>
        </div>
    </form>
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
