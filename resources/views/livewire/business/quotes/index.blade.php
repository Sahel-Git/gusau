<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Models\QuoteRequest;
use App\Services\BusinessContext;
use Illuminate\Support\Facades\Auth;

new #[Layout('components.layouts.app')] class extends Component {
    public $routePrefix = 'business.quotes';
    public bool $hasStore = false;

    public function mount()
    {
        $context = new BusinessContext(Auth::user());
        $state = $context->getState();
        $this->hasStore = $state->hasStore;
    }

    public function getQuoteRequestsProperty()
    {
        return QuoteRequest::where('status', 'pending')
            ->latest()
            ->get();
    }
}; ?>

<div class="flex flex-col gap-6 w-full max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 border-b border-zinc-200 dark:border-zinc-800 pb-5">
        <div>
            <h1 class="text-3xl font-extrabold tracking-tight text-zinc-900 dark:text-white">
                Quote Centre
            </h1>
            <p class="text-sm text-zinc-500 mt-1">Review open quote requests and submit proposals to clients.</p>
        </div>
    </div>

    @if(!$hasStore)
        {{-- Info Banner for users without a store --}}
        <div class="rounded-2xl border border-amber-200 dark:border-amber-900/50 bg-amber-50 dark:bg-amber-950/10 p-5 flex items-start gap-4 shadow-sm">
            <div class="flex-shrink-0 h-10 w-10 rounded-full bg-amber-100 dark:bg-amber-900/30 flex items-center justify-center text-amber-600 dark:text-amber-400">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            <div class="flex-1">
                <h3 class="text-sm font-bold text-amber-900 dark:text-amber-200">Store Profile Required</h3>
                <p class="text-xs text-amber-700 dark:text-amber-400 mt-1">
                    You can browse the open quote requests below, but you must complete your Store Profile before you can respond with proposals.
                </p>
                <div class="mt-3">
                    <a href="{{ route('business.store') }}" wire:navigate class="text-xs font-semibold text-amber-900 dark:text-amber-200 underline hover:no-underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 transition-all duration-300">
                        Set up Store Profile &rarr;
                    </a>
                </div>
            </div>
        </div>
    @endif

    {{-- Notification Messages --}}
    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 dark:bg-emerald-950/20 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800/30 font-medium text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 rounded-xl bg-red-50 dark:bg-red-950/20 text-red-700 dark:text-red-400 border border-red-200 dark:border-red-800/30 font-medium text-sm">
            {{ session('error') }}
        </div>
    @endif

    {{-- Main Quote Requests Panel --}}
    <div class="bg-white dark:bg-zinc-900 rounded-2xl shadow-sm border border-zinc-200 dark:border-zinc-800/50 overflow-hidden">
        <div class="px-6 py-5 border-b border-zinc-200 dark:border-zinc-800 bg-zinc-50/50 dark:bg-zinc-900/50">
            <h2 class="text-lg font-bold text-zinc-900 dark:text-white">Open Quote Requests</h2>
        </div>

        @if($this->quoteRequests->isEmpty())
            <div class="p-12 text-center flex flex-col items-center justify-center">
                <div class="h-16 w-16 rounded-full bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center mb-4 text-zinc-400 dark:text-zinc-500">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                </div>
                <p class="text-zinc-500 dark:text-zinc-400 font-medium">No open quote requests available at the moment.</p>
                <p class="text-xs text-zinc-400 dark:text-zinc-500 mt-1">Check back later for new customer quote requests.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-800">
                    <thead class="bg-zinc-50 dark:bg-zinc-900/50">
                        <tr>
                            <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Title</th>
                            <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Location</th>
                            <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Created Date</th>
                            <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Status</th>
                            <th scope="col" class="px-6 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800 bg-white dark:bg-zinc-900">
                        @foreach($this->quoteRequests as $request)
                            <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/30 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-zinc-900 dark:text-white">
                                    {{ $request->title }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-zinc-500 dark:text-zinc-400">
                                    {{ $request->location ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-zinc-500 dark:text-zinc-400">
                                    {{ $request->created_at->format('M d, Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-medium text-amber-800 dark:bg-amber-500/20 dark:text-amber-400 capitalize">
                                        {{ $request->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-semibold">
                                    @if($hasStore)
                                        <a wire:navigate href="{{ route($routePrefix . '.respond', $request->id) }}" class="text-sky-600 dark:text-sky-400 hover:text-sky-500 dark:hover:text-sky-300">
                                            Respond
                                        </a>
                                    @else
                                        <span class="text-zinc-400 dark:text-zinc-600 cursor-not-allowed" title="Store Profile required to respond">
                                            Respond
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
