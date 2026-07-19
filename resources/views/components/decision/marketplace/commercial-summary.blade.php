@props(['price', 'pricingModel' => null, 'stock' => null, 'condition' => null])

<div class="bg-white dark:bg-zinc-900 rounded-3xl p-6 md:p-8 border border-zinc-200 dark:border-zinc-800 shadow-sm flex flex-col h-full">
    <div class="flex items-center justify-between mb-4">
        <h3 class="text-xl font-black text-zinc-900 dark:text-white">Commercial Details</h3>
        @if($stock !== null)
            @if($stock > 0)
                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400">In Stock ({{ $stock }})</span>
            @else
                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-red-50 text-red-700 dark:bg-red-900/30 dark:text-red-400">Out of Stock</span>
            @endif
        @endif
    </div>

    <div class="flex items-end gap-2 mb-6">
        <span class="text-3xl font-black text-emerald-600 dark:text-emerald-400">₦{{ number_format((float) $price, 0) }}</span>
        @if($pricingModel)
            <span class="text-sm font-bold text-zinc-500 mb-1">/ {{ $pricingModel }}</span>
        @endif
    </div>

    @if($condition)
        <div class="flex items-center gap-2 mb-4 text-sm font-semibold text-zinc-700 dark:text-zinc-300">
            <svg class="w-5 h-5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Condition: {{ $condition }}
        </div>
    @endif

    <div class="mt-auto pt-6 border-t border-zinc-100 dark:border-zinc-800/50">
        {{ $slot }}
    </div>
</div>
