<?php

namespace App\Services\Admin;

use App\Models\BlogPost;
use App\Models\ContactUsSubmission;
use App\Models\Popup;
use App\Repositories\Admin\BlogPostRepository;
use App\Repositories\Admin\ContactUsSubmissionRepository;
use App\Repositories\Admin\PopupRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * ContentService contains business logic for content management
 * This service handles blog posts, popups, and contact submissions
 * It uses multiple repositories for data operations and implements business rules
 */
class ContentService
{
    protected BlogPostRepository $blogPostRepository;

    protected PopupRepository $popupRepository;

    protected ContactUsSubmissionRepository $contactRepository;

    public function __construct(
        BlogPostRepository $blogPostRepository,
        PopupRepository $popupRepository,
        ContactUsSubmissionRepository $contactRepository
    ) {
        $this->blogPostRepository = $blogPostRepository;
        $this->popupRepository = $popupRepository;
        $this->contactRepository = $contactRepository;
    }

    // Blog Post Methods
    public function getBlogPosts(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->blogPostRepository->getAll($filters, $perPage);
    }

    public function getBlogPostById(int $id): ?BlogPost
    {
        return $this->blogPostRepository->findById($id);
    }

    public function createBlogPost(array $data): BlogPost
    {
        // Business logic: Generate slug from title
        if (isset($data['title']) && ! isset($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        // Business logic: Set author to current admin
        $data['author_id'] = Auth::user()->id;

        // Business logic: Set default status
        $data['status'] = $data['status'] ?? 'draft';

        return $this->blogPostRepository->create($data);
    }

    public function updateBlogPost(int $id, array $data): bool
    {
        // Business logic: Update slug if title changed
        if (isset($data['title'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        return $this->blogPostRepository->update($id, $data);
    }

    public function deleteBlogPost(int $id): bool
    {
        return $this->blogPostRepository->delete($id);
    }

    public function publishBlogPost(int $id): bool
    {
        $post = $this->blogPostRepository->findById($id);

        if (! $post) {
            throw new ValidationException('Blog post not found');
        }

        // Business logic: Validate post is ready for publishing
        if (empty($post->title) || empty($post->content)) {
            throw new ValidationException('Blog post must have title and content to be published');
        }

        return $this->blogPostRepository->update($id, [
            'status' => 'published',
            'published_at' => now(),
        ]);
    }

    // Popup Methods
    public function getPopups(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->popupRepository->getAll($filters, $perPage);
    }

    public function getPopupById(int $id): ?Popup
    {
        return $this->popupRepository->findById($id);
    }

    public function createPopup(array $data): Popup
    {
        // Business logic: Set default status
        $data['is_active'] = $data['is_active'] ?? false;

        // Business logic: Set created_by to current admin
        $data['created_by'] = Auth::user()->id;

        return $this->popupRepository->create($data);
    }

    public function updatePopup(int $id, array $data): bool
    {
        return $this->popupRepository->update($id, $data);
    }

    public function deletePopup(int $id): bool
    {
        return $this->popupRepository->delete($id);
    }

    public function getActivePopups(): Collection
    {
        return $this->popupRepository->getActive();
    }

    // Contact Submission Methods
    public function getContactSubmissions(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->contactRepository->getAll($filters, $perPage);
    }

    public function getContactSubmissionById(int $id): ?ContactUsSubmission
    {
        return $this->contactRepository->findById($id);
    }

    public function markContactAsRead(int $id): bool
    {
        return $this->contactRepository->updateStatus($id, 'read');
    }

    public function markContactAsReplied(int $id): bool
    {
        return $this->contactRepository->updateStatus($id, 'replied');
    }

    public function deleteContactSubmission(int $id): bool
    {
        return $this->contactRepository->delete($id);
    }

    public function getUnreadContactCount(): int
    {
        return $this->contactRepository->getUnreadCount();
    }

    /**
     * Get content statistics for dashboard
     */
    public function getContentStatistics(): array
    {
        return [
            'blog_posts' => $this->blogPostRepository->getStatistics(),
            'unread_contacts' => $this->getUnreadContactCount(),
            'active_popups' => $this->popupRepository->getActive()->count(),
        ];
    }
}
