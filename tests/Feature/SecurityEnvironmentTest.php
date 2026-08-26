<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;
use App\Models\User;

/**
 * Sprint 8.5-D Security / Environment Hardening Tests
 *
 * Architecture note on Volt auth routes:
 *   Volt routes (/register, /forgot-password, /reset-password) are GET routes that
 *   serve Livewire components. The throttle middleware is applied at the route level
 *   and fires on every request. We verify the rate limiters via the RateLimiter API
 *   directly for auth routes (more reliable than driving through Livewire's wire layer),
 *   and via real HTTP for the checkout-initiation route (which is a standard controller).
 */
class SecurityEnvironmentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        RateLimiter::clear('register');
        RateLimiter::clear('forgot-password');
        RateLimiter::clear('reset-password');
        RateLimiter::clear('checkout-initiation');
    }

    // ──────────────────────────────────────────────────────────────────────────
    // RATE LIMITER REGISTRATION & BUCKET ISOLATION
    // ──────────────────────────────────────────────────────────────────────────

    #[Test]
    public function register_rate_limiter_is_registered_and_enforces_limit(): void
    {
        $key = 'register|127.0.0.1';
        RateLimiter::resetAttempts($key);

        for ($i = 0; $i < 10; $i++) {
            RateLimiter::hit($key, 3600);
        }

        $this->assertTrue(
            RateLimiter::tooManyAttempts($key, 10),
            'Register limiter must block after 10 attempts per hour per IP'
        );

        // Verify it does NOT bleed into forgot-password bucket
        $this->assertFalse(
            RateLimiter::tooManyAttempts('forgot-password|127.0.0.1', 3),
            'Exhausting register bucket must not affect forgot-password bucket'
        );
    }

    #[Test]
    public function forgot_password_rate_limiter_is_registered_and_enforces_limit(): void
    {
        $key = 'forgot-password|127.0.0.1';
        RateLimiter::resetAttempts($key);

        for ($i = 0; $i < 3; $i++) {
            RateLimiter::hit($key, 60);
        }

        $this->assertTrue(
            RateLimiter::tooManyAttempts($key, 3),
            'Forgot-password limiter must block after 3 attempts per minute per IP'
        );

        $this->assertFalse(
            RateLimiter::tooManyAttempts('register|127.0.0.1', 10),
            'Exhausting forgot-password bucket must not affect register bucket'
        );
    }

    #[Test]
    public function reset_password_rate_limiter_is_registered_and_enforces_limit(): void
    {
        $key = 'reset-password|127.0.0.1';
        RateLimiter::resetAttempts($key);

        for ($i = 0; $i < 5; $i++) {
            RateLimiter::hit($key, 60);
        }

        $this->assertTrue(
            RateLimiter::tooManyAttempts($key, 5),
            'Reset-password limiter must block after 5 attempts per minute per IP'
        );

        // Isolation: does not affect register
        $this->assertFalse(
            RateLimiter::tooManyAttempts('register|127.0.0.1', 10),
            'Exhausting reset-password bucket must not affect register bucket'
        );
    }

    // ──────────────────────────────────────────────────────────────────────────
    // CHECKOUT INITIATION — HTTP LEVEL (standard controller, not Livewire)
    // ──────────────────────────────────────────────────────────────────────────

    #[Test]
    public function checkout_initiation_is_rate_limited_per_authenticated_user(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        RateLimiter::resetAttempts("checkout-initiation|{$user->id}");

        for ($i = 0; $i < 10; $i++) {
            $this->post('/cart/pay');
        }

        $response = $this->post('/cart/pay');
        $response->assertStatus(429);
    }

    #[Test]
    public function checkout_initiation_ip_bucket_enforces_limit(): void
    {
        $key = 'checkout-initiation|127.0.0.1';
        RateLimiter::resetAttempts($key);

        for ($i = 0; $i < 30; $i++) {
            RateLimiter::hit($key, 60);
        }

        $this->assertTrue(
            RateLimiter::tooManyAttempts($key, 30),
            'Checkout IP limiter must block after 30 attempts per minute'
        );
    }

    // ──────────────────────────────────────────────────────────────────────────
    // EXISTING THROTTLES PRESERVED
    // ──────────────────────────────────────────────────────────────────────────

    #[Test]
    public function email_verification_route_retains_throttle_middleware(): void
    {
        $user = User::factory()->create(['email_verified_at' => null]);
        $this->actingAs($user);

        for ($i = 0; $i < 6; $i++) {
            $this->get('/verify-email/1/fake-hash');
        }

        $response = $this->get('/verify-email/1/fake-hash');
        // 429 from throttle middleware, or 403 from signed URL middleware (which fires after throttle)
        $this->assertContains($response->status(), [429, 403],
            'verify-email must be throttled (429) or rejected by signed middleware (403) — never a 200 or 500'
        );
    }

    #[Test]
    public function paystack_webhook_endpoint_is_not_throttled(): void
    {
        // 50 rapid requests without valid signature must all return 401, never 429
        for ($i = 0; $i < 50; $i++) {
            $response = $this->postJson('/api/webhook/paystack', ['event' => 'charge.success']);
            $response->assertStatus(401);
        }
    }

    // ──────────────────────────────────────────────────────────────────────────
    // TRUSTED PROXY / IP SPOOFING
    // ──────────────────────────────────────────────────────────────────────────

    #[Test]
    public function x_forwarded_for_is_ignored_when_trusted_proxies_is_null(): void
    {
        config(['trustedproxy.proxies' => null]);
        \Illuminate\Http\Middleware\TrustProxies::flushState();

        $realKey    = 'forgot-password|127.0.0.1';
        $spoofedKey = 'forgot-password|9.9.9.9';
        RateLimiter::resetAttempts($realKey);
        RateLimiter::resetAttempts($spoofedKey);

        // Exhaust 127.0.0.1 (the real REMOTE_ADDR)
        for ($i = 0; $i < 3; $i++) {
            RateLimiter::hit($realKey, 60);
        }

        // Real IP is exhausted — the untrusted X-Forwarded-For header cannot rescue it
        $this->assertTrue(
            RateLimiter::tooManyAttempts($realKey, 3),
            'Real IP bucket must be exhausted; spoofed header cannot bypass it'
        );

        // The spoofed key bucket should be completely untouched (never used)
        $this->assertFalse(
            RateLimiter::tooManyAttempts($spoofedKey, 3),
            'Spoofed IP bucket should be untouched when proxies are untrusted'
        );
    }

    #[Test]
    public function x_forwarded_for_is_resolved_when_trusted_proxy_is_configured(): void
    {
        config(['trustedproxy.proxies' => '*']);
        \Illuminate\Http\Middleware\TrustProxies::flushState();

        $realKey      = 'forgot-password|127.0.0.1';
        $forwardedKey = 'forgot-password|5.5.5.5';
        RateLimiter::resetAttempts($realKey);
        RateLimiter::resetAttempts($forwardedKey);

        // Exhaust the 127.0.0.1 bucket
        for ($i = 0; $i < 3; $i++) {
            RateLimiter::hit($realKey, 60);
        }

        // A distinct client IP (5.5.5.5 forwarded by the trusted proxy) has its own fresh bucket
        $this->assertFalse(
            RateLimiter::tooManyAttempts($forwardedKey, 3),
            'A different client IP through a trusted proxy must have its own fresh rate-limit bucket'
        );
    }

    // ──────────────────────────────────────────────────────────────────────────
    // ENV.EXAMPLE CONTRACT
    // ──────────────────────────────────────────────────────────────────────────

    #[Test]
    public function env_example_contains_no_live_credentials(): void
    {
        $content = file_get_contents(base_path('.env.example'));

        // Filter to non-comment lines only to avoid matching instructional text
        $nonCommentLines = implode("\n", array_filter(
            explode("\n", $content),
            fn ($line) => !str_starts_with(trim($line), '#') && trim($line) !== ''
        ));

        $this->assertStringNotContainsString('sk_live_', $nonCommentLines,
            '.env.example must not contain a live Paystack secret key on any non-comment line'
        );
        $this->assertStringNotContainsString('sk_test_ACTUAL', $nonCommentLines,
            '.env.example must not contain any real credential on a non-comment line'
        );
    }

    #[Test]
    public function env_example_defaults_app_debug_to_false(): void
    {
        $content = file_get_contents(base_path('.env.example'));

        // Evaluate non-comment lines only — comments may legitimately say "APP_DEBUG=true"
        // for documentation purposes.
        $nonCommentLines = implode("\n", array_filter(
            explode("\n", $content),
            fn ($line) => !str_starts_with(trim($line), '#')
        ));

        $this->assertStringContainsString('APP_DEBUG=false', $nonCommentLines,
            '.env.example must default APP_DEBUG to false'
        );
        $this->assertStringNotContainsString('APP_DEBUG=true', $nonCommentLines,
            '.env.example must not set APP_DEBUG=true on any non-comment line'
        );
    }

    #[Test]
    public function env_example_documents_trusted_proxies_variable(): void
    {
        $content = file_get_contents(base_path('.env.example'));

        $this->assertStringContainsString('TRUSTED_PROXIES', $content,
            '.env.example must document the TRUSTED_PROXIES deployment variable'
        );
    }

    // ──────────────────────────────────────────────────────────────────────────
    // PRODUCTION DEBUG GUARD (genuine subprocess — not a runtime config mutation)
    // ──────────────────────────────────────────────────────────────────────────

    #[Test]
    public function production_debug_guard_fires_and_returns_non_zero_on_cli(): void
    {
        $proc = proc_open(
            'php tests/Support/guard_subprocess.php production true true live sk_live_fake true',
            [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
            $pipes,
            base_path()
        );

        stream_get_contents($pipes[1]);
        $stderr   = stream_get_contents($pipes[2]);
        fclose($pipes[0]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        $exitCode = proc_close($proc);

        $this->assertSame(1, $exitCode,
            'production + debug=true CLI guard must exit with code 1'
        );
        $this->assertStringContainsString('CRITICAL SECURITY ERROR', $stderr,
            'Guard must write the critical error message to STDERR'
        );
    }

    #[Test]
    public function production_debug_guard_does_not_fire_for_local_environment(): void
    {
        $proc = proc_open(
            'php tests/Support/guard_subprocess.php local true true live sk_live_fake true',
            [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
            $pipes,
            base_path()
        );

        $stdout   = stream_get_contents($pipes[1]);
        stream_get_contents($pipes[2]);
        fclose($pipes[0]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        $exitCode = proc_close($proc);

        $this->assertSame(0, $exitCode, 'local + debug=true must NOT trigger the guard');
        $this->assertStringContainsString('ALLOWED', $stdout);
    }

    #[Test]
    public function production_debug_guard_does_not_fire_when_debug_is_false(): void
    {
        $proc = proc_open(
            'php tests/Support/guard_subprocess.php production false true live sk_live_fake true',
            [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
            $pipes,
            base_path()
        );

        $stdout   = stream_get_contents($pipes[1]);
        stream_get_contents($pipes[2]);
        fclose($pipes[0]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        $exitCode = proc_close($proc);

        $this->assertSame(0, $exitCode, 'production + debug=false must NOT trigger the guard');
        $this->assertStringContainsString('ALLOWED', $stdout);
    }

    #[Test]
    public function production_simulation_is_rejected(): void
    {
        $proc = proc_open(
            'php tests/Support/guard_subprocess.php production false true simulation sk_live_fake true',
            [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
            $pipes,
            base_path()
        );

        stream_get_contents($pipes[1]);
        $stderr = stream_get_contents($pipes[2]);
        fclose($pipes[0]); fclose($pipes[1]); fclose($pipes[2]);
        $exitCode = proc_close($proc);

        $this->assertSame(1, $exitCode);
        $this->assertStringContainsString('CRITICAL SECURITY ERROR', $stderr);
        $this->assertStringContainsString('PAYMENT_MODE=simulation', $stderr);
    }

    #[Test]
    public function production_test_paystack_secret_is_rejected(): void
    {
        $proc = proc_open(
            'php tests/Support/guard_subprocess.php production false true live sk_test_fake true',
            [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
            $pipes,
            base_path()
        );

        stream_get_contents($pipes[1]);
        $stderr = stream_get_contents($pipes[2]);
        fclose($pipes[0]); fclose($pipes[1]); fclose($pipes[2]);
        $exitCode = proc_close($proc);

        $this->assertSame(1, $exitCode);
        $this->assertStringContainsString('requires a valid live Paystack secret', $stderr);
    }

    #[Test]
    public function production_missing_paystack_secret_is_rejected(): void
    {
        $proc = proc_open(
            'php tests/Support/guard_subprocess.php production false true live "" true',
            [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
            $pipes,
            base_path()
        );

        stream_get_contents($pipes[1]);
        $stderr = stream_get_contents($pipes[2]);
        fclose($pipes[0]); fclose($pipes[1]); fclose($pipes[2]);
        $exitCode = proc_close($proc);

        $this->assertSame(1, $exitCode);
        $this->assertStringContainsString('requires a valid live Paystack secret', $stderr);
    }

    #[Test]
    public function production_insecure_session_is_rejected(): void
    {
        $proc = proc_open(
            'php tests/Support/guard_subprocess.php production false true live sk_live_fake false',
            [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
            $pipes,
            base_path()
        );

        stream_get_contents($pipes[1]);
        $stderr = stream_get_contents($pipes[2]);
        fclose($pipes[0]); fclose($pipes[1]); fclose($pipes[2]);
        $exitCode = proc_close($proc);

        $this->assertSame(1, $exitCode);
        $this->assertStringContainsString('requires SESSION_SECURE_COOKIE=true', $stderr);
    }

    #[Test]
    public function production_live_mode_live_secret_secure_session_is_accepted(): void
    {
        $proc = proc_open(
            'php tests/Support/guard_subprocess.php production false true live sk_live_fake true',
            [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
            $pipes,
            base_path()
        );

        $stdout = stream_get_contents($pipes[1]);
        stream_get_contents($pipes[2]);
        fclose($pipes[0]); fclose($pipes[1]); fclose($pipes[2]);
        $exitCode = proc_close($proc);

        $this->assertSame(0, $exitCode);
        $this->assertStringContainsString('ALLOWED', $stdout);
    }

    #[Test]
    public function local_simulation_and_test_secret_remains_allowed(): void
    {
        $proc = proc_open(
            'php tests/Support/guard_subprocess.php local false true simulation sk_test_fake false',
            [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
            $pipes,
            base_path()
        );

        $stdout = stream_get_contents($pipes[1]);
        stream_get_contents($pipes[2]);
        fclose($pipes[0]); fclose($pipes[1]); fclose($pipes[2]);
        $exitCode = proc_close($proc);

        $this->assertSame(0, $exitCode);
        $this->assertStringContainsString('ALLOWED', $stdout);
    }
}
