<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Customers\CustomerImportRequest;
use App\Http\Requests\Admin\Customers\CustomerStoreRequest;
use App\Http\Requests\Admin\Customers\CustomerUpdateRequest;
use App\Models\Customer;
use App\Services\ActivityLogService;
use App\Services\Admin\CustomerCsvImportService;
use App\Services\Admin\CustomerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class CustomerController extends Controller
{
    protected CustomerService $customerService;

    protected ActivityLogService $activityLogService;

    protected CustomerCsvImportService $customerCsvImportService;

    public function __construct(
        CustomerService $customerService,
        ActivityLogService $activityLogService,
        CustomerCsvImportService $customerCsvImportService
    ) {
        $this->customerService = $customerService;
        $this->activityLogService = $activityLogService;
        $this->customerCsvImportService = $customerCsvImportService;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['search', 'status', 'date_from', 'date_to']);

        if ($request->boolean('export')) {
            $filename = 'customers-'.now()->format('Y-m-d-His').'.csv';

            if (Auth::check()) {
                $this->activityLogService->logAction(
                    Auth::user(),
                    'exported',
                    'Exported customers CSV',
                    null,
                    ['filters' => $filters],
                    $request
                );
            }

            return response()->streamDownload(function () use ($filters) {
                $out = fopen('php://output', 'w');
                fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
                fputcsv($out, [
                    'ID',
                    'Username',
                    'Name',
                    'Email',
                    'Phone',
                    'Account status',
                    'Blacklisted',
                    'Joined (UTC)',
                    'Email verified (UTC)',
                ]);

                foreach ($this->customerService->cursorCustomersForExport($filters) as $customer) {
                    fputcsv($out, [
                        $customer->id,
                        $customer->username,
                        $customer->name,
                        $customer->email,
                        $customer->phone ?? '',
                        $customer->account_status,
                        $customer->is_blacklisted ? 'Yes' : 'No',
                        optional($customer->created_at)->format('Y-m-d H:i:s'),
                        optional($customer->email_verified_at)->format('Y-m-d H:i:s'),
                    ]);
                }

                fclose($out);
            }, $filename, [
                'Content-Type' => 'text/csv; charset=UTF-8',
            ]);
        }

        $customers = $this->customerService->getAllCustomers($filters, 15, $request);

        // If AJAX request, return JSON with HTML
        if ($request->ajax() || $request->wantsJson()) {
            $html = view('admin.customer.partials.table', compact('customers'))->render();
            $pagination = view('admin.customer.partials.pagination', compact('customers'))->render();

            return response()->json([
                'success' => true,
                'html' => $html,
                'pagination' => $pagination,
                'total' => $customers->total(),
                'first_item' => $customers->firstItem(),
                'last_item' => $customers->lastItem(),
            ])->header('Cache-Control', 'no-cache, no-store, must-revalidate, max-age=0')
                ->header('Pragma', 'no-cache')
                ->header('Expires', '0')
                ->header('Last-Modified', gmdate('D, d M Y H:i:s', time()).' GMT');
        }

        $response = response()->view('admin.customer.index', compact('customers'));

        // Disable caching to ensure fresh data on every load
        $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate, max-age=0');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', '0');
        $response->headers->set('Last-Modified', gmdate('D, d M Y H:i:s', time()).' GMT');
        $response->headers->set('ETag', md5('customer_index_'.time()));

        return $response;
    }

    public function create(): JsonResponse
    {
        try {
            $options = $this->customerService->getFormOptions();

            return response()->json($options);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function store(CustomerStoreRequest $request): JsonResponse
    {
        try {
            $customer = $this->customerService->createCustomer($request->validated(), $request);

            return response()->json([
                'message' => 'Customer created successfully',
                'customer' => $customer,
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Download a small CSV template (columns: name, email, phone, dob).
     */
    public function importSample()
    {
        $filename = 'customers-import-sample.csv';

        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($out, ['name', 'email', 'phone', 'dob']);
            fputcsv($out, ['Jane Customer', 'jane.customer@example.com', '+15555550100', '1992-03-15']);
            fputcsv($out, ['Alex Sample', 'alex.sample@example.com', '', '1988-11-01']);
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function import(CustomerImportRequest $request): JsonResponse
    {
        try {
            $result = $this->customerCsvImportService->importFromUpload($request->file('file'), $request);

            if (Auth::check() && $result['imported'] > 0) {
                $this->activityLogService->logAction(
                    Auth::user(),
                    'imported',
                    'Imported customers from CSV',
                    null,
                    [
                        'imported' => $result['imported'],
                        'failed' => $result['failed'],
                    ],
                    $request
                );
            }

            $parts = [];
            if ($result['imported'] > 0) {
                $parts[] = $result['imported'].' imported';
            }
            if ($result['failed'] > 0) {
                $parts[] = $result['failed'].' skipped';
            }
            $message = $parts !== [] ? implode(', ', $parts).'.' : 'No rows were imported.';

            return response()->json([
                'success' => true,
                'message' => $message,
                'imported' => $result['imported'],
                'failed' => $result['failed'],
                'errors' => $result['errors'],
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => collect($e->errors())->flatten()->first() ?? 'Import validation failed.',
                'errors' => $e->errors(),
            ], 422);
        }
    }

    public function show(Customer $customer)
    {
        $data = $this->customerService->getCustomerWithDetails($customer->id, request());
        $customer = $data['customer'];
        $stats = $data['stats'];

        $response = response()->view('admin.customer.show', compact('customer', 'stats'));

        // Disable caching to ensure fresh data on every load
        $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate, max-age=0');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', '0');
        $response->headers->set('Last-Modified', gmdate('D, d M Y H:i:s', time()).' GMT');
        $response->headers->set('ETag', md5($customer->id.$customer->updated_at));

        return $response;
    }

    public function edit(Customer $customer): JsonResponse
    {
        try {
            $customer = $this->customerService->getCustomerById($customer->id, request());
            $options = $this->customerService->getFormOptions();

            return response()->json([
                'customer' => $customer,
                ...$options,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 404);
        }
    }

    public function update(CustomerUpdateRequest $request, Customer $customer): JsonResponse
    {
        try {
            $customer = $this->customerService->updateCustomer($customer->id, $request->validated(), $request);

            return response()->json([
                'message' => 'Customer updated successfully',
                'customer' => $customer,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function destroy(Customer $customer): JsonResponse
    {
        try {
            $this->customerService->deleteCustomer($customer->id, request());

            return response()->json([
                'message' => 'Customer deleted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function toggleStatus(Customer $customer): JsonResponse
    {
        try {
            $customer = $this->customerService->toggleCustomerStatus($customer->id, request());

            return response()->json([
                'message' => "Customer status changed to {$customer->account_status}",
                'customer' => $customer,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function sendVerificationEmail(Customer $customer): JsonResponse
    {
        try {
            // Update account status to "invited" when sending verification email
            $customer->account_status = 'invited';
            $customer->save();

            // Send verification email
            $customer->sendEmailVerificationNotification();

            // Log activity if user is authenticated
            if (Auth::check()) {
                $this->activityLogService->logAction(
                    Auth::user(),
                    'verification_email_sent',
                    'Verification email sent to customer',
                    $customer,
                    ['account_status' => 'invited'],
                    request()
                );
            }

            return response()->json([
                'message' => 'Verification email sent successfully. The customer will receive a link to verify their email and set their password.',
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function bulkDelete(Request $request): JsonResponse
    {
        try {
            // Convert customer_ids to integers if they come as strings
            $customerIds = $request->input('customer_ids', []);
            $customerIds = array_map('intval', $customerIds);
            $customerIds = array_filter($customerIds, function ($id) {
                return $id > 0;
            });

            // Validate
            if (empty($customerIds)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No valid customer IDs provided',
                ], 422);
            }

            $deletedCount = 0;
            $deletedCustomerIds = [];
            $errors = [];

            foreach ($customerIds as $customerId) {
                try {
                    $customer = Customer::find($customerId);
                    if (! $customer) {
                        $errors[] = [
                            'customer_id' => $customerId,
                            'customer_name' => 'Unknown',
                            'message' => 'Customer not found',
                            'type' => 'not_found',
                        ];

                        continue;
                    }

                    $result = $this->customerService->deleteCustomer($customerId, request());
                    if ($result) {
                        $deletedCount++;
                        $deletedCustomerIds[] = $customerId;
                    } else {
                        $errors[] = [
                            'customer_id' => $customerId,
                            'customer_name' => $customer->name ?? 'Unknown',
                            'message' => 'Unable to delete customer',
                            'type' => 'delete_failed',
                        ];
                    }
                } catch (ValidationException $e) {
                    // Handle validation errors (e.g., customer has active orders)
                    // Get customer name if not already retrieved
                    if (! isset($customer)) {
                        $customer = Customer::find($customerId);
                    }

                    $messages = $e->errors();
                    $errorMessage = 'Cannot delete customer';

                    if (! empty($messages)) {
                        $flattened = [];
                        foreach ($messages as $key => $messageArray) {
                            if (is_array($messageArray)) {
                                $flattened = array_merge($flattened, $messageArray);
                            } else {
                                $flattened[] = $messageArray;
                            }
                        }
                        if (! empty($flattened)) {
                            $firstMessage = $flattened[0];
                            // Make message more user-friendly
                            if (stripos($firstMessage, 'active orders') !== false) {
                                $errorMessage = 'has active orders';
                            } else {
                                $errorMessage = strtolower($firstMessage);
                            }
                        }
                    }

                    $errors[] = [
                        'customer_id' => $customerId,
                        'customer_name' => $customer ? ($customer->name ?? 'Unknown') : 'Unknown',
                        'message' => $errorMessage,
                        'type' => 'validation_error',
                    ];
                } catch (\Exception $e) {
                    // Get customer name if not already retrieved
                    if (! isset($customer)) {
                        $customer = Customer::find($customerId);
                    }

                    $errors[] = [
                        'customer_id' => $customerId,
                        'customer_name' => $customer ? ($customer->name ?? 'Unknown') : 'Unknown',
                        'message' => 'An unexpected error occurred',
                        'type' => 'exception',
                        'technical' => $e->getMessage(),
                    ];
                }
            }

            // Determine success status
            $success = $deletedCount > 0;

            // Build user-friendly messages
            $errorCount = count($errors);
            $customerWord = $deletedCount === 1 ? 'customer' : 'customers';
            $errorWord = $errorCount === 1 ? 'customer' : 'customers';

            if ($deletedCount > 0 && ! empty($errors)) {
                // Partial success
                $message = "Successfully deleted {$deletedCount} {$customerWord}";
                if ($errorCount > 0) {
                    $message .= ", but {$errorCount} {$errorWord} could not be deleted";
                }
            } elseif ($deletedCount > 0) {
                // Full success
                $message = "Successfully deleted {$deletedCount} {$customerWord}";
            } else {
                // Complete failure
                $message = "Unable to delete {$errorCount} {$errorWord}";
            }

            // Log bulk delete activity if user is authenticated
            if (Auth::check() && $deletedCount > 0) {
                $this->activityLogService->logAction(
                    Auth::user(),
                    'bulk_deleted',
                    'Bulk deleted customers',
                    null,
                    ['count' => $deletedCount, 'customer_ids' => $deletedCustomerIds],
                    $request
                );
            }

            return response()->json([
                'success' => $success,
                'message' => $message,
                'deleted_count' => $deletedCount,
                'errors' => $errors,
                'error_count' => $errorCount,
            ], $success ? 200 : 422);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while deleting customers: '.$e->getMessage(),
            ], 500);
        }
    }
}
