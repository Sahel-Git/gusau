<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    @include('partials.head')
</head>

<body x-data="{ sidebarOpen: false }" class="min-h-screen bg-white dark:bg-zinc-800">
    @php
        $workspaceContext = app(\App\Contracts\WorkspaceResolverInterface::class)->resolveActiveWorkspace();
        $isBusiness = $workspaceContext->id === \App\Constants\CapabilityName::BUSINESS;
        $sidebarBgClass = $isBusiness ? 'bg-slate-50 dark:bg-slate-900 border-slate-200 dark:border-slate-800' : 'bg-zinc-50 dark:bg-zinc-900 border-zinc-200 dark:border-zinc-700';
    @endphp

    <!-- Sidebar -->
    <flux:sidebar x-show="sidebarOpen" x-transition
        class="border-r {{ $sidebarBgClass }}">
        <button class="lg:hidden focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500" @click="sidebarOpen = false">
            <flux:icon name="x-mark" class="w-6 h-6" />
        </button>

        @auth
            <a href="{{ route('dashboard') }}"
                class="ml-1 flex items-center space-x-2 mb-4 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500" wire:navigate class="focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
        @else
                <a href="{{ route('home') }}" class="ml-1 flex items-center space-x-2 mb-4 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500" wire:navigate>
            @endauth

                <div
                    class="h-8 w-8 rounded-lg bg-sky-600 flex items-center justify-center text-white font-black text-xl shadow-md">
                </div>

                <span class="font-extrabold text-xl tracking-tight text-zinc-900 dark:text-white hidden lg:block">
                    Sahel <span class="text-sky-600 dark:text-sky-400">DigiMart</span>
                </span>
            </a>

            <flux:navlist variant="outline">
                @php
                    $navRegistry = app(\App\Services\NavigationRegistry::class);
                    $navStructure = $navRegistry->getNavigationFor($workspaceContext->id);
                @endphp
                <flux:navlist.group heading="{{ $navStructure['heading'] }}" class="grid">
                    @foreach($navStructure['items'] as $item)
                        <flux:navlist.item 
                            icon="{{ $item['icon'] }}" 
                            :href="Route::has($item['route']) ? route($item['route']) : '#'" 
                            :current="isset($item['match']) ? request()->is($item['match'].'*') : request()->routeIs($item['route'])" 
                            wire:navigate>
                            {{ $item['label'] }}
                        </flux:navlist.item>
                    @endforeach
                </flux:navlist.group>
            </flux:navlist>

            <!-- Desktop User Menu -->
            @auth

                <!-- Here wa the sidebar dropdown -->

            @endauth
    </flux:sidebar>


    <!-- Reusable Workspace Header -->
    @auth
        <x-workspace.header show-sidebar-toggle="true" />
    @endauth

    {{ $slot }}

    @fluxScripts
</body>

</html>