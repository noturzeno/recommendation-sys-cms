<div class="table-actions" onclick="event.stopPropagation();">
    <a href="{{ route('admin.shops.edit', $shop) }}" class="inline-flex items-center px-2.5 py-1 text-xs font-medium text-[#0075de] border border-[#0075de]/25 bg-[#f2f9ff] rounded-md hover:bg-[#e6f3ff]">Edit</a>
    <form action="{{ route('admin.shops.destroy', $shop) }}" method="POST" class="inline" onsubmit="return confirm('Delete this shop?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="inline-flex items-center px-2.5 py-1 text-xs font-medium text-[#dd5b00] border border-[#dd5b00]/25 bg-[#fff8f0] rounded-md hover:bg-[#ffefe4]">
            <i class="fas fa-trash mr-1"></i>Delete
        </button>
    </form>
</div>
