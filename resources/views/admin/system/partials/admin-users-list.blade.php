<div id="admin-users-list-content">
@forelse($adminUsers as $admin)
<div class="admin-user-item" data-status="{{ $admin->account_status ?? 'active' }}">
    <div class="flex items-center justify-between py-3 border-b border-gray-100 last:border-b-0">
        <div class="flex items-center space-x-4">
            <img src="https://ui-avatars.com/api/?name={{ urlencode($admin->name) }}&background=31302e&color=fff" 
                 alt="Admin" class="w-10 h-10 rounded-full">
            <div class="admin-basic-info cursor-pointer hover:bg-gray-50 rounded-lg px-2 py-1 -mx-2 -my-1 transition-all duration-200 group"
                 data-admin-id="{{ $admin->id }}"
                 data-admin-name="{{ $admin->name }}"
                 data-admin-email="{{ $admin->email }}"
                 data-admin-phone="{{ $admin->phone ?? '' }}"
                 data-admin-status="{{ $admin->account_status ?? 'active' }}"
                 data-admin-role="{{ $admin->role ?? 'admin' }}"
                 data-admin-created="{{ $admin->created_at ? $admin->created_at->format('M d, Y') : '' }}">
                <p class="text-sm font-medium text-gray-900 group-hover:text-[#0075de] transition-colors">{{ $admin->name }}</p>
                <p class="text-xs text-gray-500 group-hover:text-gray-600 transition-colors">{{ $admin->email }}</p>
            </div>
        </div>
        <div class="flex items-center space-x-3">
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                @if($admin->account_status === 'active') bg-green-100 text-green-800
                @elseif($admin->account_status === 'suspended') bg-yellow-100 text-yellow-800
                @else bg-gray-100 text-gray-800 @endif">
                {{ ucfirst($admin->account_status ?? 'active') }}
            </span>
            <div class="flex space-x-2">
                <button type="button" class="edit-admin-btn group inline-flex items-center justify-center px-4 py-2 bg-[#0075de] text-white hover:bg-[#005bab] rounded-[4px] transition-all duration-200 text-sm font-semibold border border-transparent shadow-[0px_1px_3px_rgba(0,0,0,0.01)] hover:shadow-[0px_4px_18px_rgba(0,0,0,0.04)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2 active:scale-[0.98]" 
                        title="Edit Admin" 
                        data-admin-id="{{ $admin->id }}"
                        data-admin-name="{{ $admin->name }}"
                        data-admin-email="{{ $admin->email }}"
                        data-admin-phone="{{ $admin->phone ?? '' }}"
                        data-admin-status="{{ $admin->account_status ?? 'active' }}"
                        data-admin-role="{{ $admin->role ?? 'admin' }}">
                    <i class="fas fa-edit mr-2 text-sm"></i>
                    <span>Edit</span>
                </button>
            </div>
        </div>
    </div>
</div>
@empty
<div class="text-center py-8">
    <i class="fas fa-user-shield text-gray-300 text-3xl mb-2"></i>
    <p class="text-gray-500 text-sm">No admin users found</p>
</div>
@endforelse
</div>

@if(method_exists($adminUsers, 'hasPages') && $adminUsers->hasPages())
<div class="mt-6 flex flex-col sm:flex-row items-center justify-between border-t border-gray-200 pt-4 gap-4" id="admin-users-pagination">
    <div class="flex items-center text-sm text-gray-700">
        <span>Showing {{ $adminUsers->firstItem() }} to {{ $adminUsers->lastItem() }} of {{ $adminUsers->total() }} results</span>
    </div>
    <div class="flex items-center">
        {{ $adminUsers->links('pagination::tailwind') }}
    </div>
</div>
@endif

