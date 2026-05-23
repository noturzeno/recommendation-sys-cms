<?php

namespace App\Services\Admin;

use App\Models\ContactUsSubmission;
use App\Repositories\Admin\ContactUsSubmissionRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Validation\ValidationException;

/**
 * ContactUsSubmissionService contains business logic for contact submission management
 * This service handles contact form submissions with validation and business rules
 * It uses ContactUsSubmissionRepository for data operations
 */
class ContactUsSubmissionService
{
    protected ContactUsSubmissionRepository $contactUsSubmissionRepository;

    public function __construct(ContactUsSubmissionRepository $contactUsSubmissionRepository)
    {
        $this->contactUsSubmissionRepository = $contactUsSubmissionRepository;
    }

    /**
     * Get all submissions with filtering and pagination
     */
    public function getAllSubmissions(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->contactUsSubmissionRepository->getAll($filters, $perPage);
    }

    /**
     * Get submission by ID
     */
    public function getSubmissionById(int $id): ContactUsSubmission
    {
        $submission = $this->contactUsSubmissionRepository->findById($id);

        if (! $submission) {
            throw new \Exception('Contact submission not found');
        }

        return $submission;
    }

    /**
     * Create a new submission
     */
    public function createSubmission(array $data): ContactUsSubmission
    {
        // Validate and sanitize data
        $this->validateSubmissionData($data);

        $submission = new ContactUsSubmission;
        $submission->fill($data);
        $submission->status = 'unread'; // Set default status
        $submission->save();

        return $submission;
    }

    /**
     * Update submission
     */
    public function updateSubmission(int $id, array $data): ContactUsSubmission
    {
        $submission = $this->getSubmissionById($id);

        // Only allow updating certain fields
        $allowedFields = ['status', 'admin_notes', 'response'];
        $updateData = array_intersect_key($data, array_flip($allowedFields));

        $submission->update($updateData);

        return $submission;
    }

    /**
     * Delete submission
     */
    public function deleteSubmission(int $id): bool
    {
        $submission = $this->getSubmissionById($id);

        return $this->contactUsSubmissionRepository->delete($id);
    }

    /**
     * Mark submission as read
     */
    public function markAsRead(int $id): ContactUsSubmission
    {
        $submission = $this->getSubmissionById($id);

        $this->contactUsSubmissionRepository->updateStatus($id, 'read');

        return $submission->fresh();
    }

    /**
     * Reply to submission
     */
    public function replyToSubmission(int $id, string $response): ContactUsSubmission
    {
        $submission = $this->getSubmissionById($id);

        // Update submission with response and mark as replied
        $submission->update([
            'response' => $response,
            'status' => 'replied',
            'replied_at' => now(),
        ]);

        // Here you could add email notification logic
        // $this->sendReplyEmail($submission);

        return $submission;
    }

    /**
     * Get submission statistics
     */
    public function getSubmissionStatistics(): array
    {
        $total = ContactUsSubmission::count();
        $unread = $this->contactUsSubmissionRepository->getUnreadCount();
        $read = ContactUsSubmission::where('status', 'read')->count();
        $replied = ContactUsSubmission::where('status', 'replied')->count();

        return [
            'total' => $total,
            'unread' => $unread,
            'read' => $read,
            'replied' => $replied,
        ];
    }

    /**
     * Get available statuses
     */
    public function getStatuses(): array
    {
        return [
            'unread' => 'Unread',
            'read' => 'Read',
            'replied' => 'Replied',
        ];
    }

    /**
     * Validate submission data
     */
    private function validateSubmissionData(array $data): void
    {
        // Additional business validation beyond form request
        if (isset($data['email'])) {
            // Check for spam patterns or blocked domains
            $this->validateEmailDomain($data['email']);
        }

        if (isset($data['message'])) {
            // Check for spam content
            $this->validateMessageContent($data['message']);
        }
    }

    /**
     * Validate email domain
     */
    private function validateEmailDomain(string $email): void
    {
        $blockedDomains = ['tempmail.com', 'guerrillamail.com']; // Add more as needed
        $domain = substr(strrchr($email, '@'), 1);

        if (in_array($domain, $blockedDomains)) {
            throw new ValidationException('Email domain is not allowed');
        }
    }

    /**
     * Validate message content
     */
    private function validateMessageContent(string $message): void
    {
        $spamKeywords = ['viagra', 'casino', 'lottery']; // Add more as needed
        $lowerMessage = strtolower($message);

        foreach ($spamKeywords as $keyword) {
            if (strpos($lowerMessage, $keyword) !== false) {
                throw new ValidationException('Message content is not allowed');
            }
        }
    }
}
