<tbody id="customers-table-body">
    @forelse($customers as $customer)
    <tr class="customer-row" data-customer-url="{{ route('admin.users.customers.show', $customer) }}">
        <td class="whitespace-nowrap" onclick="event.stopPropagation()">
            <div class="flex items-center">
                <label class="custom-checkbox">
                    <input type="checkbox" class="customer-checkbox" value="{{ $customer->id }}" onchange="updateSelectedCustomers()" aria-label="Select {{ $customer->name }}">
                    <div class="checkbox-visual">
                        <div class="checkbox-checkmark">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                    </div>
                </label>
            </div>
        </td>
        <td class="whitespace-nowrap">
            <div class="flex items-center gap-3 min-w-0">
                <img class="customer-avatar"
                     src="https://ui-avatars.com/api/?name={{ urlencode($customer->name) }}&background=0075de&color=fff&size=80"
                     width="40" height="40"
                     alt="">
                <div class="min-w-0">
                    <div class="customer-cell-name truncate">{{ $customer->name }}</div>
                    <div class="customer-cell-meta truncate">{{ $customer->email }}</div>
                </div>
            </div>
        </td>
        <td class="whitespace-nowrap">
            @include('admin.customer.partials.account-status-pill', ['blacklisted' => $customer->is_blacklisted, 'status' => $customer->account_status])
        </td>
        <td class="whitespace-nowrap customer-cell-date text-right">
            {{ $customer->created_at->format('M j, Y') }}
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="4" class="px-6 py-14 text-center bg-white border-b-0">
            <div class="flex flex-col items-center justify-center max-w-sm mx-auto">
                <div class="w-14 h-14 rounded-full bg-gray-100 border border-gray-200 flex items-center justify-center mb-4">
                    <i class="fas fa-users text-gray-400 text-xl" aria-hidden="true"></i>
                </div>
                <h3 class="text-base font-semibold text-gray-900 mb-1">No customers found</h3>
                <p class="text-sm text-gray-500 mb-5 leading-relaxed">No customers match your current filters. Try clearing search or dates.</p>
                <button type="button" onclick="clearAllFilters()" class="inline-flex items-center px-4 py-2 rounded-md bg-gray-800 text-white text-sm font-medium hover:bg-gray-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-gray-400 focus-visible:ring-offset-2">
                    <i class="fas fa-refresh mr-2" aria-hidden="true"></i>Clear filters
                </button>
            </div>
        </td>
    </tr>
    @endforelse
</tbody>

