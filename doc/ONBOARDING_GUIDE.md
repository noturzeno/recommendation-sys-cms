# In-App Guidance System Documentation

## Overview

The In-App Guidance System provides interactive walkthroughs, coachmarks, and contextual tooltips to help new users learn your platform. It includes three main UI components:

1. **Interactive Walkthroughs** - Step-by-step guides that force users to perform tasks
2. **Coachmarks/Hotspots** - Visual highlights that point to specific elements
3. **Contextual Tooltips** - Pop-up bubbles with relevant information

## Features

- ✅ **Multiple Flow Types**: Default, Admin, Vendor, and custom flows
- ✅ **Progress Tracking**: User progress is saved and can be resumed
- ✅ **Responsive Design**: Works on desktop and mobile devices
- ✅ **Accessibility**: Supports keyboard navigation and screen readers
- ✅ **Admin Management**: Complete admin interface for managing flows
- ✅ **Tailwind Integration**: Styled with Tailwind CSS
- ✅ **Laravel Integration**: Built as Laravel service and components

## Installation

### 1. Run Migration

```bash
php artisan migrate
```

### 2. Include Scripts in Layout

Add to your main layout file (e.g., `resources/views/layouts/app.blade.php`):

```html
<!-- Include onboarding CSS -->
<link rel="stylesheet" href="{{ asset('css/onboarding.css') }}">

<!-- Include onboarding scripts -->
<script src="{{ asset('js/onboarding.js') }}" defer></script>
```

### 3. Add Routes

The routes are already included in `routes/onboarding.php` and loaded in `routes/web.php`.

## Usage

### Basic Integration

#### 1. Using Blade Components

```blade
<!-- Simple tooltip -->
<x-onboarding-trigger 
    flow="default" 
    step-id="welcome"
    title="Welcome!"
    description="This is a helpful tooltip."
    position="bottom">
    <button>Click me</button>
</x-onboarding-trigger>

<!-- Interactive walkthrough -->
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
```

#### 2. Using Data Attributes

```html
<!-- Add data-onboarding attributes to existing elements -->
<div class="dashboard-header" data-onboarding="dashboard-overview">
    <h1>Dashboard</h1>
</div>

<button data-onboarding="create-course" class="btn btn-primary">
    Create Course
</button>
```

#### 3. Auto-start Onboarding

```blade
<!-- Include at the end of your layout -->
<x-onboarding-scripts :auto-start="true" flow="admin" />
```

### JavaScript API

#### Start a Flow

```javascript
// Start a specific flow
await window.onboardingSystem.startFlow('admin');

// Start with options
await window.onboardingSystem.startFlow('default', {
    theme: 'dark',
    animation: false
});
```

#### Complete Steps Programmatically

```javascript
// Complete current step
await window.onboardingSystem.completeStep();

// Skip current step
window.onboardingSystem.skipStep();

// Skip entire flow
await window.onboardingSystem.skipFlow();
```

#### Event Listeners

```javascript
// Listen for onboarding events
document.addEventListener('onboarding:flowCompleted', (event) => {
    console.log('Flow completed:', event.detail.flow);
});

document.addEventListener('onboarding:stepCompleted', (event) => {
    console.log('Step completed:', event.detail.step);
});
```

### PHP Service API

#### Check User Progress

```php
use App\Services\OnboardingService;

$onboarding = new OnboardingService();

// Check if user should see onboarding
if ($onboarding->shouldShowOnboarding('admin')) {
    // Show onboarding
}

// Get user's progress
$progress = $onboarding->getProgress('admin');

// Check if step is completed
if ($onboarding->isStepCompleted('welcome', 'admin')) {
    // Step is completed
}
```

#### Complete Steps

```php
// Complete a step
$onboarding->completeStep('welcome', 'admin');

// Start a flow
$onboarding->startFlow('admin');

// Reset user's progress
$onboarding->resetFlow('admin');
```

## Configuration

### Flow Configuration

Flows are configured in `OnboardingService::getFlowConfig()`. Each flow has:

```php
[
    'version' => '1.0',
    'name' => 'Flow Name',
    'steps' => [
        [
            'id' => 'step_id',
            'title' => 'Step Title',
            'description' => 'Step description',
            'type' => 'tooltip|modal|coachmark|walkthrough',
            'target' => '.css-selector', // For tooltips/coachmarks
            'position' => 'top|bottom|left|right|center',
            'interactive' => true // For walkthroughs
        ]
    ]
]
```

### Step Types

