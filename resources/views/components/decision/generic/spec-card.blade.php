@props(['label', 'value', 'unit' => null])

<div class="bg-zinc-50 dark:bg-zinc-900/50 p-6 rounded-3xl border border-zinc-200 dark:border-zinc-800 flex flex-col justify-center text-center h-full">
    <div class="text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-2">{{ $label }}</div>
    <div class="text-lg font-bold text-zinc-900 dark:text-white">{{ $value }}{{ $unit ? ' ' . $unit : '' }}</div>
</div>
