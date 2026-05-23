<?php

namespace App\Http\Requests\Admin\System;

use Illuminate\Foundation\Http\FormRequest;

class SystemSettingsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Only super-admin can manage system settings
        return $this->user()->hasRole('super-admin');
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'maintenance_mode' => 'boolean',
            'email_notifications' => 'boolean',
            'auto_backup' => 'boolean',
            'security_logging' => 'boolean',
            'customer_login_email_enabled' => 'boolean',
            'customer_login_google_enabled' => 'boolean',
            'customer_login_facebook_enabled' => 'boolean',
            'customer_login_phone_enabled' => 'boolean',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'maintenance_mode.boolean' => 'Maintenance mode must be true or false.',
            'email_notifications.boolean' => 'Email notifications must be true or false.',
            'auto_backup.boolean' => 'Auto backup must be true or false.',
            'security_logging.boolean' => 'Security logging must be true or false.',
            'customer_login_email_enabled.boolean' => 'Customer email login toggle must be true or false.',
            'customer_login_google_enabled.boolean' => 'Google login toggle must be true or false.',
            'customer_login_facebook_enabled.boolean' => 'Facebook login toggle must be true or false.',
            'customer_login_phone_enabled.boolean' => 'Phone login toggle must be true or false.',
        ];
    }
}
