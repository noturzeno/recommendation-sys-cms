@extends('admin.layouts.app')

@section('title', 'System Information')

@section('content')
<div class="min-h-screen bg-[#f6f5f4] py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-[rgba(0,0,0,0.95)] tracking-tight">System Information</h1>
                    <p class="mt-2 text-sm font-medium text-[#615d59]">View system configuration and environment details</p>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="flex items-center space-x-2 text-sm font-medium text-[#a39e98]">
                        <i class="fas fa-clock"></i>
                        <span>Last updated: {{ now()->format('M d, Y H:i:s') }}</span>
                    </div>
                </div>
            </div>
        </div>

        @if(isset($error))
        <!-- Error Message -->
        <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
            <div class="flex items-center">
                <i class="fas fa-exclamation-triangle text-red-500 mr-3"></i>
                <div>
                    <h3 class="text-sm font-medium text-red-800">Error Loading Information</h3>
                    <p class="text-sm text-red-700 mt-1">{{ $error }}</p>
                </div>
            </div>
        </div>
        @endif

        @if(!empty($configData))
        <!-- Main Card with Tabs -->
        <div class="admin-system-card overflow-hidden">
            <!-- Tab Navigation -->
            <div class="border-b border-black/10 bg-[#fafafa]">
                <nav class="flex flex-wrap gap-x-6 gap-y-1 px-6" aria-label="Tabs">
                    @foreach($configData as $sectionName => $sectionData)
                    <button type="button" onclick="switchTab('{{ strtolower(str_replace([' ', '&'], ['-', ''], $sectionName)) }}')" 
                            class="tab-button admin-info-tab {{ $loop->first ? 'is-active' : '' }}"
                            id="tab-{{ strtolower(str_replace([' ', '&'], ['-', ''], $sectionName)) }}">
                        <div class="flex items-center space-x-2">
                            @switch($sectionName)
                                @case('Application')
                                    <i class="fas fa-cog"></i>
                                    @break
                                @case('Database')
                                    <i class="fas fa-database"></i>
                                    @break
                                @case('API Keys & Services')
                                    <i class="fas fa-key"></i>
                                    @break
                                @case('Mail Configuration')
                                    <i class="fas fa-envelope"></i>
                                    @break
                                @case('System')
                                    <i class="fas fa-server"></i>
                                    @break
                                @default
                                    <i class="fas fa-info-circle"></i>
                            @endswitch
                            <span>{{ $sectionName }}</span>
                            <span class="bg-[#f2f9ff] text-[#097fe8] text-xs font-semibold px-2 py-0.5 rounded-full tabular-nums">{{ count($sectionData) }}</span>
                        </div>
                    </button>
                    @endforeach
                </nav>
            </div>

            <!-- Tab Content -->
            <div class="p-6">
                @foreach($configData as $sectionName => $sectionData)
                <div class="tab-content {{ $loop->first ? '' : 'hidden' }}" 
                     id="content-{{ strtolower(str_replace([' ', '&'], ['-', ''], $sectionName)) }}">
                    <!-- Section Header -->
                    <div class="mb-6">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="w-12 h-12 bg-[#f2f9ff] rounded-lg flex items-center justify-center">
                                    @switch($sectionName)
                                        @case('Application')
                                            <i class="fas fa-cog text-primary text-lg"></i>
                                            @break
                                        @case('Database')
                                            <i class="fas fa-database text-primary text-lg"></i>
                                            @break
                                        @case('API Keys & Services')
                                            <i class="fas fa-key text-primary text-lg"></i>
                                            @break
                                        @case('Mail Configuration')
                                            <i class="fas fa-envelope text-primary text-lg"></i>
                                            @break
                                        @case('System')
                                            <i class="fas fa-server text-primary text-lg"></i>
                                            @break
                                        @default
                                            <i class="fas fa-info-circle text-primary text-lg"></i>
                                    @endswitch
                                </div>
                                <div>
                                    <h2 class="text-xl font-semibold text-[rgba(0,0,0,0.95)]">{{ $sectionName }}</h2>
                                    <p class="text-sm font-medium text-[#615d59]">{{ count($sectionData) }} configuration items</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-[#e8f7eb] text-[#1aae39] border border-[#1aae39]/20">
                                    <i class="fas fa-check-circle mr-2"></i>
                                    Active
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Configuration Items Grid -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                        @foreach($sectionData as $key => $value)
                        <div class="bg-[#fafafa] rounded-[8px] p-4 border border-black/10 hover:bg-[#f6f5f4] transition-colors duration-150">
                            <div class="flex items-start justify-between mb-2">
                                <div class="flex items-center space-x-2">
                                    <code class="text-sm font-mono text-[rgba(0,0,0,0.95)] bg-white px-2 py-1 rounded-[4px] border border-black/10">
                                        {{ $key }}
                                    </code>
                                    @if(in_array($key, ['APP_KEY', 'DB_PASSWORD', 'MAIL_PASSWORD', 'SLACK_BOT_TOKEN']) || str_contains($key, 'SECRET') || (str_contains($key, 'KEY') && !in_array($key, ['SLACK_DEFAULT_CHANNEL'])))
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                        <i class="fas fa-lock mr-1"></i>
                                        Sensitive
                                    </span>
                                    @endif
                                </div>
                            </div>
                            <div class="mt-2">
                                @if(is_bool($value))
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $value ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        <i class="fas fa-{{ $value ? 'check' : 'times' }} mr-2"></i>
                                        {{ $value ? 'True' : 'False' }}
                                    </span>
                                @elseif(is_string($value) && str_contains($value, '*'))
                                    <div class="flex items-center space-x-2">
                                        <code class="text-sm font-mono text-[#615d59] bg-[#fffbf0] px-3 py-2 rounded-[4px] border border-black/10 flex-1">
                                            {{ $value }}
                                        </code>
                                        <button type="button" onclick="copyToClipboard('{{ $value }}')" 
                                                class="text-[#a39e98] hover:text-[#615d59] transition-colors p-1 rounded-[4px] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2"
                                                title="Copy to clipboard">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                    </div>
                                @else
                                    <div class="flex items-center space-x-2">
                                        <code class="text-sm font-mono text-[#615d59] bg-white px-3 py-2 rounded-[4px] border border-black/10 flex-1 break-all">
                                            {{ $value }}
                                        </code>
                                        <button type="button" onclick="copyToClipboard('{{ $value }}')" 
                                                class="text-[#a39e98] hover:text-[#615d59] transition-colors p-1 rounded-[4px] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2"
                                                title="Copy to clipboard">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Footer Information -->
        <div class="mt-8 admin-system-card p-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div class="flex flex-wrap items-center gap-x-6 gap-y-2 text-sm font-medium text-[#615d59]">
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-shield-alt text-[#1aae39]"></i>
                        <span>Secure Configuration</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-eye-slash text-[#0075de]"></i>
                        <span>Sensitive Data Masked</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-clock text-[#391c57]"></i>
                        <span>Real-time Data</span>
                    </div>
                </div>
                <div class="text-sm font-medium text-[#a39e98]">
                    <i class="fas fa-info-circle mr-1"></i>
                    This information is read-only and for administrative purposes only
                </div>
            </div>
        </div>
        @else
        <!-- Empty State -->
        <div class="text-center py-12 admin-system-card p-10">
            <div class="w-24 h-24 bg-[#fafafa] border border-black/10 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-info-circle text-4xl text-[#a39e98]"></i>
            </div>
            <h3 class="text-lg font-semibold text-[rgba(0,0,0,0.95)] mb-2">No Configuration Data</h3>
            <p class="text-sm font-medium text-[#615d59]">Unable to load system configuration information.</p>
        </div>
        @endif
    </div>
</div>

<!-- Toast Notification -->
<div id="toast" class="fixed top-4 right-4 z-50 hidden">
    <div class="bg-[#1aae39] text-white px-6 py-3 rounded-[8px] border border-[#1aae39]/90 shadow-[0px_4px_18px_rgba(0,0,0,0.04)] flex items-center space-x-2">
        <i class="fas fa-check-circle"></i>
        <span>Copied to clipboard!</span>
    </div>
</div>

<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        showToast();
    }).catch(function(err) {
        console.error('Could not copy text: ', err);
    });
}

function showToast() {
    const toast = document.getElementById('toast');
    toast.classList.remove('hidden');
    setTimeout(() => {
        toast.classList.add('hidden');
    }, 2000);
}

function switchTab(tabName) {
    // Hide all tab contents
    const allContents = document.querySelectorAll('.tab-content');
    allContents.forEach(content => {
        content.classList.add('hidden');
    });
    
    // Remove active state from all tab buttons
    const allButtons = document.querySelectorAll('.tab-button');
    allButtons.forEach(button => {
        button.classList.remove('is-active');
    });
    
    // Show selected tab content
    const selectedContent = document.getElementById('content-' + tabName);
    if (selectedContent) {
        selectedContent.classList.remove('hidden');
    }
    
    // Add active state to selected tab button
    const selectedButton = document.getElementById('tab-' + tabName);
    if (selectedButton) {
        selectedButton.classList.add('is-active');
    }
}

// Add some interactive features
document.addEventListener('DOMContentLoaded', function() {
    // Add click handlers for sensitive data
    const sensitiveItems = document.querySelectorAll('[data-sensitive]');
    sensitiveItems.forEach(item => {
        item.addEventListener('click', function() {
            this.classList.toggle('bg-yellow-100');
        });
    });
    
});
</script>

<style>
/* Custom scrollbar for code blocks */
code {
    font-family: 'Monaco', 'Menlo', 'Ubuntu Mono', monospace;
}

/* Smooth transitions */
.transition-colors {
    transition: color 0.15s ease-in-out, background-color 0.15s ease-in-out;
}

/* Responsive design */
@media (max-width: 640px) {
    .max-w-7xl {
        padding-left: 1rem;
        padding-right: 1rem;
    }
}
</style>
@endsection
