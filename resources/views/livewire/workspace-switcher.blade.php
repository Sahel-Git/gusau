<?php

use Livewire\Volt\Component;
use App\Contracts\WorkspaceResolverInterface;
use App\Services\WorkspaceRegistry;
use App\Services\WorkspaceTransitionService;
use Illuminate\Support\Facades\Auth;

new class extends Component {
    public $activeWorkspace;
    public $activeName;
    public $activeIcon;
    public $workspaces = [];
    public $isSwitching = false;

    public function mount(WorkspaceResolverInterface $resolver, WorkspaceRegistry $registry)
    {
        $context = $resolver->resolveActiveWorkspace();
        $this->activeWorkspace = $context->id;
        
        $activeConfig = $registry->getWorkspace($context->id);
        $this->activeName = $activeConfig['name'] ?? 'Workspace';
        $this->activeIcon = $activeConfig['icon'] ?? 'globe-alt';

        $this->workspaces = $registry->getAvailableWorkspacesForUser(Auth::user());
    }

    public function switchWorkspace($workspaceId, WorkspaceRegistry $registry)
    {
        $this->isSwitching = true;
        
        // Use Transition Service
        app(WorkspaceTransitionService::class)->transition($workspaceId);
        
        $workspace = $registry->getWorkspace($workspaceId);
        $name = $workspace ? $workspace['name'] : 'Workspace';
        $url = $workspace ? route($workspace['destination_route']) : route('user.dashboard');
        
        $this->dispatch('workspace-switch-initiated', 
            workspaceId: $workspaceId,
            name: $name,
            url: $url
        );
    }
};
?>

<div>
    @if(config('features.workspace_switcher_enabled') && auth()->check() && count($workspaces) > 1)
        <!-- Transition Overlay -->
        <div 
            x-data="{ isSwitching: @entangle('isSwitching'), targetName: '' }"
            @workspace-switch-initiated.window="
                targetName = $event.detail.name;
                setTimeout(() => {
                    window.location.href = $event.detail.url;
                }, 500);
            "
            x-show="isSwitching"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            class="fixed inset-0 z-[100] flex items-center justify-center bg-white/90 dark:bg-zinc-900/90 backdrop-blur-sm"
            style="display: none;"
        >
            <div class="text-center">
                <flux:icon name="arrow-path" class="w-12 h-12 text-sky-600 animate-spin mx-auto mb-4" />
                <h3 class="text-xl font-semibold text-zinc-900 dark:text-white" x-text="'Opening ' + targetName + '...'"></h3>
            </div>
        </div>

        <flux:dropdown position="bottom" align="end">
            <button class="flex items-center gap-2 px-3 py-1.5 rounded-md hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                <flux:icon name="{{ $activeIcon }}" class="w-5 h-5 text-zinc-500" />
                <span class="text-sm font-medium hidden sm:inline-block">
                    {{ $activeName }}
                </span>
                <flux:icon name="chevron-down" class="w-4 h-4 text-zinc-400" />
            </button>

            <flux:menu class="w-56">
                @foreach($workspaces as $workspace)
                    <flux:menu.item 
                        wire:click="switchWorkspace('{{ $workspace['id'] }}')" 
                        icon="{{ $workspace['icon'] }}"
                        class="{{ $activeWorkspace === $workspace['id'] ? 'bg-zinc-100 dark:bg-zinc-800' : '' }}"
                    >
                        {{ $workspace['name'] }}
                        @if($activeWorkspace === $workspace['id'])
                            <span class="ml-auto flex h-2 w-2 rounded-full bg-sky-500"></span>
                        @endif
                    </flux:menu.item>
                @endforeach
            </flux:menu>
        </flux:dropdown>
    @endif
</div>
