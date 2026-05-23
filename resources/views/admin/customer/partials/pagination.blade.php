@if($customers->hasPages())
<div class="customer-table-foot px-4 py-3 sm:px-6" id="pagination-container">
    {{ $customers->links() }}
</div>
@endif

