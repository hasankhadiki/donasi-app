<?php

use App\Models\Setting;

if (!function_exists('setting')) {
    function setting($key, $default = null)
    {
        return Setting::get($key, $default);
    }
}

if (!function_exists('normalizeWa')) {
    function normalizeWa(string $wa): string
    {
        $wa = preg_replace('/[^0-9]/', '', $wa);


        if (str_starts_with($wa, '08')) {
            return '628' . substr($wa, 2);
        }


        return $wa;
    }
}