1. **Modal**: Centered popup dialog
2. **Tooltip**: Small popup near target element
3. **Coachmark**: Visual highlight without popup
4. **Walkthrough**: Interactive step requiring user action

### Positions

- `top`: Above the target element
- `bottom`: Below the target element
- `left`: To the left of the target element
- `right`: To the right of the target element
- `center`: Centered on screen (for modals)

## Admin Interface

Access the admin interface at `/admin/onboarding` to:

- View all onboarding flows
- See user progress statistics
- Test flows
- Reset flows for all users
- Manage individual user progress

## Customization

### CSS Customization

Override styles in your main CSS file:

```css
/* Custom tooltip colors */
.onboarding-tooltip-content {
    background: #your-color;
    border: 2px solid #your-accent-color;
}

/* Custom button styles */
.onboarding-btn-primary {
    background: #your-primary-color;
}
```

### JavaScript Customization

Extend the OnboardingSystem class:

```javascript
class CustomOnboardingSystem extends OnboardingSystem {
    constructor(options = {}) {
        super({
            theme: 'custom',
            ...options
        });
    }
    
    // Override methods as needed
    showTooltip() {
        // Custom tooltip implementation
        super.showTooltip();
    }
}
```

## Best Practices

### 1. Keep Steps Short and Focused

```php
// Good: Short, focused step
[
    'id' => 'create_course',
    'title' => 'Create Course',
    'description' => 'Click the "Create Course" button to add your first course.',
    'type' => 'tooltip',
    'target' => '.create-course-btn'
]

// Bad: Too much information
[
    'id' => 'create_course',
    'title' => 'Create Course',
    'description' => 'This is where you can create courses. You need to fill out all the required fields including title, description, price, duration, location, timeslots, and upload images. Make sure to set the correct category and tags...',
    'type' => 'tooltip',
    'target' => '.create-course-btn'
]
```

### 2. Use Appropriate Step Types

- **Modal**: For important announcements or welcome messages
- **Tooltip**: For explaining specific UI elements
- **Coachmark**: For highlighting areas without explanation
- **Walkthrough**: For interactive tasks that require user action

### 3. Test on Different Screen Sizes

The system is responsive, but test your flows on:
- Desktop (1920x1080)
- Tablet (768x1024)
- Mobile (375x667)

### 4. Provide Skip Options

Always allow users to skip onboarding:

```blade
<!-- Skip button is automatically included -->
<x-onboarding-trigger flow="admin" step-id="welcome">
    <!-- Your content -->
</x-onboarding-trigger>
```

### 5. Use Progressive Disclosure

Start with basic concepts and build up:

```php
// Flow progression
1. Welcome message (modal)
2. Dashboard overview (tooltip)
3. Navigation explanation (tooltip)
4. First action (walkthrough)
5. Advanced features (tooltips)
```

## Troubleshooting

### Common Issues

1. **Onboarding not showing**
   - Check if user has completed the flow
   - Verify the flow configuration
   - Check browser console for JavaScript errors

2. **Elements not highlighting**
   - Ensure CSS selectors are correct
   - Check if elements exist in the DOM
   - Verify z-index conflicts

3. **Mobile issues**
   - Test on actual devices, not just browser dev tools
   - Check viewport meta tag
   - Verify touch event handling

### Debug Mode

Enable debug mode in JavaScript:

```javascript
window.onboardingSystem.options.debug = true;
```

This will log detailed information to the console.

## API Reference

### OnboardingService Methods

- `getProgress(string $flow): array`
- `completeStep(string $stepId, string $flow): bool`
- `isStepCompleted(string $stepId, string $flow): bool`
- `isFlowCompleted(string $flow): bool`
- `getNextStep(string $flow): ?array`
- `startFlow(string $flow): bool`
- `resetFlow(string $flow): bool`
- `shouldShowOnboarding(string $flow): bool`
- `dismissFlow(string $flow): bool`

### JavaScript Methods

- `startFlow(flowName, options): Promise<boolean>`
- `showStep(stepIndex): Promise<boolean>`
- `completeStep(): Promise<boolean>`
- `skipStep(): void`
- `skipFlow(): Promise<boolean>`
- `hideCurrentStep(): void`

### Events

- `onboarding:flowStarted`
- `onboarding:stepCompleted`
- `onboarding:flowCompleted`
- `onboarding:flowSkipped`

## Support

For issues or questions:

1. Check the browser console for errors
2. Verify your configuration matches the examples
3. Test with a fresh user account
4. Check the admin interface for user progress

## License

This onboarding system is part of the Keystone platform and follows the same license terms.
