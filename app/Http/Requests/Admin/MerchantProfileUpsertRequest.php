<?php

namespace App\Http\Requests\Admin;

use App\Models\MerchantProfile;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MerchantProfileUpsertRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'phone_secondary_is_whatsapp' => $this->boolean('phone_secondary_is_whatsapp'),
            'is_owner_contact' => $this->boolean('is_owner_contact'),
            'clear_shop_front_image' => $this->boolean('clear_shop_front_image'),
            'clear_account_banner_image' => $this->boolean('clear_account_banner_image'),
        ]);
    }

    public function rules(): array
    {
        return [
            'request_type' => ['required', 'string', Rule::in(MerchantProfile::requestTypeOptions())],
            'name_tc' => ['required', 'string', 'max:255'],
            'name_en' => ['nullable', 'string', 'max:255'],
            'region_id' => ['required', 'integer', 'exists:regions,id'],
            'address_tc' => ['required', 'string', 'max:500'],
            'address_en' => ['nullable', 'string', 'max:500'],
            'phone_primary' => ['nullable', 'string', 'max:64'],
            'phone_secondary' => ['nullable', 'string', 'max:64'],
            'phone_secondary_is_whatsapp' => ['nullable', 'boolean'],

            'merchant_categories' => ['nullable', 'array', 'max:20'],
            'merchant_categories.*.key' => ['nullable', 'string', 'max:80'],
            'merchant_categories.*.label' => ['nullable', 'string', 'max:255'],
            'merchant_categories.*.enabled' => ['nullable', 'boolean'],
            'merchant_categories.*.types' => ['nullable'],
            'merchant_categories.*.other_type' => ['nullable', 'string', 'max:255'],
            'merchant_categories.*.quantity' => ['nullable', 'string', 'max:120'],
            'merchant_categories.*.services' => ['nullable'],
            'merchant_categories.*.other_service' => ['nullable', 'string', 'max:255'],

            'opening_hours' => ['nullable', 'array', 'max:16'],
            'opening_hours.*.day_key' => ['nullable', 'string', 'max:40'],
            'opening_hours.*.label' => ['nullable', 'string', 'max:80'],
            'opening_hours.*.enabled' => ['nullable', 'boolean'],
            'opening_hours.*.is_24_hours' => ['nullable', 'boolean'],
            'opening_hours.*.open_time' => ['nullable', 'date_format:H:i'],
            'opening_hours.*.close_time' => ['nullable', 'date_format:H:i'],

            'other_info' => ['nullable', 'array'],
            'other_info.products_facilities.tags' => ['nullable'],
            'other_info.products_facilities.other' => ['nullable', 'string', 'max:500'],
            'other_info.services.tags' => ['nullable'],
            'other_info.services.other' => ['nullable', 'string', 'max:500'],
            'other_info.offers_rewards.tags' => ['nullable'],
            'other_info.offers_rewards.other' => ['nullable', 'string', 'max:500'],
            'other_info.payment_methods.tags' => ['nullable'],
            'other_info.payment_methods.other' => ['nullable', 'string', 'max:500'],

            'shop_front_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'clear_shop_front_image' => ['nullable', 'boolean'],
            'current_shop_front_image' => ['nullable', 'string', 'max:2048'],
            'account_banner_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'clear_account_banner_image' => ['nullable', 'boolean'],
            'current_account_banner_image' => ['nullable', 'string', 'max:2048'],

            'contact_name' => ['nullable', 'string', 'max:255'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'is_owner_contact' => ['nullable', 'boolean'],
            'contact_phone' => ['nullable', 'string', 'max:64'],

            'merchant_overview' => ['nullable', 'string', 'max:500'],
            'online_booking_status' => ['required', 'string', Rule::in(MerchantProfile::triStateOptions())],
            'online_booking_note' => ['nullable', 'string', 'max:500'],
            'accessibility_status' => ['required', 'string', Rule::in(MerchantProfile::triStateOptions())],
            'accessibility_note' => ['nullable', 'string', 'max:500'],
            'pet_friendly_status' => ['required', 'string', Rule::in(MerchantProfile::triStateOptions())],
            'pet_friendly_note' => ['nullable', 'string', 'max:500'],
            'sea_view_status' => ['required', 'string', Rule::in(MerchantProfile::triStateOptions())],
            'sea_view_note' => ['nullable', 'string', 'max:500'],
            'parking_status' => ['required', 'string', Rule::in(MerchantProfile::triStateOptions())],
            'parking_note' => ['nullable', 'string', 'max:500'],

            'interest_tags' => ['nullable'],
            'interest_other' => ['nullable', 'string', 'max:500'],
            'customer_tip' => ['nullable', 'string', 'max:500'],
            'internal_note' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
