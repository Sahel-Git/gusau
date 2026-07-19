@props(['responseTime' => null, 'duration' => null])

<div class="bg-indigo-50 dark:bg-indigo-900/10 rounded-2xl p-6 border border-indigo-100 dark:border-indigo-800/30">
    <h4 class="text-sm font-black text-indigo-900 dark:text-indigo-400 mb-4 uppercase tracking-widest">Project Timeline</h4>
    
    <div class="space-y-4">
        @if($responseTime)
        <div class="flex items-start gap-3">
            <div class="w-8 h-8 rounded-full bg-indigo-100 dark:bg-indigo-900/50 flex items-center justify-center shrink-0 mt-0.5">
                <svg class="w-4 h-4 text-indigo-600 dark:text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <div class="text-xs font-bold text-indigo-400 uppercase tracking-wider mb-1">Response Time</div>
                <div class="text-sm font-semibold text-indigo-900 dark:text-indigo-300">{{ $responseTime }}</div>
            </div>
        </div>
        @endif
        
        @if($duration)
        <div class="flex items-start gap-3">
            <div class="w-8 h-8 rounded-full bg-indigo-100 dark:bg-indigo-900/50 flex items-center justify-center shrink-0 mt-0.5">
                <svg class="w-4 h-4 text-indigo-600 dark:text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
            <div>
                <div class="text-xs font-bold text-indigo-400 uppercase tracking-wider mb-1">Estimated Duration</div>
                <div class="text-sm font-semibold text-indigo-900 dark:text-indigo-300">{{ $duration }}</div>
            </div>
        </div>
        @endif
    </div>
</div>
