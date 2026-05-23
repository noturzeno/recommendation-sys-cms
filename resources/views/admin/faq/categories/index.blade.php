@extends('admin.layouts.app')

@section('title', 'FAQ categories')
@section('page-title', 'FAQ categories')

@section('content')
<div class="p-6">
    @include('admin.partials.breadcrumb', [
        'items' => [
            ['label' => 'Page', 'url' => route('admin.page.faq.edit')],
            ['label' => 'FAQ categories', 'url' => null],
        ],
    ])

    @if(session('success'))
        <div class="mb-4 p-3 text-sm text-green-700 bg-green-50 border border-green-200 rounded-md">{{ session('success') }}</div>
    @endif

    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-[#615d59] max-w-2xl">Sidebar jump links on the FAQ page (Figma: 關於xBirds, 賬戶管理, etc.). Slugs are used as in-page anchors.</p>
        <a href="{{ route('admin.page.faq.edit') }}" class="text-sm font-semibold text-[#0075de] hover:underline">← FAQ page banner</a>
    </div>

    <div class="border border-gray-200 rounded-xl overflow-hidden bg-white shadow-sm">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sort</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Label</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Slug</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Icon</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Items</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($categories as $category)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $category->sort_order }}</td>
                        <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $category->label }}</td>
                        <td class="px-4 py-3 text-sm text-gray-500 font-mono">{{ $category->slug }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $category->icon_key }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $category->items_count }}</td>
                        <td class="px-4 py-3">
                            @if($category->is_active)
                                <span class="inline-flex px-2 py-0.5 text-xs font-medium rounded bg-green-100 text-green-800">Active</span>
                            @else
                                <span class="inline-flex px-2 py-0.5 text-xs font-medium rounded bg-gray-100 text-gray-600">Inactive</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.faq.categories.edit', $category) }}" class="text-sm font-medium text-[#0075de] hover:underline">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-sm text-gray-500">No categories. Run <code class="text-xs bg-gray-100 px-1 rounded">php artisan db:seed --class=FaqPageSeeder</code>.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
