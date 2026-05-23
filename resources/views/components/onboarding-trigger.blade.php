@if($shouldShow)
<div 
    class="onboarding-trigger"
    data-onboarding-flow="{{ $flow }}"
    data-onboarding-step="{{ $stepId }}"
    data-onboarding-title="{{ $title }}"
    data-onboarding-description="{{ $description }}"
    data-onboarding-position="{{ $position }}"
    data-onboarding-type="{{ $type }}"
    data-onboarding-interactive="{{ $interactive ? 'true' : 'false' }}"
>
    {{ $slot }}
</div>
@else
{{ $slot }}
@endif
