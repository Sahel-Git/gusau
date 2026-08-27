<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Ecosystem Transformation Feature Flags
    |--------------------------------------------------------------------------
    |
    | These flags control the rollout of the Single Member Identity Architecture
    | (SMIA) and the transition from isolated Vendor/User dashboards to the
    | unified Workspace ecosystem.
    |
    */

    // Toggles database capability lookups vs legacy role column
    'capability_system_enabled' => env('FEATURE_CAPABILITY_SYSTEM_ENABLED', false),

    // Displays the UI Workspace toggle in the global header
    'workspace_switcher_enabled' => env('FEATURE_WORKSPACE_SWITCHER_ENABLED', false),

    // Forces isVendor() to check the legacy users.role column
    'legacy_role_fallback_enabled' => env('FEATURE_LEGACY_ROLE_FALLBACK_ENABLED', true),

];
