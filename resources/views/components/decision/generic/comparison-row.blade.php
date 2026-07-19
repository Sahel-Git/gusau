@props(['label', 'values' => []])

<div class="flex items-center border-b border-zinc-100 dark:border-zinc-800/50 py-4 last:border-0 hover:bg-zinc-50 dark:hover:bg-zinc-900/30 transition-colors px-2 rounded-lg">
    <div class="w-1/3 sm:w-1/4 shrink-0 pr-4">
        <span class="text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">{{ $label }}</span>
    </div>
    
    <div class="flex-1 flex gap-4 overflow-x-auto no-scrollbar snap-x">
        @foreach($values as $value)
            <div class="flex-1 min-w-[140px] snap-center">
                <span class="text-sm font-semibold text-zinc-900 dark:text-white block truncate">
                    {{ $value }}
                </span>
            </div>
        @endforeach
    </div>
</div>
