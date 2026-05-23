@extends('admin.layouts.app')

@section('title', 'Edit ad placement')
@section('page-title', 'Edit ad placement')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="bg-white rounded-xl border border-black/10 px-6 py-5 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
        <div class="flex justify-between items-start gap-4">
            <div>
                <h1 class="text-2xl font-bold text-[rgba(0,0,0,0.95)] tracking-tight">Edit placement</h1>
                <p class="text-[#615d59] mt-1">{{ $adPlacement->label }}</p>
                <p class="text-xs text-[#a39e98] mt-2">Template key: <code class="bg-black/[0.05] px-1.5 py-0.5 rounded">{{ $adPlacement->key }}</code></p>
            </div>
            <a href="{{ route('admin.promote.ad-placements.index') }}" class="text-sm font-semibold text-[#0075de] hover:underline shrink-0">← Back</a>
        </div>
    </div>

    @if($errors->any())
        <div class="p-4 text-sm bg-red-50 border-l-4 border-red-500 rounded-r-lg">
            <ul class="list-disc list-inside text-red-700">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.promote.ad-placements.update', $adPlacement) }}" method="post" class="space-y-6">
        @csrf
        @method('put')

        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
            <h2 class="text-sm font-semibold text-[rgba(0,0,0,0.95)] mb-4">General</h2>
            <div>
                <label for="label" class="block text-sm font-medium text-[#31302e] mb-1">Label <span class="text-red-500">*</span></label>
                <input type="text" id="label" name="label" value="{{ old('label', $adPlacement->label) }}" required
                    class="w-full px-3 py-2 border border-[#dddddd] rounded-md focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8]">
            </div>
        </div>

        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
            <div class="flex items-center justify-between gap-4 mb-4">
                <h2 class="text-sm font-semibold text-[rgba(0,0,0,0.95)]">Google ads (AdSense)</h2>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="hidden" name="google_enabled" value="0">
                    <input type="checkbox" name="google_enabled" value="1" class="sr-only peer"
                        {{ old('google_enabled', $adPlacement->google_enabled) ? 'checked' : '' }}>
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-[#097fe8]/35 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#0075de]"></div>
                    <span class="ml-3 text-sm text-[#31302e]">Enabled</span>
                </label>
            </div>
            @if(!$googleAdClient)
                <p class="text-xs text-amber-800 bg-amber-50 border border-amber-200 rounded-md px-3 py-2 mb-4">Set the global AdSense client ID on the ad placements index page for ads to serve.</p>
            @endif
            <div class="space-y-4">
                <div>
                    <label for="google_ad_slot" class="block text-sm font-medium text-[#31302e] mb-1">Ad slot ID</label>
                    <input type="text" id="google_ad_slot" name="google_ad_slot" value="{{ old('google_ad_slot', $adPlacement->google_ad_slot) }}"
                        class="w-full px-3 py-2 border border-[#dddddd] rounded-md focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8]"
                        placeholder="e.g. 1234567890">
                </div>
                <div>
                    <label for="google_ad_format" class="block text-sm font-medium text-[#31302e] mb-1">Ad format (optional)</label>
                    <input type="text" id="google_ad_format" name="google_ad_format" value="{{ old('google_ad_format', $adPlacement->google_ad_format) }}"
                        class="w-full px-3 py-2 border border-[#dddddd] rounded-md focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8]"
                        placeholder="e.g. auto, rectangle, horizontal">
                </div>
                <label class="flex items-center gap-2">
                    <input type="hidden" name="google_full_width_responsive" value="0">
                    <input type="checkbox" name="google_full_width_responsive" value="1"
                        {{ old('google_full_width_responsive', $adPlacement->google_full_width_responsive) ? 'checked' : '' }}
                        class="rounded border-gray-300 text-[#0075de] focus:ring-[#097fe8]">
                    <span class="text-sm text-[#31302e]">Full-width responsive</span>
                </label>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-black/10 p-6 shadow-[0px_4px_18px_rgba(0,0,0,0.04)]">
            <div class="flex items-center justify-between gap-4 mb-4">
                <h2 class="text-sm font-semibold text-[rgba(0,0,0,0.95)]">Custom ad</h2>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="hidden" name="custom_enabled" value="0">
                    <input type="checkbox" name="custom_enabled" value="1" class="sr-only peer"
                        {{ old('custom_enabled', $adPlacement->custom_enabled) ? 'checked' : '' }}>
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-[#097fe8]/35 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#0075de]"></div>
                    <span class="ml-3 text-sm text-[#31302e]">Enabled</span>
                </label>
            </div>
            <div class="space-y-4">
                <div>
                    <label for="custom_image_url" class="block text-sm font-medium text-[#31302e] mb-1">Image URL</label>
                    <div class="flex gap-2 items-center lfm-url-field">
                        <input type="text" id="custom_image_url" name="custom_image_url" value="{{ old('custom_image_url', $adPlacement->custom_image_url) }}"
                            class="flex-1 px-3 py-2 border border-[#dddddd] rounded-md focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8]"
                            placeholder="https://…">
                        <button type="button" class="js-lfm-pick-image shrink-0 text-sm font-semibold text-[#0075de] px-3 py-2 border border-[#0075de]/30 rounded-md whitespace-nowrap">Library</button>
                    </div>
                </div>
                <div>
                    <label for="custom_target_url" class="block text-sm font-medium text-[#31302e] mb-1">Click URL</label>
                    <input type="text" id="custom_target_url" name="custom_target_url" value="{{ old('custom_target_url', $adPlacement->custom_target_url) }}"
                        class="w-full px-3 py-2 border border-[#dddddd] rounded-md focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8]"
                        placeholder="https://…">
                </div>
                <div>
                    <label for="custom_alt_text" class="block text-sm font-medium text-[#31302e] mb-1">Alt text</label>
                    <input type="text" id="custom_alt_text" name="custom_alt_text" value="{{ old('custom_alt_text', $adPlacement->custom_alt_text) }}"
                        class="w-full px-3 py-2 border border-[#dddddd] rounded-md focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8]">
                </div>
                <div>
                    <label for="custom_html" class="block text-sm font-medium text-[#31302e] mb-1">Custom HTML (trusted admins only)</label>
                    <textarea id="custom_html" name="custom_html" rows="5"
                        class="w-full px-3 py-2 border border-[#dddddd] rounded-md focus:ring-2 focus:ring-[#097fe8] focus:border-[#097fe8] font-mono text-xs">{{ old('custom_html', $adPlacement->custom_html) }}</textarea>
                    <p class="text-xs text-[#a39e98] mt-1">Raw HTML is rendered on the public site; only paste content from trusted sources.</p>
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.promote.ad-placements.index') }}" class="px-6 py-2 bg-black/5 text-[rgba(0,0,0,0.95)] font-semibold rounded-md border border-black/10 hover:bg-black/10">Cancel</a>
            <button type="submit" class="px-6 py-2 bg-[#0075de] text-white font-semibold rounded-md hover:bg-[#005bab]">Save placement</button>
        </div>
    </form>
</div>
@endsection
