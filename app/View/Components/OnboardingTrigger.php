<?php

namespace App\View\Components;

use App\Services\OnboardingService;
use Illuminate\View\Component;

class OnboardingTrigger extends Component
{
    public $flow;

    public $stepId;

    public $title;

    public $description;

    public $position;

    public $type;

    public $interactive;

    public $shouldShow;

    /**
     * Create a new component instance.
     */
    public function __construct(
        string $flow = 'default',
        ?string $stepId = null,
        ?string $title = null,
        ?string $description = null,
        string $position = 'bottom',
        string $type = 'tooltip',
        bool $interactive = false
    ) {
        $this->flow = $flow;
        $this->stepId = $stepId;
        $this->title = $title;
        $this->description = $description;
        $this->position = $position;
        $this->type = $type;
        $this->interactive = $interactive;

        // Check if this step should be shown
        $onboardingService = new OnboardingService;
        $this->shouldShow = $onboardingService->shouldShowOnboarding($flow);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render()
    {
        return view('components.onboarding-trigger');
    }
}
