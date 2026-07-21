<?php

use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {
    #[Locked]
    public string $token = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Mount the component.
     */
    public function mount(string $token): void
    {
        $this->token = $token;

        $this->email = request()->string('email');
    }

    /**
     * Reset the password for the given user.
     */
    public function resetPassword(): void
    {
        $this->validate([
            'token' => ['required'],
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        // Here we will attempt to reset the user's password. If it is successful we
        // will update the password on an actual user model and persist it to the
        // database. Otherwise we will parse the error and return the response.
        $status = Password::reset(
            $this->only('email', 'password', 'password_confirmation', 'token'),
            function ($user) {
                $user->update([
                    'password' => Hash::make($this->password)
                ]);
            }
        );

        // If the password was successfully reset, we will redirect the user back to
        // the application's home authenticated view. If there is an error we can
        // redirect them back to where they came from with their error message.
        if ($status != Password::PasswordReset) {
            $this->addError('email', __($status));

            return;
        }

        Session::flash('status', __($status));

        $this->redirectRoute('login', navigate: true);
    }
}; ?>

<div class="flex flex-col gap-8 w-full">
    <div class="flex flex-col gap-3 text-center">
        <h1 class="text-2xl font-bold tracking-tight text-zinc-950 dark:text-white">Reset Password</h1>
        <p class="text-sm text-zinc-500 dark:text-zinc-400 px-2">
            Please create a secure new password for your SahelEnergy account.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="text-center" :status="session('status')" />

    <form wire:submit="resetPassword" class="flex flex-col gap-6">
        <!-- Email Address -->
        <div class="grid gap-2">
            <flux:input wire:model="email" id="email" label="{{ __('Email Address') }}" type="email" name="email" required autocomplete="email" />
        </div>

        <!-- Password -->
        <div class="grid gap-2">
            <flux:input
                wire:model="password"
                id="password"
                label="{{ __('New Password') }}"
                type="password"
                name="password"
                required
                autocomplete="new-password"
                placeholder="Create a strong password"
                description="Use at least 8 characters with a mix of letters and numbers."
            />
        </div>

        <!-- Confirm Password -->
        <div class="grid gap-2">
            <flux:input
                wire:model="password_confirmation"
                id="password_confirmation"
                label="{{ __('Confirm Password') }}"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
                placeholder="Re-enter your new password"
            />
        </div>

        <div class="flex flex-col items-center gap-4 mt-2">
            <flux:button type="submit" variant="primary" class="w-full h-11 text-base shadow-sm">
                {{ __('Reset secure password') }}
            </flux:button>
            <div class="flex items-center justify-center text-xs text-zinc-500 dark:text-zinc-400 text-center px-4">
                Secure. Reliable. Built for Northern Nigeria's energy future.
            </div>
        </div>
    </form>
</div>
