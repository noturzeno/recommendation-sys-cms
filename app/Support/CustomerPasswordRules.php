<?php

namespace App\Support;

use Illuminate\Validation\Rules\Password;

/**
 * Storefront (customer) password policy aligned with Figma account management (8–20 chars, letters, numbers, symbols).
 */
class CustomerPasswordRules
{
    public static function rule(): Password
    {
        return Password::min(8)
            ->max(20)
            ->letters()
            ->numbers()
            ->symbols();
    }
}
