<?php

namespace App\Http\Controllers;

use App\Services\OnboardingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OnboardingController extends Controller
{
    protected $onboardingService;

    public function __construct(OnboardingService $onboardingService)
    {
        $this->onboardingService = $onboardingService;
    }

    /**
     * Get user's onboarding progress
     */
    public function getProgress(Request $request, string $flow = 'default'): JsonResponse
    {
        $progress = $this->onboardingService->getProgress($flow);

        return response()->json([
            'success' => true,
            'data' => $progress,
        ]);
    }

    /**
     * Get all user's onboarding progress (for profile page)
     */
    public function getAllProgress(Request $request): JsonResponse
    {
        $user = auth()->user();
        $progress = DB::table('user_onboarding_progress')
            ->where('customer_id', $user->id)
            ->get()
            ->mapWithKeys(function ($record) {
                $data = json_decode($record->progress_data, true);

                return [$record->flow_name => $data];
            });

        return response()->json([
            'success' => true,
            'data' => [
                'flows' => $progress->toArray(),
                'customer_id' => $user->id,
            ],
        ]);
    }

    /**
     * Complete a step
     */
    public function completeStep(Request $request): JsonResponse
    {
        $request->validate([
            'flow' => 'required|string',
            'stepId' => 'required|string',
        ]);

        $completed = $this->onboardingService->completeStep(
            $request->stepId,
            $request->flow
        );

        return response()->json([
            'success' => $completed,
            'message' => $completed ? 'Step completed successfully' : 'Failed to complete step',
        ]);
    }

    /**
     * Complete entire flow
     */
    public function completeFlow(Request $request): JsonResponse
    {
        $request->validate([
            'flow' => 'required|string',
        ]);

        $completed = $this->onboardingService->completeFlow($request->flow);

        return response()->json([
            'success' => $completed,
            'message' => $completed ? 'Flow completed successfully' : 'Failed to complete flow',
        ]);
    }

    /**
     * Dismiss flow
     */
    public function dismissFlow(Request $request): JsonResponse
    {
        $request->validate([
            'flow' => 'required|string',
        ]);

        $dismissed = $this->onboardingService->dismissFlow($request->flow);

        return response()->json([
            'success' => $dismissed,
            'message' => $dismissed ? 'Flow dismissed successfully' : 'Failed to dismiss flow',
        ]);
    }

    /**
     * Start a flow
     */
    public function startFlow(Request $request, string $flow = 'default'): JsonResponse
    {
        $started = $this->onboardingService->startFlow($flow);

        return response()->json([
            'success' => $started,
            'message' => $started ? 'Flow started successfully' : 'Failed to start flow',
        ]);
    }

    /**
     * Get flow configuration
     */
    public function getFlow(Request $request, string $flow = 'default'): JsonResponse
    {
        $flowConfig = $this->onboardingService->getFlowConfig($flow);

        return response()->json([
            'success' => true,
            'data' => $flowConfig,
        ]);
    }

    /**
     * Check if user should see onboarding
     */
    public function shouldShow(Request $request): JsonResponse
    {
        \Log::info('Should show onboarding request', [
            'customer_id' => auth()->user()->id,
            'request' => $request->all(),
        ]);

        // First check if user has completed or dismissed any onboarding
        if ($this->onboardingService->hasCompletedOrDismissedAnyOnboarding()) {
            \Log::info('User has completed or dismissed any onboarding', [
                'customer_id' => auth()->user()->id,
            ]);

            return response()->json([
                'success' => true,
                'shouldShow' => false,
                'flow' => null,
                'reason' => 'User has already completed or dismissed onboarding',
            ]);
        }

        // Check if user has any onboarding progress at all
        if ($this->onboardingService->hasAnyOnboardingProgress()) {
            $actualFlow = $this->onboardingService->getActualFlowName();
            if ($actualFlow) {
                // Map flow names for compatibility
                $flowMapping = [
                    'admin' => 'Admin Onboarding',
                    'Admin Onboarding' => 'admin',
                    'default' => 'Default Onboarding',
                    'Default Onboarding' => 'default',
                ];

                $mappedFlow = $flowMapping[$actualFlow] ?? $actualFlow;

                // Check if the actual flow is completed or dismissed
                if ($this->onboardingService->isFlowCompleted($actualFlow)) {
                    return response()->json([
                        'success' => true,
                        'shouldShow' => false,
                        'flow' => $mappedFlow,
                        'reason' => 'User has completed the '.$actualFlow.' flow',
                    ]);
                }

                $progress = $this->onboardingService->getProgress($actualFlow);
                if ($progress['dismissed'] ?? false) {
                    return response()->json([
                        'success' => true,
                        'shouldShow' => false,
                        'flow' => $mappedFlow,
                        'reason' => 'User has dismissed the '.$actualFlow.' flow',
                    ]);
                }
            }
        }

        $actualFlow = $this->onboardingService->getActualFlowName();
        $progress = $actualFlow ? $this->onboardingService->getProgress($actualFlow) : [];

        \Log::info('Should show onboarding', [
            'customer_id' => auth()->user()->id,
            'flow' => $actualFlow,
            'progress' => $progress,
        ]);

        $flows = $this->onboardingService->getAvailableFlows();
        $shouldShow = false;
        $flow = null;

        foreach ($flows as $flowName) {
            if ($this->onboardingService->shouldShowOnboarding($flowName)) {
                $shouldShow = true;
                $flow = $flowName;
                break;
            }
        }

        return response()->json([
            'success' => true,
            'shouldShow' => $shouldShow,
            'flow' => $flow,
            'reason' => $shouldShow ? 'User needs onboarding' : 'No onboarding needed',
        ]);
    }

    /**
     * Reset user's onboarding progress
     */
    public function resetFlow(Request $request): JsonResponse
    {
        $request->validate([
            'flow' => 'required|string',
        ]);

        $reset = $this->onboardingService->resetFlow($request->flow);

        return response()->json([
            'success' => $reset,
            'message' => $reset ? 'Flow reset successfully' : 'Failed to reset flow',
        ]);
    }

    /**
     * Reset all user's onboarding progress
     */
    public function resetAll(Request $request): JsonResponse
    {
        $user = auth()->user();

        $deleted = DB::table('user_onboarding_progress')
            ->where('customer_id', $user->id)
            ->delete();

        return response()->json([
            'success' => true,
            'message' => 'All onboarding progress reset successfully',
            'deleted_count' => $deleted,
        ]);
    }

    /**
     * Admin: Show onboarding management dashboard
     */
    public function index()
    {
        return view('admin.onboarding.index');
    }

    /**
     * Admin: Get all flows
     */
    public function flows(): JsonResponse
    {
        $flows = $this->onboardingService->getAvailableFlows();
        $flowData = [];

        foreach ($flows as $flow) {
            $flowData[] = $this->onboardingService->getFlowConfig($flow);
        }

        return response()->json([
            'success' => true,
            'data' => $flowData,
        ]);
    }

    /**
     * Admin: Get user progress data
     */
    public function users(): JsonResponse
    {
        $users = DB::table('user_onboarding_progress')
            ->join('customers', 'user_onboarding_progress.customer_id', '=', 'customers.id')
            ->select(
                'customers.id as customer_id',
                'customers.name',
                'customers.email',
                'user_onboarding_progress.flow_name',
                'user_onboarding_progress.progress_data',
                'user_onboarding_progress.updated_at'
            )
            ->get()
            ->map(function ($row) {
                $progress = json_decode($row->progress_data, true);
                $flowConfig = $this->onboardingService->getFlowConfig($row->flow_name);
                $completedSteps = count($progress['completed_steps'] ?? []);
                $totalSteps = count($flowConfig['steps'] ?? []);

                return [
                    'customer_id' => $row->customer_id,
                    'name' => $row->name,
                    'email' => $row->email,
                    'flow_name' => $row->flow_name,
                    'progress_percentage' => $totalSteps > 0 ? round(($completedSteps / $totalSteps) * 100) : 0,
                    'status' => $completedSteps >= $totalSteps ? 'completed' : ($completedSteps > 0 ? 'in_progress' : 'not_started'),
                    'updated_at' => $row->updated_at,
                ];
            });

        return response()->json([
            'success' => true,
            'users' => $users,
        ]);
    }

    /**
     * Admin: Reset flow for all users
     */
    public function resetAllUsers(Request $request, string $flow): JsonResponse
    {
        $deleted = DB::table('user_onboarding_progress')
            ->where('flow_name', $flow)
            ->delete();

        return response()->json([
            'success' => true,
            'message' => "Reset {$flow} flow for all users",
            'deleted_count' => $deleted,
        ]);
    }
}
