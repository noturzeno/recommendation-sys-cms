<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Support\CustomerLoginMethodSettings;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    /**
     * Show registration form (storefront customer).
     */
    public function showRegistrationForm(Request $request)
    {
        $role = 'customer';

        return view('auth.register', compact('role'));
    }

    /**
     * @deprecated Vendor self-registration disabled.
     */
    public function showVendorRegistrationForm(Request $request)
    {
        return response()->json([
            'success' => false,
            'message' => 'Vendor registration is not available.',
        ], 410);
    }

    public function registerCustomer(Request $request): JsonResponse
    {
        if (! CustomerLoginMethodSettings::isEnabled(CustomerLoginMethodSettings::METHOD_EMAIL)) {
            return response()->json([
                'success' => false,
                'message' => 'Email registration is currently disabled.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:customers',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'dob' => 'nullable|date|before:today',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $validated = $validator->validated();

        $customer = Customer::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone' => $validated['phone'] ?? null,
            'dob' => $validated['dob'] ?? null,
            'account_status' => 'active',
        ]);

        event(new Registered($customer));

        return response()->json([
            'success' => true,
            'message' => 'Registration successful. Please verify your email.',
            'user' => $customer,
        ], 201);
    }

    /**
     * @deprecated Vendor self-registration disabled.
     */
    public function registerVendor(Request $request): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Vendor registration is not available.',
        ], 410);
    }
}
