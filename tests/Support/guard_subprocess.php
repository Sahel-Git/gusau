<?php

/**
 * Production Debug Guard Subprocess Script
 *
 * Used by SecurityEnvironmentTest::production_debug_guard_* tests.
 * Simulates exactly the guard code in AppServiceProvider::boot().
 *
 * Usage: php guard_subprocess.php <env> <debug:true|false> <cli:true|false> <payment_mode> <paystack_secret> <session_secure:true|false>
 *
 * Exit code 1 + STDERR message = guard fired correctly.
 * Exit code 0 + "ALLOWED" on STDOUT = guard correctly bypassed.
 */

$env   = $argv[1] ?? 'local';
$debug = ($argv[2] ?? 'false') === 'true';
$cli   = ($argv[3] ?? 'true') === 'true';
$paymentMode = $argv[4] ?? 'simulation';
$paystackSecret = $argv[5] ?? 'sk_test_fake';
$sessionSecure = ($argv[6] ?? 'false') === 'true';

// ── This is the exact guard logic from AppServiceProvider::boot() ────────────
if ($env === 'production') {
    $errors = [];

    if ($debug === true) {
        $errors[] = "APP_DEBUG must be false in a production environment.";
    }

    if ($paymentMode === 'simulation') {
        $errors[] = "Production environment cannot run with PAYMENT_MODE=simulation.";
    }

    if (empty($paystackSecret) || !str_starts_with((string)$paystackSecret, 'sk_live_')) {
        $errors[] = "Production environment requires a valid live Paystack secret (sk_live_*).";
    }

    if ($sessionSecure === false) {
        $errors[] = "Production environment requires SESSION_SECURE_COOKIE=true.";
    }

    if (!empty($errors)) {
        $message = "CRITICAL SECURITY ERROR: " . implode(" ", $errors) . " Execution halted.\n";

        if (! $cli) {
            header('HTTP/1.1 500 Internal Server Error');
            header('Content-Type: text/plain');
            die($message);
        }

        fwrite(STDERR, $message);
        exit(1);
    }
}

echo "ALLOWED\n";
exit(0);
