<div class="inline-flex items-center gap-2">
    <a href="{{ route('admin.content.legal-documents.edit', $document->id) }}"
        class="inline-flex items-center rounded-md px-2 py-1 text-[#0075de] font-medium hover:bg-[#e8f3ff] transition-colors">
        Edit
    </a>

    <button type="button"
        class="inline-flex items-center rounded-md px-2 py-1 {{ $document->is_active ? 'text-[#615d59] hover:bg-[#f6f5f4]' : 'text-green-700 hover:bg-green-50' }} font-medium transition-colors js-legal-toggle"
        data-url="{{ route('admin.content.legal-documents.toggle-active', $document->id) }}">
        {{ $document->is_active ? 'Deactivate' : 'Activate' }}
    </button>

    @if(! $isFixedType)
        <form action="{{ route('admin.content.legal-documents.destroy', $document->id) }}" method="post" class="inline js-delete-legal-document-form">
            @csrf
            @method('DELETE')
            <button type="submit" class="inline-flex items-center rounded-md px-2 py-1 text-red-600 font-medium hover:bg-red-50 transition-colors">
                Delete
            </button>
        </form>
    @endif
</div>
