@extends('admin.layouts.app')

@section('title', 'Edit FAQ category')
@section('page-title', 'Edit FAQ category')

@section('content')
<div class="p-6 max-w-3xl">
    @include('admin.partials.breadcrumb', [
        'items' => [
            ['label' => 'FAQ categories', 'url' => route('admin.faq.categories.index')],
            ['label' => $category->label, 'url' => null],
        ],
    ])

    @if($errors->any())
        <div class="mb-4 p-4 text-sm bg-red-50 border border-red-200 rounded-lg">
            <ul class="list-disc list-inside text-red-700">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.faq.categories.update', $category) }}" method="post" class="bg-white rounded-xl border border-black/10 p-6 space-y-4 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
        @csrf
        @method('put')

        <div>
            <label class="block text-sm font-medium text-[#615d59] mb-1">Label</label>
            <input type="text" name="label" value="{{ old('label', $category->label) }}" required maxlength="120"
                class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-[#615d59] mb-1">Slug (anchor)</label>
            <input type="text" name="slug" value="{{ old('slug', $category->slug) }}" required maxlength="80" pattern="[a-z0-9]+(?:-[a-z0-9]+)*"
                class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm font-mono">
            <p class="mt-1 text-xs text-[#a39e98]">Lowercase letters, numbers, hyphens only.</p>
        </div>
        <div>
            <label class="block text-sm font-medium text-[#615d59] mb-1">Icon key</label>
            <select name="icon_key" class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm">
                @foreach($iconKeys as $iconKey)
                    <option value="{{ $iconKey }}" @selected(old('icon_key', $category->icon_key) === $iconKey)>{{ $iconKey }}</option>
                @endforeach
            </select>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-[#615d59] mb-1">Sort order</label>
                <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $category->sort_order) }}"
                    class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm">
            </div>
            <div class="flex items-end">
                <label class="inline-flex items-center gap-2 text-sm">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active))
                        class="rounded border-black/20 text-[#0075de]">
                    Active
                </label>
            </div>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-5 py-2.5 bg-[#0075de] text-white text-sm font-semibold rounded-lg hover:bg-[#005bab]">Save</button>
            <a href="{{ route('admin.faq.categories.index') }}" class="px-5 py-2.5 border border-black/10 text-sm font-semibold text-[#615d59] rounded-lg hover:bg-[#f6f5f4]">Cancel</a>
        </div>
    </form>
</div>
@endsection
