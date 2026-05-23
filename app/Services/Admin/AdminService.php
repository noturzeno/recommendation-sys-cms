<?php

namespace App\Services\Admin;

/**
 * AdminService acts as a facade for all admin-related services.
 */
class AdminService
{
    protected UserService $userService;

    protected ContentService $contentService;

    protected InteractionService $interactionService;

    public function __construct(
        UserService $userService,
        ContentService $contentService,
        InteractionService $interactionService
    ) {
        $this->userService = $userService;
        $this->contentService = $contentService;
        $this->interactionService = $interactionService;
    }

    // User Management Delegation
    public function getUsers(array $filters = [], int $perPage = 15)
    {
        return $this->userService->getUsers($filters, $perPage);
    }

    public function getUserById(int $id)
    {
        return $this->userService->getUserById($id);
    }

    public function createUser(array $data)
    {
        return $this->userService->createUser($data);
    }

    public function updateUser(int $id, array $data)
    {
        return $this->userService->updateUser($id, $data);
    }

    public function deleteUser(int $id)
    {
        return $this->userService->deleteUser($id);
    }

    // Content Management Delegation
    public function getBlogPosts(array $filters = [], int $perPage = 15)
    {
        return $this->contentService->getBlogPosts($filters, $perPage);
    }

    public function createBlogPost(array $data)
    {
        return $this->contentService->createBlogPost($data);
    }

    public function getPopups(int $perPage = 15)
    {
        return $this->contentService->getPopups([], $perPage);
    }

    public function getContactSubmissions(array $filters = [], int $perPage = 15)
    {
        return $this->contentService->getContactSubmissions($filters, $perPage);
    }

    // Dashboard Data Aggregation
    public function getDashboardData(): array
    {
        return [
            'booking_statistics' => $this->interactionService->getBookingStatistics(),
            'pending_reviews' => $this->interactionService->getPendingReviewsCount(),
            'unread_contacts' => $this->contentService->getUnreadContactCount(),
        ];
    }
}
