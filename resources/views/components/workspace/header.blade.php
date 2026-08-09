@props([
    'showSidebarToggle' => false,
])

<flux:header
    class="flex items-center gap-4 px-6 border-b border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 w-full">

    @if ($showSidebarToggle)
        <!-- Mobile Sidebar Toggle -->
        <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />
        <!-- Desktop Sidebar Toggle -->
        <button class="hidden lg:block text-zinc-600 dark:text-zinc-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500" @click="sidebarOpen = !sidebarOpen">
            <flux:icon name="bars-3" class="w-6 h-6" />
        </button>
    @else
        <!-- Logo for Sidebar-Free Workspaces -->
        <a href="{{ route('user.dashboard') }}" class="flex items-center space-x-2 mr-4 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500" wire:navigate>
            <div class="h-8 w-8 rounded-lg bg-sky-600 flex items-center justify-center text-white font-black text-xl shadow-md">
            </div>
            <span class="font-extrabold text-xl tracking-tight text-zinc-900 dark:text-white">
                Sahel <span class="text-sky-600 dark:text-sky-400">DigiMart</span>
            </span>
        </a>
    @endif

    <!-- Search Bar -->
    <div class="flex-1 max-w-md hidden sm:block">
        <input type="text" placeholder="Search..."
            class="w-full px-4 py-2 rounded-lg border border-zinc-300 dark:border-zinc-600 bg-white dark:bg-zinc-800 text-sm focus:outline-none focus:ring-2 focus:ring-sky-500">
    </div>

    <flux:spacer />

    <!-- Icons Section -->
    <div class="flex items-center gap-4">
        
        <livewire:workspace-switcher />

        <!-- Notifications -->
        <livewire:notifications-dropdown />

        <!-- Messages -->
        <button class="relative text-zinc-600 dark:text-zinc-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
            <flux:icon name="chat-bubble-left-right" class="w-5 h-5" />
            <span class="absolute -top-1 -right-1 bg-sky-500 text-white text-xs rounded-full px-1">
                2
            </span>
        </button>

    </div>

    <!-- User Dropdown -->
    <flux:dropdown position="bottom" align="end">
        <flux:profile :name="auth()->user()->name" :initials="auth()->user()->initials()"
            icon-trailing="chevron-down" class="cursor-pointer" />

        <flux:menu class="w-[220px]">
            <flux:menu.radio.group>
                <div class="p-0 text-sm font-normal">
                    <div class="flex items-center gap-2 px-1 py-1.5 text-left text-sm">
                        <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                            <span
                                class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 dark:bg-neutral-700 text-black dark:text-white">
                                {{ auth()->user()->initials() }}
                            </span>
                        </span>

                        <div class="grid flex-1 text-left text-sm leading-tight">
                            <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                            <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                            <span class="text-xs text-gray-500 capitalize">{{ auth()->user()->role }}</span>
                        </div>
                    </div>
                </div>
            </flux:menu.radio.group>

            <flux:menu.separator />

            <flux:menu.item href="{{ route('user.settings.profile') }}" icon="cog" wire:navigate>
                Settings
            </flux:menu.item>

            <flux:menu.separator />

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full text-left">
                    Log Out
                </flux:menu.item>
            </form>
        </flux:menu>
    </flux:dropdown>

</flux:header>
