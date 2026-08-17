<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    @include('partials.head')
</head>

<body class="min-h-screen bg-white dark:bg-zinc-800">
    @auth
        <x-workspace.header :show-sidebar-toggle="false" />
    @endauth

    <flux:main>
        {{ $slot ?? '' }}
        @yield('content')
    </flux:main>

    @fluxScripts
</body>

</html>