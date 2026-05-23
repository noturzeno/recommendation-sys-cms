<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Admin\AdminCreateUserRequest;
use App\Services\Admin\AdminService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    protected AdminService $adminService;

    /**
     * Inject AdminService through constructor
     */
    public function __construct(AdminService $adminService)
    {
        $this->adminService = $adminService;
    }

    /**
     * Dashboard - aggregates data from multiple services
     */
    public function dashboard(): JsonResponse
    {
        try {
            $data = $this->adminService->getDashboardData();

            return response()->json(['success' => true, 'data' => $data]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * User Management Methods
     */
    public function getUsers(Request $request): JsonResponse
    {
        try {
            $filters = $request->only(['search', 'role', 'status']);
            $users = $this->adminService->getUsers($filters, $request->get('per_page', 15));

            return response()->json(['success' => true, 'data' => $users]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function createUser(AdminCreateUserRequest $request): JsonResponse
    {
        try {
            $user = $this->adminService->createUser($request->validated());

            return response()->json(['success' => true, 'data' => $user], 201);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Content Management Methods
     */
    public function getBlogPosts(Request $request): JsonResponse
    {
        try {
            $filters = $request->only(['search', 'status', 'author_id']);
            $posts = $this->adminService->getBlogPosts($filters, $request->get('per_page', 15));

            return response()->json(['success' => true, 'data' => $posts]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

}
