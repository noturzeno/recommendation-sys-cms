<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LegalDocumentStoreRequest;
use App\Http\Requests\Admin\LegalDocumentUpdateRequest;
use App\Models\LegalDocument;
use App\Services\Admin\LegalDocumentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LegalDocumentController extends Controller
{
    protected LegalDocumentService $legalDocumentService;

    public function __construct(LegalDocumentService $legalDocumentService)
    {
        $this->legalDocumentService = $legalDocumentService;
    }

    /**
     * Display a listing of legal documents.
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax() && $request->has('draw')) {
            $order = $request->input('order.0', []);
            $payload = $this->legalDocumentService->getForDataTables([
                'start' => (int) $request->input('start', 0),
                'length' => max(1, (int) $request->input('length', 10)),
                'search' => (string) $request->input('search.value', ''),
                'type' => $request->input('type'),
                'is_active' => $request->input('is_active'),
                'order_column' => (int) ($order['column'] ?? 0),
                'order_dir' => (string) ($order['dir'] ?? 'desc'),
            ], $request);

            return response()->json(array_merge([
                'draw' => (int) $request->input('draw'),
            ], $payload));
        }

        return view('admin.legal-document.index', [
            'formData' => $this->legalDocumentService->getFormData(),
        ]);
    }

    /**
     * Show the form for creating a new legal document
     */
    public function create(Request $request): View|JsonResponse
    {
        $formData = $this->legalDocumentService->getFormData();

        if ($request->wantsJson()) {
            return response()->json($formData);
        }

        return view('admin.legal-document.create', [
            'formData' => $formData,
        ]);
    }

    /**
     * Store a newly created legal document in the database
     */
    public function store(LegalDocumentStoreRequest $request): RedirectResponse|JsonResponse
    {
        try {
            $document = $this->legalDocumentService->createLegalDocument($request->validated(), $request);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'message' => 'Legal document created successfully',
                    'document' => $document,
                ], 201);
            }

            return redirect()
                ->route('admin.content.legal-documents.edit', $document->id)
                ->with('success', 'Legal document created successfully.');
        } catch (ValidationException $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'message' => 'Validation failed',
                    'errors' => $e->errors(),
                ], 422);
            }

            return back()
                ->withInput()
                ->withErrors($e->errors());
        } catch (\Throwable $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'message' => 'Failed to create legal document',
                ], 500);
            }

            return back()
                ->withInput()
                ->with('error', 'Failed to create legal document.');
        }
    }

    /**
     * Display the specified legal document.
     */
    public function show(int $id, Request $request): JsonResponse
    {
        $document = $this->legalDocumentService->getLegalDocumentById($id, $request);

        if (! $document) {
            return response()->json([
                'message' => 'Legal document not found',
            ], 404);
        }

        $response = response()->json($this->formatDocument($document));
        $this->applyNoCacheHeaders($response);

        return $response;
    }

    /**
     * Show the form for editing the specified legal document.
     */
    public function edit(int $id, Request $request): View|JsonResponse|RedirectResponse
    {
        $document = $this->legalDocumentService->getLegalDocumentById($id, $request);

        if (! $document) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Legal document not found',
                ], 404);
            }

            return redirect()
                ->route('admin.content.legal-documents.index')
                ->with('error', 'Legal document not found.');
        }

        if ($request->wantsJson()) {
            return response()->json([
                'document' => $this->formatDocument($document),
                'formData' => $this->legalDocumentService->getFormData(),
            ]);
        }

        return view('admin.legal-document.edit', [
            'document' => $document,
            'formData' => $this->legalDocumentService->getFormData(),
        ]);
    }

    /**
     * Update the specified legal document in the database.
     */
    public function update(LegalDocumentUpdateRequest $request, int $id): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();

        try {
            if ($request->hasFile('banner_image_file')) {
                $file = $request->file('banner_image_file');
                $filename = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
                $path = $file->storeAs('legal-documents/banners', $filename, 'public');
                $validated['banner_image'] = asset('storage/'.$path);

                // Ensure URL doesn't exceed 255 characters
                if (strlen($validated['banner_image']) > 255) {
                    // Generate shorter filename if needed
                    $shortFilename = time().'_'.substr(uniqid(), 0, 8).'.'.$file->getClientOriginalExtension();
                    $shortPath = $file->storeAs('legal-documents/banners', $shortFilename, 'public');
                    $validated['banner_image'] = asset('storage/'.$shortPath);

                    // If still too long, truncate the URL
                    if (strlen($validated['banner_image']) > 255) {
                        $validated['banner_image'] = substr($validated['banner_image'], 0, 255);
                    }
                }
            } elseif (isset($validated['banner_image']) && strlen($validated['banner_image']) > 255) {
                // Truncate URL if it exceeds 255 characters
                $validated['banner_image'] = substr($validated['banner_image'], 0, 255);
            }

            $this->legalDocumentService->updateLegalDocument($id, $validated, $request);
            $document = $this->legalDocumentService->getLegalDocumentById($id, $request);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'message' => 'Legal document updated successfully',
                    'document' => $document ? $this->formatDocument($document) : null,
                ]);
            }

            return redirect()
                ->route('admin.content.legal-documents.edit', $id)
                ->with('success', 'Legal document updated successfully.');
        } catch (ValidationException $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'message' => 'Validation failed',
                    'errors' => $e->errors(),
                ], 422);
            }

            return back()
                ->withInput()
                ->withErrors($e->errors());
        } catch (\Throwable $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'message' => 'Failed to update legal document',
                ], 500);
            }

            return back()
                ->withInput()
                ->with('error', 'Failed to update legal document.');
        }
    }

    /**
     * Remove the specified legal document from the database.
     */
    public function destroy(int $id, Request $request): JsonResponse|RedirectResponse
    {
        $document = $this->legalDocumentService->getLegalDocumentById($id, $request);

        if (! $document) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'message' => 'Legal document not found',
                ], 404);
            }

            return redirect()
                ->route('admin.content.legal-documents.index')
                ->with('error', 'Legal document not found.');
        }

        if (in_array($document->type, LegalDocument::FIXED_TYPES, true)) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'message' => 'Fixed legal documents cannot be deleted',
                ], 403);
            }

            return redirect()
                ->route('admin.content.legal-documents.index')
                ->with('error', 'Fixed legal documents cannot be deleted.');
        }

        try {
            $this->legalDocumentService->deleteLegalDocument($id, $request);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'message' => 'Legal document deleted successfully',
                    'success' => true,
                ]);
            }

            return redirect()
                ->route('admin.content.legal-documents.index')
                ->with('success', 'Legal document deleted successfully.');
        } catch (ValidationException $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'message' => 'Validation failed',
                    'errors' => $e->errors(),
                ], 422);
            }

            return redirect()
                ->route('admin.content.legal-documents.index')
                ->with('error', 'Failed to delete legal document.');
        } catch (\Throwable $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'message' => 'Failed to delete legal document',
                ], 500);
            }

            return redirect()
                ->route('admin.content.legal-documents.index')
                ->with('error', 'Failed to delete legal document.');
        }
    }

    public function toggleActive(int $id, Request $request): JsonResponse
    {
        try {
            $document = $this->legalDocumentService->toggleActive($id, $request);

            return response()->json([
                'message' => $document->is_active ? 'Document activated.' : 'Document deactivated.',
                'is_active' => (bool) $document->is_active,
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to toggle document status',
            ], 500);
        }
    }

    /**
     * Get legal document statistics.
     */
    public function statistics(): JsonResponse
    {
        return response()->json($this->legalDocumentService->getLegalDocumentStatistics());
    }

    /**
     * Show privacy policy edit page.
     */
    public function privacyPolicy(Request $request): View
    {
        return $this->renderFixedTypeEditor(LegalDocument::TYPE_PRIVACY, $request);
    }

    /**
     * Show terms of use edit page.
     */
    public function termsOfUse(Request $request): View
    {
        return $this->renderFixedTypeEditor(LegalDocument::TYPE_TERMS_AND_CONDITIONS, $request);
    }

    /**
     * Show merchant terms of service edit page.
     */
    public function merchantTermsOfService(Request $request): View
    {
        return $this->renderFixedTypeEditor(LegalDocument::TYPE_MERCHANT_TERMS_OF_SERVICE, $request);
    }

    /**
     * Show copyright policy edit page.
     */
    public function copyrightPolicy(Request $request): View
    {
        return $this->renderFixedTypeEditor(LegalDocument::TYPE_COPYRIGHT_POLICY, $request);
    }

    private function renderFixedTypeEditor(string $type, Request $request): View
    {
        $document = $this->resolveOrCreateDocument($type, $request);

        return view('admin.legal-document.edit', [
            'document' => $document,
            'formData' => $this->legalDocumentService->getFormData(),
        ]);
    }

    private function resolveOrCreateDocument(string $type, Request $request): LegalDocument
    {
        $document = $this->legalDocumentService->getLegalDocumentByType($type, $request);
        if ($document instanceof LegalDocument) {
            return $document;
        }

        $createdDocument = $this->legalDocumentService->createLegalDocument([
            'type' => $type,
            'updated_date' => now()->toDateString(),
            'is_active' => true,
            'translations' => [
                'tc' => ['description' => ''],
            ],
        ], $request);

        if ($createdDocument instanceof LegalDocument) {
            return $createdDocument;
        }

        $resolvedDocument = $this->legalDocumentService->getLegalDocumentByType($type, $request);
        if ($resolvedDocument instanceof LegalDocument) {
            return $resolvedDocument;
        }

        abort(500, 'Failed to resolve legal document.');
    }

    /**
     * @param  LegalDocument|object  $document
     * @return array<string, mixed>
     */
    private function formatDocument(object $document): array
    {
        $formattedDocument = [
            'id' => $document->id,
            'type' => $document->type,
            'type_label' => LegalDocument::labelForType($document->type),
            'updated_date' => $document->updated_date ? $document->updated_date->format('Y-m-d') : null,
            'banner_image' => $document->banner_image,
            'is_active' => (bool) ($document->is_active ?? true),
            'translations' => [],
        ];

        foreach ($document->translations as $translation) {
            $formattedDocument['translations'][$translation->locale] = [
                'description' => $translation->description,
            ];
        }

        return $formattedDocument;
    }

    private function applyNoCacheHeaders(JsonResponse $response): void
    {
        $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate, max-age=0');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', '0');
        $response->headers->set('Last-Modified', gmdate('D, d M Y H:i:s', time()).' GMT');
        $response->headers->set('ETag', md5('legal_document_'.time()));
    }
}
