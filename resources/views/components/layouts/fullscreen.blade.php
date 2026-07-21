<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-slate-50 antialiased dark:bg-neutral-950 relative overflow-x-hidden selection:bg-amber-500/30">
        {{ $slot }}
        @fluxScripts
    </body>
</html>
