<?php

use App\Services\SettingsService;

if (!function_exists('setting')) {
    /**
     * Read a setting by key. Returns the cast value (string for decimals
     * so bcmath callers get exact precision).
     */
    function setting(string $key, $default = null)
    {
        return SettingsService::get($key, $default);
    }
}