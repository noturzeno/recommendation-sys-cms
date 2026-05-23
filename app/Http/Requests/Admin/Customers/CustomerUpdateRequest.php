<?php

namespace App\Http\Requests\Admin\Customers;

use App\Models\Customer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CustomerUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        /** @var Customer $customer */
        $customer = $this->route('customer');

        return [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('customers', 'email')->ignore($customer->id),
            ],
            'phone' => 'nullable|string|max:20',
            'dob' => 'nullable|date|before:today',
            'account_status' => [
                'sometimes',
                'nullable',
                Rule::in(['pending', 'invited', 'active', 'inactive', 'suspended', 'expired']),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'dob.before' => 'Date of birth must be in the past.',
            'email.unique' => 'This email address is already registered.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            /** @var Customer|null $customer */
            $customer = $this->route('customer');
            if (! $customer instanceof Customer) {
                return;
            }

            if ($this->filled('account_status') && ! $customer->email_verified_at) {
                $validator->errors()->add(
                    'account_status',
                    'Account status cannot be changed until the email is verified.'
                );
            }
        });
    }
}
