<?php

namespace App\Providers;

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
        \Illuminate\Support\Facades\Event::listen(
            \App\Events\QuoteRequestSubmitted::class,
            \App\Listeners\SendQuoteRequestNotification::class
        );
        \Illuminate\Support\Facades\Event::listen(
            \App\Events\QuoteResponseSubmitted::class,
            \App\Listeners\SendQuoteResponseNotification::class
        );

        Order::observe(OrderObserver::class);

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
