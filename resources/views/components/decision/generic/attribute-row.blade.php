@props(['label', 'value', 'unit' => null])

<div class="flex items-center justify-between py-3 border-b border-zinc-100 dark:border-zinc-800/50 last:border-0">
    <span class="text-sm text-zinc-500 dark:text-zinc-400">{{ $label }}</span>
    <span class="text-sm font-bold text-zinc-900 dark:text-white text-right">
        {{ is_array($value) ? implode(', ', $value) : $value }}{{ $unit ? ' ' . $unit : '' }}
    </span>
</div>
