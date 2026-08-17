@extends('user.layouts.workspace')

@section('content')
<div class="max-w-4xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
    <div class="mb-6 flex items-center justify-between">
        <a href="{{ route('user.quotes.index') }}" class="text-sm font-medium text-sky-600 hover:text-sky-500 dark:text-sky-400 dark:hover:text-sky-300 flex items-center gap-1 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 transition-all duration-300">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
            Back to Requests
        </a>
    </div>

    <div class="bg-white dark:bg-zinc-900 rounded-3xl shadow-sm border border-zinc-200 dark:border-zinc-800 p-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between border-b border-zinc-200 dark:border-zinc-800 pb-6 mb-6">
            <div>
                <h1 class="text-3xl font-extrabold text-zinc-900 dark:text-white mb-2">{{ $quoteRequest->title }}</h1>
                <p class="text-sm text-zinc-500 dark:text-zinc-400 flex items-center gap-2">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    {{ $quoteRequest->location ?? 'Not specified' }}
                    <span class="mx-2">&bull;</span>
                    Created {{ $quoteRequest->created_at->format('M d, Y') }}
                </p>
            </div>
            <div class="mt-4 md:mt-0 flex flex-col items-end">
                @php
                    $statusColors = [
                        'pending' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-500/20 dark:text-yellow-400',
                        'active' => 'bg-sky-100 text-sky-800 dark:bg-sky-500/20 dark:text-sky-400',
                        'closed' => 'bg-green-100 text-green-800 dark:bg-green-500/20 dark:text-green-400',
                        'cancelled' => 'bg-zinc-100 text-zinc-800 dark:bg-zinc-500/20 dark:text-zinc-400',
                        'expired' => 'bg-red-100 text-red-800 dark:bg-red-500/20 dark:text-red-400',
                    ];
                    $colorClass = $statusColors[$quoteRequest->status] ?? 'bg-zinc-100 text-zinc-800';
                @endphp
                <span class="px-3 py-1 text-sm rounded-full {{ $colorClass }} capitalize font-semibold mb-2">
                    {{ $quoteRequest->status }}
                </span>
                <span class="text-sm font-medium text-zinc-600 dark:text-zinc-400 bg-zinc-100 dark:bg-zinc-800 px-3 py-1 rounded-full">
                    {{ $quoteRequest->responses_count }} Vendor Response{{ $quoteRequest->responses_count !== 1 ? 's' : '' }}
                </span>
            </div>
        </div>

        <div class="space-y-6">
            <h2 class="text-xl font-bold text-zinc-900 dark:text-white">Project Details</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-zinc-50 dark:bg-zinc-800/50 p-4 rounded-xl border border-zinc-100 dark:border-zinc-800">
                    <span class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase mb-1">Customer Type</span>
                    <span class="text-base font-medium text-zinc-900 dark:text-white capitalize">
                        {{ $quoteRequest->details['customer_type'] ?? 'Not specified' }}
                    </span>
                </div>
                
                <div class="bg-zinc-50 dark:bg-zinc-800/50 p-4 rounded-xl border border-zinc-100 dark:border-zinc-800">
                    <span class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase mb-1">Estimated Budget</span>
                    <span class="text-base font-medium text-zinc-900 dark:text-white">
                        {{ $quoteRequest->details['budget'] ?? 'Not specified' }}
                    </span>
                </div>
            </div>

            <div class="bg-zinc-50 dark:bg-zinc-800/50 p-5 rounded-xl border border-zinc-100 dark:border-zinc-800">
                <span class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase mb-2">Full Description</span>
                <div class="text-base text-zinc-700 dark:text-zinc-300 whitespace-pre-wrap">
                    {{ $quoteRequest->details['description'] ?? 'No description provided.' }}
                </div>
            </div>
        </div>
    </div>

    {{-- Received Quotations --}}
    <div class="mt-8 bg-white dark:bg-zinc-900 rounded-3xl shadow-sm border border-zinc-200 dark:border-zinc-800 p-8">
        <h2 class="text-xl font-bold text-zinc-900 dark:text-white mb-6">Received Quotations</h2>

        @if($quoteRequest->responses->isEmpty())
            <p class="text-sm text-zinc-500 dark:text-zinc-400 italic">Awaiting bids from qualified vendors...</p>
        @else
            <div class="space-y-6">
                @foreach($quoteRequest->responses as $response)
                    @php
                        $vendorStore = $response->vendor->store ?? null;
                    @endphp
                    <div class="p-6 rounded-2xl bg-zinc-50 dark:bg-zinc-800/40 border border-zinc-150 dark:border-zinc-800 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <div class="space-y-2">
                            <div class="flex items-center gap-2.5 flex-wrap">
                                @if($vendorStore)
                                    <a href="{{ route('store.show', $vendorStore->slug) }}" class="font-extrabold text-base text-sky-650 hover:underline">
                                        {{ $vendorStore->name }}
                                    </a>
                                @else
                                    <span class="font-extrabold text-base text-zinc-900 dark:text-white">
                                        {{ $response->vendor->name }}
                                    </span>
                                @endif

                                {{-- Trust Badges --}}
                                @if($vendorStore)
                                    @php
                                        $tsState = app(\App\Services\BusinessTrustService::class)->getTrustState($vendorStore);
                                        $activeBadges = $tsState['active_badges'] ?? [];
                                    @endphp
                                    @foreach($activeBadges as $badgeInfo)
                                        <x-decision.marketplace.trust-badge :type="str_replace(' ', '-', strtolower($badgeInfo['badge']))" />
                                    @endforeach
                                @endif
                            </div>

                            <p class="text-xs text-zinc-650 dark:text-zinc-400 leading-relaxed max-w-2xl">
                                {{ $response->details['message'] ?? $response->details['description'] ?? 'No response message provided.' }}
                            </p>
                        </div>

                        <div class="text-left md:text-right shrink-0">
                            <span class="block text-xs font-bold text-zinc-500 uppercase">Proposed Price</span>
                            <span class="text-xl font-black text-emerald-600">₦{{ number_format($response->price, 0) }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
