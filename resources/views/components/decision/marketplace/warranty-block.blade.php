@props(['warranty' => null])

@if($warranty && $warranty !== 'No Warranty' && $warranty !== 'None')
<div class="bg-emerald-50 dark:bg-emerald-900/10 rounded-2xl p-4 sm:p-6 border border-emerald-100 dark:border-emerald-800/30 flex items-center gap-4">
    <div class="w-12 h-12 rounded-full bg-emerald-100 dark:bg-emerald-900/50 flex items-center justify-center shrink-0">
        <svg class="w-6 h-6 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
    </div>
    <div>
        <h4 class="text-sm font-black text-emerald-900 dark:text-emerald-400 uppercase tracking-widest mb-1">Warranty Protection</h4>
        <div class="text-base font-bold text-emerald-700 dark:text-emerald-300">{{ $warranty }}</div>
    </div>
</div>
@endif
