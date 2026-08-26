<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use App\Models\Order;
use App\Observers\OrderObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(\App\Contracts\WorkspaceResolverInterface::class, \App\Services\WorkspaceResolver::class);
        $this->app->singleton(\App\Services\WorkspaceRegistry::class);
        $this->app->singleton(\App\Services\NavigationRegistry::class);
        $this->app->singleton(\App\Services\WorkspaceTransitionService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // ── Production Environment Contract Guards ────────────────────────────────
        // Fail loudly when critical environment expectations are violated in production.
        // Uses raw header()/die() so the Laravel exception handler (which would
        // itself expose a stack trace) is never invoked.
        // Skipped in 'testing' and CLI contexts.
        if ($this->app->environment('production')) {
            $errors = [];

            if (config('app.debug') === true) {
                $errors[] = "APP_DEBUG must be false in a production environment.";
            }

            if (config('services.paystack.mode') === 'simulation') {
                $errors[] = "Production environment cannot run with PAYMENT_MODE=simulation.";
            }

            $paystackSecret = config('services.paystack.secret');
            if (empty($paystackSecret) || !str_starts_with((string)$paystackSecret, 'sk_live_')) {
                $errors[] = "Production environment requires a valid live Paystack secret (sk_live_*).";
            }

            if (config('session.secure') === false) {
                $errors[] = "Production environment requires SESSION_SECURE_COOKIE=true.";
            }

            if (!empty($errors)) {
                $message = "CRITICAL SECURITY ERROR: " . implode(" ", $errors) . " Execution halted.\n";

                if (! $this->app->runningInConsole()) {
                    header('HTTP/1.1 500 Internal Server Error');
                    header('Content-Type: text/plain');
                    die($message);
                }

                fwrite(STDERR, $message);
                exit(1);
            }
        }

        // ── Rate limiters ─────────────────────────────────────────────────────────
        // Each security-sensitive surface gets its own isolated bucket so that
        // abuse on one endpoint does not penalise users on another.

        // Account registration — low ceiling to deter bot account farming.
        RateLimiter::for('register', function (Request $request) {
            return Limit::perHour(10)->by($request->ip());
        });

        // Forgot-password — tight limit to prevent email quota exhaustion
        // and account enumeration via response timing.
        RateLimiter::for('forgot-password', function (Request $request) {
            return Limit::perMinute(3)->by($request->ip());
        });

        // Reset-password — guards against reset token brute-forcing.
        RateLimiter::for('reset-password', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });

        // Checkout initiation — prevents database flooding via repeated pending-order
        // creation (8.5-C pre-inserts orders before Paystack redirect).
        // Per-user limits accommodate legitimate card declines and retries.
        // Per-IP limit provides a secondary guard for unauthenticated or NAT'ed abuse.
        RateLimiter::for('checkout-initiation', function (Request $request) {
            return [
                Limit::perMinute(10)->by($request->user()?->id ?: $request->ip()),
                Limit::perHour(50)->by($request->user()?->id ?: $request->ip()),
                Limit::perMinute(30)->by($request->ip()),
            ];
        });


        Order::observe(OrderObserver::class);
        \App\Models\Listing::observe(\App\Observers\ListingObserver::class);
        \App\Models\Store::observe(\App\Observers\StoreObserver::class);
        \App\Models\ServiceBooking::observe(\App\Observers\ServiceBookingObserver::class);

        \Illuminate\Auth\Notifications\ResetPassword::toMailUsing(function (object $notifiable, string $token) {
            $firstName = $notifiable->first_name ?? null;
            $greeting = $firstName ? "Hello, {$firstName}" : 'Hello,';

            return (new \Illuminate\Notifications\Messages\MailMessage)
                ->subject('Reset Your Password')
                ->greeting($greeting)
                ->line('We received a request to reset the password for your SahelEnergy account.')
                ->action('Reset My Password', url(route('password.reset', [
                    'token' => $token,
                    'email' => $notifiable->getEmailForPasswordReset(),
                ], false)))
                ->line('This secure reset link will expire in 60 minutes.')
                ->line('If you did not request a password reset, you can safely ignore this email. Your account remains secure.')
                ->salutation("Thank you for choosing SahelEnergy.\n\nBuilding trusted energy solutions for homes, businesses, and communities.");
        });

        \Illuminate\Auth\Notifications\VerifyEmail::toMailUsing(function (object $notifiable, string $url) {
            return (new \Illuminate\Notifications\Messages\MailMessage)
                ->subject('Verify Your Email Address')
                ->greeting('Welcome to SahelEnergy.')
                ->line('Please verify your email address to activate your account and receive important updates about your quotes, orders, installers, and energy services.')
                ->action('Verify My Email', $url)
                ->line('This verification helps protect your account and ensures secure communication from SahelEnergy.');
        });
    }
}
