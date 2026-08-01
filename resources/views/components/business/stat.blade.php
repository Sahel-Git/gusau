@props([
    'title',
    'value',
    'icon',
    'iconColor' => 'emerald',
    'subtitle' => null,
])

<div class="flex flex-col gap-2 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 relative overflow-hidden group">
    <div class="absolute -right-6 -top-6 h-24 w-24 rounded-full bg-{{ $iconColor }}-500/10 transition-transform group-hover:scale-150 duration-500 ease-out"></div>
    <div class="flex items-center justify-between">
        <h3 class="text-sm font-medium text-zinc-500 dark:text-zinc-400">{{ $title }}</h3>
        <svg class="h-5 w-5 text-{{ $iconColor }}-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            {{ $icon }}
        </svg>
    </div>
    <p class="text-3xl font-bold text-zinc-900 dark:text-white">{!! $value !!}</p>
    @if($subtitle)
        <div class="mt-2 text-xs text-zinc-500">{!! $subtitle !!}</div>
    @endif
</div>
