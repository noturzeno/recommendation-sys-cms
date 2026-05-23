<?php

namespace App\Http\Requests\Admin\Discounts;

use Illuminate\Foundation\Http\FormRequest;

class DiscountUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * Admin access is always authorized.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     * All fields are optional for updates.
     */
    public function rules(): array
    {
        $discountId = $this->route('discount') ?? $this->route('id');

        return [
            'name' => 'sometimes|required|string|max:255',
            'code' => 'sometimes|required|string|max:50|unique:discounts,code,'.$discountId,
            'description' => 'nullable|string',
            'type' => 'sometimes|required|in:percentage,fixed_amount',
            'value' => 'sometimes|required|numeric|min:0',
            'minimum_amount' => 'nullable|numeric|min:0',
            'maximum_discount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'start_date' => 'sometimes|required|date',
            'end_date' => 'sometimes|required|date|after:start_date',
            'status' => 'sometimes|required|in:active,inactive',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'expiration_date.after' => 'Expiration date must be after the start date.',
            'value.max' => 'Discount value cannot exceed 999,999.99.',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Additional validation for percentage discounts
            if ($this->type === 'percentage' && $this->value > 100) {
                $validator->errors()->add('value', 'Percentage discount cannot exceed 100%.');
            }
        });
    }
}
