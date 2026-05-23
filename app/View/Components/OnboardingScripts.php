<?php

namespace App\View\Components;

use Illuminate\View\Component;

class OnboardingScripts extends Component
{
    public $autoStart;

    public $flow;

    /**
     * Create a new component instance.
     */
    public function __construct(bool $autoStart = true, string $flow = 'default')
    {
        $this->autoStart = $autoStart;
        $this->flow = $flow;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render()
    {
        return view('components.onboarding-scripts');
    }
}
