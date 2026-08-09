<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Models\QuoteRequest;
use App\Models\QuoteResponse;
use App\Services\BusinessContext;
use Illuminate\Support\Facades\Auth;

new #[Layout('components.layouts.app')] class extends Component {
    public $quoteRequestId;
    public $routePrefix = 'business.quotes';
    public bool $hasStore = false;

    public $price;
    public $estimated_days;
    public $proposal;
    public $warranty;

    public function mount($id)
    {
        $this->quoteRequestId = $id;

        $context = new BusinessContext(Auth::user());
        $state = $context->getState();
        $this->hasStore = $state->hasStore;
    }

    public function getQuoteRequestProperty()
    {
        return QuoteRequest::findOrFail($this->quoteRequestId);
    }

    public function submitResponse()
    {
        // Guard: Check store existence via BusinessContext authority
        $context = new BusinessContext(Auth::user());
        if (!$context->hasStore()) {
            session()->flash('error', 'You must set up a Store Profile before submitting a response.');
            return $this->redirect(route($this->routePrefix . '.index'), navigate: true);
        }

        $businessUserId = Auth::id();
        $quoteRequest = $this->quoteRequest;

        $existingResponse = QuoteResponse::where('quote_request_id', $quoteRequest->id)
            ->where('vendor_id', $businessUserId)
            ->exists();

        if ($existingResponse) {
            session()->flash('error', 'You have already submitted a response for this quote request.');
            return $this->redirect(route($this->routePrefix . '.index'), navigate: true);
        }

        $validated = $this->validate([
            'price' => 'required|numeric|min:0',
            'estimated_days' => 'required|integer|min:1',
            'proposal' => 'required|string|max:3000',
            'warranty' => 'nullable|string|max:255',
        ]);

        // Note: vendor_id database column is kept as-is to satisfy database schemas (Rule 9)
        $quoteResponse = QuoteResponse::create([
            'quote_request_id' => $quoteRequest->id,
            'vendor_id' => $businessUserId,
            'price' => $validated['price'],
            'status' => 'pending',
            'details' => [
                'estimated_days' => $validated['estimated_days'],
                'proposal' => $validated['proposal'],
                'warranty' => $validated['warranty'] ?? null,
            ],
        ]);

        if ($quoteRequest->status === 'pending') {
            $quoteRequest->update(['status' => 'active']);
        }

        \App\Events\QuoteResponseSubmitted::dispatch($quoteResponse);

        session()->flash('success', 'Your quote proposal has been submitted successfully.');
        return $this->redirect(route($this->routePrefix . '.index'), navigate: true);
    }
}; ?>

<div class="flex flex-col gap-6 w-full max-w-3xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
    {{-- Back Link --}}
    <div class="flex items-center gap-3">
        <a wire:navigate href="{{ route($routePrefix . '.index') }}" class="text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 transition-all duration-300">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
        </a>
        <span class="text-sm font-semibold text-zinc-500 dark:text-zinc-400">Back to Quote Centre</span>
    </div>

    @if(!$hasStore)
        {{-- Educational Empty State / Warning state --}}
        <div class="rounded-3xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-8 sm:p-12 text-center flex flex-col items-center shadow-sm">
            <div class="h-20 w-20 rounded-full bg-sky-50 dark:bg-sky-500/10 flex items-center justify-center mb-6">
                <svg class="h-10 w-10 text-sky-600 dark:text-sky-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>

            <h2 class="text-2xl font-bold text-zinc-900 dark:text-white mb-3">Store Profile Required</h2>
            <p class="text-zinc-500 dark:text-zinc-400 mb-8 max-w-lg">
                To submit proposals and respond to client quote requests, you must first complete your Store Profile setup.
            </p>

            <a href="{{ route('business.store') }}" wire:navigate class="rounded-lg bg-sky-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-sky-500 transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                Set Up Store Profile &rarr;
            </a>
        </div>
    @else
        {{-- Respond Form --}}
        <div class="bg-white dark:bg-zinc-900 rounded-3xl shadow-sm border border-zinc-200 dark:border-zinc-800/50 p-6 sm:p-8">
            <div class="mb-8">
                <h1 class="text-3xl font-extrabold text-zinc-900 dark:text-white">Submit Proposal</h1>
                <div class="mt-3 p-4 bg-zinc-50 dark:bg-zinc-800/30 rounded-2xl border border-zinc-200/55 dark:border-zinc-800 text-sm">
                    <p class="font-bold text-zinc-900 dark:text-white">Request: {{ $this->quoteRequest->title }}</p>
                    <p class="text-zinc-500 dark:text-zinc-400 mt-1">Location: {{ $this->quoteRequest->location ?? 'N/A' }}</p>
                </div>
            </div>

            <form wire:submit="submitResponse" class="space-y-6">
                <div>
                    <label for="price" class="block text-sm font-semibold text-zinc-900 dark:text-zinc-200 mb-1">Proposed Price (₦, Numeric only)</label>
                    <div class="relative rounded-xl shadow-sm">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                            <span class="text-zinc-500 sm:text-sm">₦</span>
                        </div>
                        <input type="number" step="0.01" id="price" wire:model="price" required placeholder="0.00" class="pl-7 block w-full rounded-xl border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 focus:ring-sky-500 focus:border-sky-500 sm:text-sm text-zinc-900 dark:text-white bg-transparent">
                    </div>
                    @error('price')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="estimated_days" class="block text-sm font-semibold text-zinc-900 dark:text-zinc-200 mb-1">Estimated Days to Complete</label>
                    <input type="number" id="estimated_days" wire:model="estimated_days" required placeholder="e.g., 14" class="block w-full rounded-xl border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 focus:ring-sky-500 focus:border-sky-500 sm:text-sm text-zinc-900 dark:text-white bg-transparent">
                    @error('estimated_days')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="proposal" class="block text-sm font-semibold text-zinc-900 dark:text-zinc-200 mb-1">Detailed Proposal</label>
                    <textarea id="proposal" wire:model="proposal" rows="6" required placeholder="Outline your approach, materials, and timeline..." class="block w-full rounded-xl border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 focus:ring-sky-500 focus:border-sky-500 sm:text-sm text-zinc-900 dark:text-white bg-transparent"></textarea>
                    @error('proposal')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="warranty" class="block text-sm font-semibold text-zinc-900 dark:text-zinc-200 mb-1">Warranty Details (Optional)</label>
                    <input type="text" id="warranty" wire:model="warranty" placeholder="e.g., 5-year equipment warranty" class="block w-full rounded-xl border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 focus:ring-sky-500 focus:border-sky-500 sm:text-sm text-zinc-900 dark:text-white bg-transparent">
                    @error('warranty')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-4 flex gap-4">
                    <button type="submit" class="flex-1 rounded-xl bg-sky-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition-all hover:bg-sky-500 hover:shadow-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                        <span wire:loading.remove wire:target="submitResponse">Submit Proposal</span>
                        <span wire:loading wire:target="submitResponse">Submitting...</span>
                    </button>
                    <a wire:navigate href="{{ route($routePrefix . '.index') }}" class="inline-flex justify-center items-center rounded-xl bg-zinc-100 dark:bg-zinc-800 px-6 py-3 text-sm font-semibold text-zinc-700 dark:text-zinc-300 shadow-sm transition-all hover:bg-zinc-200 dark:hover:bg-zinc-700/80 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    @endif
</div>
