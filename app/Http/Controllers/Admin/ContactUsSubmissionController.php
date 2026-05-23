<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactUsSubmission;
use App\Services\Admin\ContactUsSubmissionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactUsSubmissionController extends Controller
{
    public function __construct(
        protected ContactUsSubmissionService $contactUsSubmissionService
    ) {}

    public function index(Request $request): View
    {
        $filters = [
            'search' => $request->get('search'),
            'status' => $request->get('status'),
        ];
        $submissions = $this->contactUsSubmissionService->getAllSubmissions($filters, (int) $request->get('per_page', 15));
        $stats = $this->contactUsSubmissionService->getSubmissionStatistics();

        return view('admin.contact-submissions.index', compact('submissions', 'stats'));
    }

    public function show(ContactUsSubmission $submission): View
    {
        $submission->load([]);

        return view('admin.contact-submissions.show', compact('submission'));
    }

    public function markAsRead(ContactUsSubmission $submission): RedirectResponse
    {
        $this->contactUsSubmissionService->markAsRead($submission->id);

        return redirect()->back()->with('success', 'Marked as read.');
    }

    public function markAsUnread(ContactUsSubmission $submission): RedirectResponse
    {
        $submission->update(['status' => 'unread']);

        return redirect()->back()->with('success', 'Marked as unread.');
    }

    public function destroy(ContactUsSubmission $submission): RedirectResponse
    {
        $this->contactUsSubmissionService->deleteSubmission($submission->id);

        return redirect()->route('admin.content.contact-submissions.index')->with('success', 'Submission deleted.');
    }

    public function bulkMarkAsRead(Request $request): RedirectResponse
    {
        $ids = (array) $request->input('ids', []);
        foreach ($ids as $id) {
            try {
                $this->contactUsSubmissionService->markAsRead((int) $id);
            } catch (\Throwable) {
                //
            }
        }

        return redirect()->back()->with('success', 'Marked as read.');
    }

    public function bulkDelete(Request $request): RedirectResponse
    {
        $ids = (array) $request->input('ids', []);
        foreach ($ids as $id) {
            try {
                $this->contactUsSubmissionService->deleteSubmission((int) $id);
            } catch (\Throwable) {
                //
            }
        }

        return redirect()->back()->with('success', 'Deleted.');
    }
}
