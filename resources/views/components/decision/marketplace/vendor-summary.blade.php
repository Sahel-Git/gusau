@props(['store', 'listing'])

<div class="bg-white dark:bg-zinc-900 rounded-3xl p-6 border border-zinc-200 dark:border-zinc-800 shadow-sm">
    <div class="flex items-center gap-4 mb-6">
        <div class="w-16 h-16 shrink-0 rounded-2xl overflow-hidden bg-indigo-50 dark:bg-indigo-900/30 border border-indigo-100 dark:border-indigo-800 flex items-center justify-center text-indigo-600 dark:text-indigo-400 font-black text-2xl">
            @if($store->logo_path)
                <img src="{{ Storage::url($store->logo_path) }}" alt="{{ $store->name }}" class="w-full h-full object-cover">
            @else
                {{ substr($store->name, 0, 1) }}
            @endif
        </div>
        <div>
            <h4 class="text-lg font-black text-zinc-900 dark:text-white">{{ $store->name }}</h4>
            <div class="flex items-center gap-1.5 mt-1">
                <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <span class="text-sm font-bold text-zinc-700 dark:text-zinc-300">{{ $listing->dynamic_rating_avg ?: $listing->rating_avg ?: 5.0 }}</span>
                <span class="text-xs text-zinc-500">({{ $listing->dynamic_reviews_count ?: $listing->reviews_count ?: 0 }} reviews)</span>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap gap-2 items-center mb-6">
        @php
            $trustState = app(\App\Services\BusinessTrustService::class)->getTrustState($store);
            $activeBadges = $trustState['active_badges'] ?? [];
        @endphp
        @foreach($activeBadges as $badgeInfo)
            <x-decision.marketplace.trust-badge :type="str_replace(' ', '-', strtolower($badgeInfo['badge']))" />
        @endforeach
    </div>

    <a href="{{ route('store.show', $store->slug) }}" class="block w-full py-3 text-center rounded-xl bg-zinc-100 hover:bg-zinc-200 dark:bg-zinc-800 dark:hover:bg-zinc-700 text-sm font-bold text-zinc-900 dark:text-white transition-colors">
        View Storefront
    </a>
</div>
