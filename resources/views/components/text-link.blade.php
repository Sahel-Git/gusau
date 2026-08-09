<a
    {{ $attributes->merge(['class' => 'underline text-sm decoration-neutral-400 underline-offset-2 duration-300 ease-out hover:decoration-neutral-700 text-neutral-900 dark:text-neutral-200 dark:hover:decoration-neutral-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500']) }}
    wire:navigate
>
    {{ $slot }}
</a>
