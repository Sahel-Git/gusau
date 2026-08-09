@props(['title', 'icon' => null])

<div class="bg-white dark:bg-zinc-900 rounded-3xl p-6 md:p-8 border border-zinc-200 dark:border-zinc-800 shadow-sm h-full">
    @if($title || $icon)
    <div class="flex items-center gap-3 mb-6">
        @if($icon)
            <div class="w-10 h-10 rounded-xl bg-sky-50 dark:bg-sky-900/30 flex items-center justify-center text-sky-600 dark:text-sky-400">
                {!! $icon !!}
            </div>
        @endif
        @if($title)
            <h3 class="text-xl font-black text-zinc-900 dark:text-white">{{ $title }}</h3>
        @endif
    </div>
    @endif
    
    <div class="space-y-4">
        {{ $slot }}
    </div>
</div>
