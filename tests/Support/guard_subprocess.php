<?php

/**
 * Production Debug Guard Subprocess Script
 *
 * Used by SecurityEnvironmentTest::production_debug_guard_* tests.
 * Simulates exactly the guard code in AppServiceProvider::boot().
 *
 * Usage: php guard_subprocess.php <env> <debug:true|false> <cli:true|false>
 *
 * Exit code 1 + STDERR message = guard fired correctly.
 * Exit code 0 + "ALLOWED" on STDOUT = guard correctly bypassed.
 */

$env   = $argv[1] ?? 'local';
$debug = ($argv[2] ?? 'false') === 'true';
$cli   = ($argv[3] ?? 'true') === 'true';

// ── This is the exact guard logic from AppServiceProvider::boot() ────────────
if ($env === 'production' && $debug === true) {
    if (! $cli) {
        header('HTTP/1.1 500 Internal Server Error');
        header('Content-Type: text/plain');
        die("CRITICAL SECURITY ERROR: APP_DEBUG must be false in a production environment. Execution halted.\n");
    }

    fwrite(STDERR, "CRITICAL SECURITY ERROR: APP_DEBUG must be false in a production environment. Execution halted.\n");
    exit(1);
}

echo "ALLOWED\n";
exit(0);
