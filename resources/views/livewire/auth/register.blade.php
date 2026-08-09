<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {
    public string $first_name = '';
    public string $last_name = '';
    public string $email = '';
    public string $phone_number = '';
    public string $state = '';
    public string $lga = '';
    public string $password = '';
    public string $password_confirmation = '';
    public bool $terms = false;

    protected function normalizePhoneNumber(string $phone): string
    {
        $phone = trim($phone);
        $phone = preg_replace('/[\s\-\(\)]+/', '', $phone);
        
        if (preg_match('/^0([789][01]\d{8})$/', $phone, $matches)) {
            return '+234' . $matches[1];
        }
        
        return $phone;
    }

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $this->phone_number = $this->normalizePhoneNumber($this->phone_number);

        $validated = $this->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'phone_number' => ['required', 'string', 'regex:/^\+234[789][01]\d{8}$/', 'unique:' . User::class],
            'state' => ['required', 'string'],
            'lga' => ['required', 'string'],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
            'terms' => ['accepted'],
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['terms_accepted_at'] = now();
        $validated['role'] = 'user';
        unset($validated['terms']);

        $user = User::create($validated);

        try {
            event(new Registered($user));
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Registration email failed: ' . $e->getMessage());
        }

        Auth::login($user);

        $this->redirect(route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="flex flex-col gap-8 w-full">
    <!-- Header & Benefits -->
    <div class="flex flex-col gap-4 text-center">
        <h1 class="text-2xl font-bold tracking-tight text-zinc-950 dark:text-white">Join SahelEnergy</h1>
        <p class="text-sm text-zinc-500 dark:text-zinc-400">
            Get reliable access to trusted energy products and professionals.
        </p>
        <div class="bg-amber-50/50 dark:bg-amber-500/5 rounded-xl p-4 text-sm text-left border border-amber-100 dark:border-amber-500/10 text-amber-800 dark:text-amber-200/80">
            <ul class="space-y-1.5 flex flex-col items-center sm:items-start text-xs font-medium">
                <li class="flex items-center gap-2"><flux:icon.check-circle class="size-4 text-amber-500" /> Discover trusted solar solutions.</li>
                <li class="flex items-center gap-2"><flux:icon.check-circle class="size-4 text-amber-500" /> Request reliable quotations.</li>
                <li class="flex items-center gap-2"><flux:icon.check-circle class="size-4 text-amber-500" /> Currently serving <span class="font-bold text-amber-600 dark:text-amber-400">Sokoto & Zamfara</span>.</li>
            </ul>
        </div>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="text-center" :status="session('status')" />

    <form wire:submit="register" class="flex flex-col gap-8">
        
        <!-- Personal Information Section -->
        <div class="flex flex-col gap-4">
            <h2 class="text-sm font-semibold text-zinc-900 dark:text-zinc-100 flex items-center gap-2">
                <flux:icon.user class="size-4 text-zinc-400" /> Personal Details
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <flux:input wire:model="first_name" id="first_name" label="{{ __('First Name') }}" type="text" name="first_name" required autofocus autocomplete="given-name" placeholder="E.g. Musa" />
                <flux:input wire:model="last_name" id="last_name" label="{{ __('Last Name') }}" type="text" name="last_name" required autocomplete="family-name" placeholder="E.g. Bello" />
            </div>
            
            <div class="grid gap-2">
                <flux:input wire:model="email" id="email" label="{{ __('Email Address') }}" type="email" name="email" required autocomplete="email" placeholder="email@example.com" />
            </div>
        </div>
        
        <flux:separator />

        <!-- Contact & Location Section -->
        <div class="flex flex-col gap-4">
            <h2 class="text-sm font-semibold text-zinc-900 dark:text-zinc-100 flex items-center gap-2">
                <flux:icon.map-pin class="size-4 text-zinc-400" /> Contact & Location
            </h2>
            <div class="grid gap-2">
                <flux:input wire:model="phone_number" id="phone_number" label="{{ __('Phone Number') }}" type="tel" name="phone_number" required autocomplete="tel" placeholder="0803XXXXXXX" description="Enter any valid Nigerian format. We'll secure and format it automatically." />
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <flux:select wire:model.live="state" label="{{ __('State') }}" placeholder="Select MVP State..." required>
                    @foreach(array_keys(config('locations.states', [])) as $s)
                        <flux:select.option value="{{ $s }}">{{ $s }}</flux:select.option>
                    @endforeach
                </flux:select>

                <flux:select wire:model="lga" label="{{ __('LGA') }}" placeholder="Select Official LGA..." required>
                    @if($state && config("locations.states.{$state}"))
                        @foreach(config("locations.states.{$state}") as $l)
                            <flux:select.option value="{{ $l }}">{{ $l }}</flux:select.option>
                        @endforeach
                    @endif
                </flux:select>
            </div>
        </div>

        <flux:separator />

        <!-- Security Section -->
        <div class="flex flex-col gap-4">
            <h2 class="text-sm font-semibold text-zinc-900 dark:text-zinc-100 flex items-center gap-2">
                <flux:icon.shield-check class="size-4 text-zinc-400" /> Account Security
            </h2>
            <div class="grid gap-2">
                <flux:input
                    wire:model="password"
                    id="password"
                    label="{{ __('Password') }}"
                    type="password"
                    name="password"
                    required
                    autocomplete="new-password"
                    placeholder="Create a strong password"
                    description="Use at least 8 characters with a mix of letters and numbers."
                />
            </div>

            <div class="grid gap-2">
                <flux:input
                    wire:model="password_confirmation"
                    id="password_confirmation"
                    label="{{ __('Confirm Password') }}"
                    type="password"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                    placeholder="Re-enter your password"
                />
            </div>
        </div>

        <!-- Terms Acceptance -->
        <div class="bg-zinc-50 dark:bg-zinc-900/50 p-4 rounded-xl border border-zinc-200/50 dark:border-zinc-800/50 flex items-start gap-3">
            <div class="mt-0.5">
                <flux:checkbox wire:model="terms" id="terms" required />
            </div>
            <label for="terms" class="text-sm text-zinc-700 dark:text-zinc-300 leading-relaxed cursor-pointer">
                By creating your account, you agree to our 
                <a href="{{ route('cms.terms-and-conditions') }}" target="_blank" class="text-amber-600 hover:underline font-medium dark:text-amber-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 transition-all duration-300">Terms of Service</a> 
                and 
                <a href="{{ route('cms.privacy-policy') }}" target="_blank" class="text-amber-600 hover:underline font-medium dark:text-amber-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 transition-all duration-300">Privacy Policy</a>.
            </label>
        </div>

        <div class="flex flex-col items-center gap-3 mt-2">
            <flux:button type="submit" variant="primary" class="w-full h-11 text-base shadow-sm">
                {{ __('Create My Free Account') }}
            </flux:button>
            <div class="flex items-center justify-center gap-1.5 text-xs text-zinc-500 dark:text-zinc-400">
                <flux:icon.lock-closed class="size-3.5 text-emerald-500" /> Your connection and data are securely encrypted.
            </div>
        </div>
    </form>

    <div class="text-center text-sm text-zinc-600 dark:text-zinc-400 pb-2">
        Already have an account?
        <x-text-link href="{{ route('login') }}" class="font-semibold">Log in securely</x-text-link>
    </div>
</div>
