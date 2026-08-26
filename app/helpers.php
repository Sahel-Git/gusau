<?php

use App\Models\Setting;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Cache;

if (!function_exists('setting')) {
    /**
     * Get a business setting securely with caching.
     * Auto-casts predefined boolean/numeric keys.
     *
     * OPT-1 (Sprint 8.5-G): A static in-process memo is layered on top of the
     * existing Cache::rememberForever so that each distinct key is resolved at most
     * once per PHP request — eliminating repeated cache-driver round-trips for the
     * same key within a single Blade render pass (e.g., footer calls support_phone
     * 3× per page). The outer Cache::rememberForever is untouched; this is purely
     * an in-process short-circuit for the current request lifecycle.
     */
    function setting($key, $default = null)
    {
        static $memo = [];

        if (!array_key_exists($key, $memo)) {
            $memo[$key] = Cache::rememberForever("setting_{$key}", function () use ($key, $default) {
                $setting = Setting::where('key', $key)->first();
                return $setting ? $setting->value : $default;
            });
        }

        $value = $memo[$key];

        // Type casting
        if ($key === 'cod_enabled') {
            return filter_var($value, FILTER_VALIDATE_BOOLEAN);
        }
        
        if (in_array($key, ['commission_percentage', 'delivery_fee_per_km', 'min_withdrawal', 'payout_delay_hours'])) {
            return is_numeric($value) ? (float) $value : $value;
        }

        return $value;
    }
}

if (!function_exists('activity_log')) {
    /**
     * Helper to log activity accurately avoiding sensitive info.
     */
    function activity_log($action, $description = null)
    {
        try {
            // Strip any sensitive data from description if it was inadvertently passed
            if ($description && is_string($description)) {
                $description = preg_replace('/(password|token|secret|hidden)=([^\s&]+)/i', '$1=***', $description);
            }

            ActivityLog::create([
                'user_id' => auth()->id(),
                'action' => $action,
                'description' => $description,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        } catch (\Exception $e) {
            // Failsafe to ensure logging never breaks the app
            report($e);
        }
    }
}

if (!function_exists('get_image_url')) {
    /**
     * Normalizes and returns a safe asset URL for images.
     * Handles nulls, full URLs, double storage prefixes, and arrays.
     */
    function get_image_url($path, $defaultType = 'product')
    {
        if (!$path) {
            return "https://via.placeholder.com/300?text=" . urlencode($defaultType);
        }

        // Handle array/JSON input
        if (is_array($path)) {
            $path = $path[0] ?? null;
        } elseif (is_string($path) && (str_starts_with($path, '[') || str_starts_with($path, '{'))) {
            $decoded = json_decode($path, true);
            $path = is_array($decoded) ? ($decoded[0] ?? null) : $path;
        }

        if (!$path) {
            return "https://via.placeholder.com/300?text=" . urlencode($defaultType);
        }

        // Return if it's already a full URL
        if (filter_var($path, FILTER_VALIDATE_URL)) {
            return $path;
        }

        // Normalize: remove redundant prefixes
        $path = ltrim($path, '/');
        
        // Remove common redundant prefixes to prevent /storage/storage/ issues
        $prefixesToRemove = ['public/storage/', 'storage/', 'public/'];
        foreach ($prefixesToRemove as $prefix) {
            if (str_starts_with($path, $prefix)) {
                $path = substr($path, strlen($prefix));
                break;
            }
        }

        return asset('storage/' . $path);
    }
}
