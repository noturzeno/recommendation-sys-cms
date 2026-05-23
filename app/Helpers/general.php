<?php

if (! function_exists('localized_label')) {
    /**
     * Get localized label from array or return string as-is
     *
     * @param  string|array  $label  Label string or array with locale keys
     * @param  string  $fallback  Fallback locale (default: 'en')
     * @return string Localized label
     */
    function localized_label($label, $fallback = 'en')
    {
        $locale = app()->getLocale();

        // CASE 1 — if label is string, just return it
        if (is_string($label)) {
            return $label;
        }

        // CASE 2 — if label is array, pick locale -> fallback -> first item
        if (is_array($label)) {
            return $label[$locale]
                ?? $label[$fallback]
                ?? reset($label)   // first value in array
                ?? '';
        }

        // CASE 3 — anything else (object, int, null)
        return (string) $label;
    }
}

if (! function_exists('localized_route')) {
    /**
     * Generate route URL with locale prefix always included
     *
     * @param  string  $name  Route name
     * @param  array  $parameters  Route parameters
     * @param  string|null  $locale  Locale to use (defaults to current locale)
     * @return string Route URL with locale prefix
     */
    function localized_route($name, $parameters = [], $locale = null)
    {
        $locale = $locale ?? app()->getLocale();

        if (empty($name)) {
            // Avoid RouteNotFoundException
            return '/';
        }

        // Check locale-specific route
        $localeRouteName = $name . '.locale';
        if (\Illuminate\Support\Facades\Route::has($localeRouteName)) {
            return route($localeRouteName, array_merge($parameters, ['locale' => $locale]));
        }

        // Fallback route
        if (\Illuminate\Support\Facades\Route::has($name)) {
            return route($name, array_merge($parameters, ['locale' => $locale]));
        }

        // Final fallback to home
        return '/';
    }
}
