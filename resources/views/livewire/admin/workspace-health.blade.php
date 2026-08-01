<?php

use Livewire\Volt\Component;

new class extends Component {
    public $components = [
        ['name' => 'Dashboard Framework', 'legacy' => 'vendor.dashboard', 'business' => 'business.dashboard', 'status' => 'Pending'],
        ['name' => 'Listings / Products', 'legacy' => 'vendor.listings', 'business' => 'business.products', 'status' => 'Pending'],
        ['name' => 'Orders', 'legacy' => 'vendor.orders', 'business' => 'business.orders', 'status' => 'Pending'],
        ['name' => 'Quotes', 'legacy' => 'vendor.quotes', 'business' => 'business.quotes', 'status' => 'Pending'],
        ['name' => 'Wallet / Payments', 'legacy' => 'vendor.wallet', 'business' => 'business.wallet', 'status' => 'Pending'],
        ['name' => 'Analytics', 'legacy' => 'vendor.analytics', 'business' => 'business.analytics', 'status' => 'Pending'],
        ['name' => 'Store Profile', 'legacy' => 'vendor.store-profile', 'business' => 'business.store', 'status' => 'Pending'],
        ['name' => 'Settings', 'legacy' => 'vendor.settings', 'business' => 'business.settings', 'status' => 'Pending'],
    ];

    public function getMigrationProgressProperty()
    {
        $total = count($this->components);
        $completed = collect($this->components)->where('status', 'Completed')->count();
        
        return $total > 0 ? round(($completed / $total) * 100) : 0;
    }
};
?>

<div>
    <flux:heading size="xl" level="1" class="mb-6">Workspace Health & Migration</flux:heading>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <flux:card>
            <flux:heading size="sm" class="mb-2">Migration Progress</flux:heading>
            <div class="text-3xl font-bold text-zinc-900 dark:text-white">{{ $this->migrationProgress }}%</div>
            <div class="w-full bg-zinc-200 dark:bg-zinc-700 rounded-full h-2 mt-4">
                <div class="bg-indigo-600 h-2 rounded-full" style="width: {{ $this->migrationProgress }}%"></div>
            </div>
        </flux:card>

        <flux:card>
            <flux:heading size="sm" class="mb-2">Feature Parity</flux:heading>
            <div class="text-3xl font-bold text-green-600">Strict</div>
            <p class="text-sm text-zinc-500 mt-2">All migrated modules must pass the feature parity checklist.</p>
        </flux:card>

        <flux:card>
            <flux:heading size="sm" class="mb-2">Legacy Status</flux:heading>
            <div class="text-3xl font-bold text-blue-600">Parallel</div>
            <p class="text-sm text-zinc-500 mt-2">Vendor routes remain operational during Phase 6.</p>
        </flux:card>
    </div>

    <flux:card>
        <flux:heading size="md" class="mb-4">Component Migration Registry</flux:heading>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-zinc-600 dark:text-zinc-400">
                <thead class="bg-zinc-50 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300">
                    <tr>
                        <th class="px-4 py-3 font-semibold rounded-tl-lg">Component</th>
                        <th class="px-4 py-3 font-semibold">Legacy Route</th>
                        <th class="px-4 py-3 font-semibold">Business Route</th>
                        <th class="px-4 py-3 font-semibold rounded-tr-lg">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                    @foreach($components as $component)
                    <tr>
                        <td class="px-4 py-3 font-medium text-zinc-900 dark:text-white">{{ $component['name'] }}</td>
                        <td class="px-4 py-3"><code class="text-xs bg-zinc-100 dark:bg-zinc-800 px-2 py-1 rounded">{{ $component['legacy'] }}</code></td>
                        <td class="px-4 py-3"><code class="text-xs bg-zinc-100 dark:bg-zinc-800 px-2 py-1 rounded">{{ $component['business'] }}</code></td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                {{ $component['status'] === 'Completed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ $component['status'] }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </flux:card>
</div>
