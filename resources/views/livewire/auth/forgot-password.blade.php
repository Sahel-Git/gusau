<?php

use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {
    public string $email = '';

    /**
     * Send a password reset link to the provided email address.
     */
    public function sendPasswordResetLink(): void
    {
        $this->validate([
            'email' => ['required', 'string', 'email'],
        ]);

        Password::sendResetLink($this->only('email'));

        session()->flash('status', __('A reset link will be sent if the account exists.'));
    }
}; ?>

<div class="flex flex-col gap-8 w-full">
    <div class="flex flex-col gap-3 text-center">
        <h1 class="text-2xl font-bold tracking-tight text-zinc-950 dark:text-white">Forgot Password?</h1>
        <p class="text-sm text-zinc-500 dark:text-zinc-400 px-2">
            Let's get you back into your account. Enter your email address and we'll send you a secure password reset link.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="text-center" :status="session('status')" />

    <form wire:submit="sendPasswordResetLink" class="flex flex-col gap-6">
        <!-- Email Address -->
        <div class="grid gap-2">
            <flux:input wire:model="email" label="{{ __('Email Address') }}" type="email" name="email" required autofocus placeholder="email@example.com" />
        </div>

        <div class="flex flex-col items-center gap-4 mt-2">
            <flux:button variant="primary" type="submit" class="w-full h-11 text-base shadow-sm">{{ __('Email secure reset link') }}</flux:button>
            <div class="flex items-center justify-center text-xs text-zinc-500 dark:text-zinc-400 text-center px-4">
                Secure. Reliable. Built for Northern Nigeria's energy future.
            </div>
        </div>
    </form>

    <div class="text-center text-sm text-zinc-600 dark:text-zinc-400 pb-2">
        Or, return to
        <x-text-link href="{{ route('login') }}" class="font-semibold">log in</x-text-link>
    </div>
</div>
