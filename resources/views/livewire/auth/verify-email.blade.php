<?php

use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {
    /**
     * Send an email verification notification to the user.
     */
    public function sendVerification(): void
    {
        if (Auth::user()->hasVerifiedEmail()) {
            $user = Auth::user();

            match ($user->role) {
                'admin' => $this->redirectIntended(default: route('admin.dashboard', absolute: false), navigate: true),
                'vendor' => $this->redirectIntended(default: route('vendor.dashboard', absolute: false), navigate: true),
                default => $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true),
            };

            return;
        }

        Auth::user()->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }

    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>

<div class="flex flex-col gap-8 w-full mt-2">
    <div class="flex flex-col gap-3 text-center">
        <h1 class="text-2xl font-bold tracking-tight text-zinc-950 dark:text-white">Verify Your Email</h1>
        <p class="text-sm text-zinc-500 dark:text-zinc-400 px-2">
            Verify your email address to keep your account secure and receive important updates about your requests, orders, and energy services.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="font-medium text-center text-sm text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-500/10 p-3 rounded-lg">
            {{ __('A secure verification link has been sent to your email address.') }}
        </div>
    @endif

    <div class="flex flex-col items-center justify-between gap-4 mt-2">
        <flux:button wire:click="sendVerification" variant="primary" class="w-full h-11 text-base shadow-sm">
            {{ __('Resend secure verification link') }}
        </flux:button>

        <button
            wire:click="logout"
            type="submit"
            class="text-sm text-zinc-500 dark:text-zinc-400 hover:text-zinc-800 dark:hover:text-zinc-200 underline font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500"
         class="focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
            {{ __('Log out for now') }}
        </button>

        <div class="flex items-center justify-center text-xs text-zinc-500 dark:text-zinc-400 text-center px-4 mt-4">
            Secure. Reliable. Built for Northern Nigeria's energy future.
        </div>
    </div>
</div>
