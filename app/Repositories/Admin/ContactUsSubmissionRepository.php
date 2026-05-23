<?php

namespace App\Repositories\Admin;

use App\Models\ContactUsSubmission;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * ContactUsSubmissionRepository handles all database operations for ContactUsSubmission model
 * This repository is part of the Content Management system
 */
class ContactUsSubmissionRepository
{
    protected ContactUsSubmission $model;

    public function __construct(ContactUsSubmission $model)
    {
        $this->model = $model;
    }

    /**
     * Get all contact submissions with filtering
     */
    public function getAll(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->newQuery();

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('name', 'like', '%'.$filters['search'].'%')
                    ->orWhere('email', 'like', '%'.$filters['search'].'%')
                    ->orWhere('subject', 'like', '%'.$filters['search'].'%');
            });
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    /**
     * Find contact submission by ID
     */
    public function findById(int $id): ?ContactUsSubmission
    {
        return $this->model->find($id);
    }

    /**
     * Update contact submission status
     */
    public function updateStatus(int $id, string $status): bool
    {
        return $this->model->where('id', $id)->update(['status' => $status]);
    }

    /**
     * Delete contact submission
     */
    public function delete(int $id): bool
    {
        return $this->model->destroy($id);
    }

    /**
     * Get count of unread contact submissions
     */
    public function getUnreadCount(): int
    {
        return $this->model->where('status', 'unread')->count();
    }
}
