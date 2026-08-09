<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-slate-50 antialiased dark:bg-neutral-950 relative overflow-x-hidden selection:bg-amber-500/30">
        <!-- Subtle Energy/Solar Background Glow -->
        <div class="pointer-events-none absolute inset-0 flex justify-center opacity-40 dark:opacity-20 z-0">
            <div class="h-[600px] w-[800px] rounded-full bg-linear-to-b from-amber-400/40 via-orange-300/10 to-transparent blur-3xl translate-y-[-30%]"></div>
        </div>

        <div class="relative z-10 flex min-h-svh flex-col items-center justify-center gap-6 p-6 md:p-10">
            <div class="flex w-full max-w-md flex-col gap-2 bg-white/80 dark:bg-neutral-900/80 backdrop-blur-xl p-8 rounded-3xl shadow-[0_8px_40px_rgb(0,0,0,0.04)] dark:shadow-[0_8px_40px_rgb(0,0,0,0.2)] border border-black/5 dark:border-white/5">
                <a href="{{ route('home') }}" class="flex flex-col items-center gap-2 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500" wire:navigate>
                    <x-auth.logo />
                    <span class="sr-only">{{ config('app.name', 'SahelEnergy') }}</span>
                </a>
                <div class="flex flex-col gap-6 w-full">
                    {{ $slot }}
                </div>
            </div>
        </div>
        @fluxScripts
    </body>
</html>
