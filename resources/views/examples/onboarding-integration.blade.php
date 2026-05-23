{{-- Example: How to integrate onboarding into your existing views --}}

{{-- 1. Include onboarding scripts in your layout --}}
@extends('admin.layouts.app')

@section('title', 'Dashboard with Onboarding')
@section('page-title', 'Dashboard')

{{-- 2. Add onboarding data attributes to elements you want to highlight --}}
@section('content')
<div class="space-y-6">
    <!-- Dashboard Header with onboarding trigger -->
    <div class="dashboard-header" data-onboarding="dashboard-overview">
        <h1 class="text-2xl font-bold text-gray-900">Welcome to your Dashboard</h1>
        <p class="text-gray-600">Here's an overview of your platform activity</p>
    </div>

    <!-- Navigation Menu with onboarding trigger -->
    <div class="sidebar-nav" data-onboarding="navigation-menu">
        <nav class="space-y-2">
            <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg">
                <i class="fas fa-home mr-3"></i>Dashboard
            </a>
            <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg">
                <i class="fas fa-book mr-3"></i>Courses
            </a>
            <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg">
                <i class="fas fa-user s mr-3"></i>Users
            </a>
        </nav>
    </div>

    <!-- User Menu with onboarding trigger -->
    <div class="user-menu" data-onboarding="user-profile">
        <div class="flex items-center space-x-3">
            <img src="https://ui-avatars.com/api/?name=Admin&background=3b82f6&color=fff" 
                 alt="Profile" class="w-8 h-8 rounded-full">
            <span class="text-sm font-medium text-gray-700">Admin User</span>
        </div>
    </div>

    <!-- Course Management Section -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-onboarding="course-management">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">Course Management</h2>
        <p class="text-gray-600 mb-4">Manage all your courses from this section</p>
        
        <!-- Use the OnboardingTrigger component for specific elements -->
        <x-onboarding-trigger 
            flow="admin" 
            step-id="create_first_course"
            title="Create Your First Course"
            description="Click here to create and publish your first course listing."
            position="bottom"
            type="tooltip"
            :interactive="true">
            <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                <i class="fas fa-plus mr-2"></i>Create Course
            </button>
        </x-onboarding-trigger>
    </div>

    <!-- User Management Section -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-onboarding="user-management">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">User Management</h2>
        <p class="text-gray-600 mb-4">View and manage all users</p>
        
        <x-onboarding-trigger 
            flow="admin" 
            step-id="manage_users"
            title="Manage Users"
            description="Click here to view and manage all users including customers, vendors, and admins."
            position="right"
            type="coachmark">
            <button class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors">
                <i class="fas fa-user s mr-2"></i>Manage Users
            </button>
        </x-onboarding-trigger>
    </div>

    <!-- Analytics Section -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-onboarding="analytics">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">Analytics Dashboard</h2>
        <p class="text-gray-600 mb-4">Track performance metrics and user engagement</p>
        
        <x-onboarding-trigger 
            flow="admin" 
            step-id="view_analytics"
            title="View Analytics"
            description="Access detailed analytics and performance metrics here."
            position="top"
            type="tooltip">
            <button class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition-colors">
                <i class="fas fa-chart-bar mr-2"></i>View Analytics
            </button>
        </x-onboarding-trigger>
    </div>
</div>

{{-- 3. Include onboarding scripts at the end --}}
<x-onboarding-scripts :auto-start="true" flow="admin" />
@endsection

{{-- 
    USAGE EXAMPLES:
    
    1. Basic Tooltip:
    <x-onboarding-trigger 
        flow="default" 
        step-id="welcome"
        title="Welcome!"
        description="This is a helpful tooltip."
        position="bottom">
        <button>Click me</button>
    </x-onboarding-trigger>
    
    2. Interactive Walkthrough:
    <x-onboarding-trigger 
        flow="admin" 
        step-id="create_course"
        title="Create Course"
        description="Click this button to create a new course."
        position="right"
        type="walkthrough"
        :interactive="true">
        <button>Create Course</button>
    </x-onboarding-trigger>
    
    3. Coachmark (just highlights element):
    <x-onboarding-trigger 
        flow="vendor" 
        step-id="dashboard"
        title="Dashboard"
        description="This is your main dashboard."
        position="center"
        type="coachmark">
        <div>Dashboard content</div>
    </x-onboarding-trigger>
    
    4. Modal (centered popup):
    <x-onboarding-trigger 
        flow="default" 
        step-id="welcome_modal"
        title="Welcome to Keystone!"
        description="Let's take a quick tour to help you get started."
        position="center"
        type="modal">
        <!-- No content needed for modals -->
    </x-onboarding-trigger>
--}}
