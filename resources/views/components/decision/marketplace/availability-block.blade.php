@props(['status'])

@php
    $config = match($status) {
        'available_now', 'available_today' => [
            'color' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400 border border-emerald-100 dark:border-emerald-800',
            'dot' => 'bg-emerald-400',
            'label' => 'Available Now'
        ],
        'available_soon', 'available_this_week' => [
            'color' => 'bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400 border border-blue-100 dark:border-blue-800',
            'dot' => 'bg-blue-400',
            'label' => 'Available This Week'
        ],
        default => [
            'color' => 'bg-zinc-50 text-zinc-700 dark:bg-zinc-900/30 dark:text-zinc-400 border border-zinc-200 dark:border-zinc-800',
            'dot' => 'bg-zinc-400',
            'label' => 'Check Availability'
        ]
    };
@endphp

<div class="shrink-0 flex items-center gap-2 px-3 py-1.5 rounded-full {{ $config['color'] }}">
    <span class="relative flex h-2 w-2">
        <span class="animate-ping absolute inline-flex h-full w-full rounded-full {{ $config['dot'] }} opacity-75"></span>
        <span class="relative inline-flex rounded-full h-2 w-2 {{ $config['dot'] }}"></span>
    </span>
    <span class="text-[10px] font-black uppercase tracking-widest">{{ $config['label'] }}</span>
</div>
