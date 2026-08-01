<?php
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.app')] class extends Component {};
?>
<div>
    <div class="flex flex-col gap-6 w-full max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
        <div class="mt-4">
            <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">Store Profile</h1>
            <p class="text-sm text-zinc-500 mt-1">Manage your public store details.</p>
        </div>
        <livewire:shared.store-profile />
    </div>
</div>
