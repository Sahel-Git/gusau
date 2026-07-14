<div class="flex rounded-md shadow-sm">
    @if($attribute->type === 'select')
        <select wire:model="technical_specifications.{{ $attribute->slug }}" class="block w-full rounded-lg border-zinc-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white sm:text-base text-base bg-transparent transition-colors">
            <option value="">Select option</option>
            @if($attribute->options)
                @foreach($attribute->options as $option)
                    <option value="{{ $option }}">{{ $option }}</option>
                @endforeach
            @endif
        </select>
    @elseif($attribute->type === 'boolean')
        <div class="flex items-center h-full mt-2">
            <!-- Professional Tailwind Toggle -->
            <label class="relative inline-flex items-center cursor-pointer">
                <input type="checkbox" wire:model="technical_specifications.{{ $attribute->slug }}" class="sr-only peer">
                <div class="w-11 h-6 bg-zinc-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 dark:peer-focus:ring-indigo-800 rounded-full peer dark:bg-zinc-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-zinc-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-zinc-600 peer-checked:bg-indigo-600"></div>
                <span class="ml-3 text-sm font-medium text-zinc-700 dark:text-zinc-300">Yes / Included</span>
            </label>
        </div>
    @elseif($attribute->type === 'textarea')
        <textarea wire:model="technical_specifications.{{ $attribute->slug }}" rows="2" class="block w-full rounded-lg border-zinc-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white sm:text-base text-base bg-transparent transition-colors" placeholder="Enter details..."></textarea>
    @else
        <input type="{{ $attribute->type === 'number' ? 'number' : 'text' }}" {{ $attribute->type === 'number' ? 'step=any min=0' : '' }} wire:model="technical_specifications.{{ $attribute->slug }}" class="block w-full {{ $attribute->unit ? 'rounded-none rounded-l-lg' : 'rounded-lg' }} border-zinc-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white sm:text-base text-base bg-transparent transition-colors">
        @if($attribute->unit)
            <span class="inline-flex items-center rounded-r-lg border border-l-0 border-zinc-300 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800 px-3 text-zinc-500 sm:text-sm font-semibold">
                {{ $attribute->unit }}
            </span>
        @endif
    @endif
</div>
