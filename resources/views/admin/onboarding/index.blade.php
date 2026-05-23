@extends('admin.layouts.app')

@section('title', 'Onboarding Management')
@section('page-title', 'Onboarding Management')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">In-App Guidance System</h2>
                <p class="text-gray-600 mt-1">Manage user onboarding flows, walkthroughs, and tooltips</p>
            </div>
            <div class="flex space-x-3">
                <button onclick="window.onboardingSystem.startFlow('admin')" 
                        class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fas fa-play mr-2"></i>Test Admin Flow
                </button>
                <button onclick="resetAllFlows()" 
                        class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors">
                    <i class="fas fa-refresh mr-2"></i>Reset All Flows
                </button>
            </div>
        </div>
    </div>

    <!-- Flow Overview -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Default Flow -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Default Flow</h3>
                <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded-full">Active</span>
            </div>
            <p class="text-gray-600 text-sm mb-4">Basic onboarding for all users</p>
            <div class="space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Steps:</span>
                    <span class="font-medium">4</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Completion Rate:</span>
                    <span class="font-medium text-green-600">85%</span>
                </div>
            </div>
            <div class="mt-4 flex space-x-2">
                <button onclick="testFlow('default')" 
                        class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                    Test Flow
                </button>
                <button onclick="resetFlow('default')" 
                        class="text-red-600 hover:text-red-800 text-sm font-medium">
                    Reset
                </button>
            </div>
        </div>

        <!-- Admin Flow -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Admin Flow</h3>
                <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded-full">Active</span>
            </div>
            <p class="text-gray-600 text-sm mb-4">Administrator-specific onboarding</p>
            <div class="space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Steps:</span>
                    <span class="font-medium">4</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Completion Rate:</span>
                    <span class="font-medium text-green-600">92%</span>
                </div>
            </div>
            <div class="mt-4 flex space-x-2">
                <button onclick="testFlow('admin')" 
                        class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                    Test Flow
                </button>
                <button onclick="resetFlow('admin')" 
                        class="text-red-600 hover:text-red-800 text-sm font-medium">
                    Reset
                </button>
            </div>
        </div>

        <!-- Vendor Flow -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Vendor Flow</h3>
                <span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded-full">Draft</span>
            </div>
            <p class="text-gray-600 text-sm mb-4">Vendor-specific onboarding</p>
            <div class="space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Steps:</span>
                    <span class="font-medium">3</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Completion Rate:</span>
                    <span class="font-medium text-yellow-600">67%</span>
                </div>
            </div>
            <div class="mt-4 flex space-x-2">
                <button onclick="testFlow('vendor')" 
                        class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                    Test Flow
                </button>
                <button onclick="resetFlow('vendor')" 
                        class="text-red-600 hover:text-red-800 text-sm font-medium">
                    Reset
                </button>
            </div>
        </div>
    </div>

    <!-- User Progress Table -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">User Progress</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Flow</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Progress</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Last Updated</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200" id="userProgressTable">
                    <!-- Data will be loaded via JavaScript -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Include onboarding scripts -->
<x-onboarding-scripts :auto-start="false" />

<script>
// Load user progress data
async function loadUserProgress() {
    try {
        const response = await fetch('/api/onboarding/users');
        const data = await response.json();
        
        if (data.success) {
            displayUserProgress(data.users);
        }
    } catch (error) {
        console.error('Error loading user progress:', error);
    }
}

function displayUserProgress(users) {
    const tbody = document.getElementById('userProgressTable');
    tbody.innerHTML = '';

    users.forEach(user => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                    <div class="flex-shrink-0 h-10 w-10">
                        <img class="h-10 w-10 rounded-full" src="https://ui-avatars.com/api/?name=${encodeURIComponent(user.name)}&background=3b82f6&color=fff" alt="">
                    </div>
                    <div class="ml-4">
                        <div class="text-sm font-medium text-gray-900">${user.name}</div>
                        <div class="text-sm text-gray-500">${user.email}</div>
                    </div>
                </div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${user.flow_name}</td>
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                    <div class="w-full bg-gray-200 rounded-full h-2 mr-2">
                        <div class="bg-blue-600 h-2 rounded-full" style="width: ${user.progress_percentage}%"></div>
                    </div>
                    <span class="text-sm text-gray-600">${user.progress_percentage}%</span>
                </div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${user.status === 'completed' ? 'bg-green-100 text-green-800' : user.status === 'in_progress' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800'}">
                    ${user.status}
                </span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${user.updated_at}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <button onclick="resetUserFlow(${user.user_id}, '${user.flow_name}')" 
                        class="text-red-600 hover:text-red-900">Reset</button>
            </td>
        `;
        tbody.appendChild(row);
    });
}

// Test a specific flow
async function testFlow(flowName) {
    if (window.onboardingSystem) {
        await window.onboardingSystem.startFlow(flowName);
    }
}

// Reset a specific flow for all users
async function resetFlow(flowName) {
    if (confirm(`Are you sure you want to reset the ${flowName} flow for all users?`)) {
        try {
            const response = await fetch(`/admin/onboarding/flows/${flowName}/reset-all`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });
            
            const data = await response.json();
            
            if (data.success) {
                alert('Flow reset successfully');
                loadUserProgress();
            } else {
                alert('Error resetting flow');
            }
        } catch (error) {
            console.error('Error resetting flow:', error);
            alert('Error resetting flow');
        }
    }
}

// Reset flow for specific user
async function resetUserFlow(userId, flowName) {
    if (confirm(`Are you sure you want to reset the ${flowName} flow for this user?`)) {
        try {
            const response = await fetch('/api/onboarding/reset-flow', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    flow: flowName,
                    user_id: userId
                })
            });
            
            const data = await response.json();
            
            if (data.success) {
                alert('User flow reset successfully');
                loadUserProgress();
            } else {
                alert('Error resetting user flow');
            }
        } catch (error) {
            console.error('Error resetting user flow:', error);
            alert('Error resetting user flow');
        }
    }
}

// Reset all flows
async function resetAllFlows() {
    if (confirm('Are you sure you want to reset ALL onboarding flows for ALL users? This action cannot be undone.')) {
        try {
            const flows = ['default', 'admin', 'vendor'];
            
            for (const flow of flows) {
                await fetch(`/admin/onboarding/flows/${flow}/reset-all`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
            }
            
            alert('All flows reset successfully');
            loadUserProgress();
        } catch (error) {
            console.error('Error resetting all flows:', error);
            alert('Error resetting all flows');
        }
    }
}

// Load data on page load
document.addEventListener('DOMContentLoaded', function() {
    loadUserProgress();
});
</script>
@endsection
