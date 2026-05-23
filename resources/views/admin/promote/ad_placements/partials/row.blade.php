<tr class="hover:bg-black/[0.02]">
    <td class="px-4 py-3 font-medium text-[rgba(0,0,0,0.95)]">{{ $placement->label }}</td>
    <td class="px-4 py-3"><code class="text-xs bg-black/[0.05] px-2 py-0.5 rounded">{{ $placement->key }}</code></td>
    <td class="px-4 py-3">
        @if($placement->google_enabled)
            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">On</span>
        @else
            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-[#615d59] border border-black/10">Off</span>
        @endif
    </td>
    <td class="px-4 py-3">
        @if($placement->custom_enabled)
            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">On</span>
        @else
            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-[#615d59] border border-black/10">Off</span>
        @endif
    </td>
    <td class="px-4 py-3 text-right">
        <a href="{{ route('admin.promote.ad-placements.edit', $placement) }}" class="text-[#0075de] font-semibold hover:underline">Edit</a>
    </td>
</tr>
