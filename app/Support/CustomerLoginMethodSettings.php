<?php

namespace App\Support;

use App\Models\SystemSetting;

class CustomerLoginMethodSettings
{
    public const METHOD_EMAIL = 'email';

    public const METHOD_GOOGLE = 'google';

    public const METHOD_FACEBOOK = 'facebook';

    public const METHOD_PHONE = 'phone';

    public static function keyForMethod(string $method): string
    {
        return 'customer_login_'.$method.'_enabled';
    }

    public static function isEnabled(string $method): bool
    {
        $key = self::keyForMethod($method);

        return (bool) SystemSetting::get($key, self::defaultFor($method));
    }

    public static function all(): array
    {
        return [
            self::METHOD_EMAIL => self::isEnabled(self::METHOD_EMAIL),
            self::METHOD_GOOGLE => self::isEnabled(self::METHOD_GOOGLE),
            self::METHOD_FACEBOOK => self::isEnabled(self::METHOD_FACEBOOK),
            self::METHOD_PHONE => self::isEnabled(self::METHOD_PHONE),
        ];
    }

    protected static function defaultFor(string $method): bool
    {
        return match ($method) {
            self::METHOD_EMAIL => true,
            default => false,
        };
    }
}
