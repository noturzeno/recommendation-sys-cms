<!-- Onboarding System Scripts -->
<script src="{{ asset('js/onboarding.js') }}" defer></script>

@if($autoStart)
<script>
document.addEventListener('DOMContentLoaded', async function() {
    // Auto-start onboarding only if user should see it
    if (window.onboardingSystem) {
        try {
            // Check if user should see onboarding (with cache busting)
            const response = await window.onboardingSystem.apiCall('GET', '/should-show?t=' + Date.now());
            
            if (response.shouldShow) {
                await window.onboardingSystem.startFlow('{{ $flow }}');
            }
        } catch (error) {
            // Fallback to localStorage check
            const progress = JSON.parse(localStorage.getItem('onboarding_progress') || '{}');
            const flowName = '{{ $flow }}';
            if (!progress[flowName] || (!progress[flowName].completed && !progress[flowName].dismissed)) {
                await window.onboardingSystem.startFlow(flowName);
            }
        }
    }
});
</script>
@endif

<!-- Onboarding API Configuration -->
<script>
window.OnboardingConfig = {
    apiUrl: '{{ url('/api/onboarding') }}',
    csrfToken: '{{ csrf_token() }}',
    autoStart: {{ $autoStart ? 'true' : 'false' }},
    flow: '{{ $flow }}'
};
</script>
