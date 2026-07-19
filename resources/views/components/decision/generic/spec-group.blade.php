@props(['title'])

<div>
    <h3 class="text-2xl font-black text-zinc-900 dark:text-white mb-6">{{ $title }}</h3>
    <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
        {{ $slot }}
    </div>
</div>
