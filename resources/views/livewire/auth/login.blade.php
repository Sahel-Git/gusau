<?php

use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {
    #[Validate('required|string|email')]
    public string $email = '';

    #[Validate('required|string')]
    public string $password = '';

    public bool $remember = false;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->ensureIsNotRateLimited();

        if (! Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        $user = Auth::user();

        if ($user->status === 'suspended') {
            Auth::logout();
            throw ValidationException::withMessages([
                'email' => 'Your account has been suspended.',
            ]);
        }

        $user->update(['last_login_at' => now()]);

        RateLimiter::clear($this->throttleKey());
        Session::regenerate();

        if (function_exists('activity_log')) {
            activity_log('User Login', "User {$user->email} logged in successfully.");
        }

        match ($user->role) {
            'admin' => $this->redirectIntended(default: route('admin.dashboard', absolute: false), navigate: true),
            'vendor' => $this->redirectIntended(default: route('vendor.dashboard', absolute: false), navigate: true),
            default => $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true),
        };
    }

    /**
     * Ensure the authentication request is not rate limited.
     */
    protected function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout(request()));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => __('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the authentication rate limiting throttle key.
     */
    protected function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->email).'|'.request()->ip());
    }
}; ?>

<div class="flex flex-col gap-8 w-full">
    <div class="flex flex-col gap-3 text-center">
        <h1 class="text-2xl font-bold tracking-tight text-zinc-950 dark:text-white">Welcome Back!</h1>
        <p class="text-sm text-zinc-500 dark:text-zinc-400">
            Sign in to continue your energy journey with SahelEnergy.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="text-center" :status="session('status')" />

    <form wire:submit="login" class="flex flex-col gap-6">
        <!-- Email Address -->
        <flux:input wire:model="email" label="{{ __('Email address') }}" type="email" name="email" required autofocus autocomplete="email" placeholder="email@example.com" />

        <!-- Password -->
        <div class="relative">
            <flux:input
                wire:model="password"
                label="{{ __('Password') }}"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="Password"
            />

            @if (Route::has('password.request'))
                <x-text-link class="absolute right-0 top-0" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </x-text-link>
            @endif
        </div>

        <!-- Remember Me -->
        <flux:checkbox wire:model="remember" label="{{ __('Remember me') }}" />

        <div class="flex flex-col items-center gap-4 mt-2">
            <flux:button variant="primary" type="submit" class="w-full h-11 text-base shadow-sm">{{ __('Log in') }}</flux:button>
            <div class="flex items-center justify-center text-xs text-zinc-500 dark:text-zinc-400 text-center px-4">
                Secure. Reliable. Built for Northern Nigeria's energy future.
            </div>
        </div>
    </form>

    <div class="text-center text-sm text-zinc-600 dark:text-zinc-400 pb-2">
        Don't have an account?
        <x-text-link href="{{ route('register') }}" class="font-semibold">Sign up for free</x-text-link>
    </div>
</div>
