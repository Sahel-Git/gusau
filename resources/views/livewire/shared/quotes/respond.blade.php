<?php
use Livewire\Volt\Component;
use App\Models\QuoteRequest;
use App\Models\QuoteResponse;

new class extends Component {
    public $quoteRequestId;
    public $routePrefix = 'vendor.quotes';

    public $price;
    public $estimated_days;
    public $proposal;
    public $warranty;

    public function getQuoteRequestProperty()
    {
        return QuoteRequest::findOrFail($this->quoteRequestId);
    }

    public function mount($id)
    {
        $this->quoteRequestId = $id;
    }

    public function submitResponse()
    {
        $vendorId = auth()->id();
        $quoteRequest = $this->quoteRequest;

        $existingResponse = QuoteResponse::where('quote_request_id', $quoteRequest->id)
            ->where('vendor_id', $vendorId)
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

        $response = QuoteResponse::create([
            'quote_request_id' => $quoteRequest->id,
            'vendor_id' => $vendorId,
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

        // Notify Customer (Asynchronous Queue)
        if ($quoteRequest->user) {
            $quoteRequest->user->notify(new \App\Notifications\UserNotification([
                'title' => 'New Quote Response Received',
                'message' => 'A vendor has responded to your quote request: ' . $quoteRequest->title,
                'action_url' => route('user.quotes.show', $quoteRequest->id),
                'category' => 'marketplace',
                'priority' => 'high'
            ]));
        }

        // Audit Logging
        \App\Services\AuditLogger::log(
            action: 'QuoteResponseCreated',
            target: "QuoteRequest:{$quoteRequest->id}",
            context: ['price' => $validated['price'], 'vendor_id' => $vendorId]
        );

        session()->flash('success', 'Your quote response has been submitted successfully.');
        return $this->redirect(route($this->routePrefix . '.index'), navigate: true);
    }
};
?>
<div class="max-w-3xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
    <div class="bg-white dark:bg-zinc-900 rounded-3xl shadow-sm border border-zinc-200 dark:border-zinc-800 p-8">
        <div class="mb-8">
            <h1 class="text-3xl font-extrabold text-zinc-900 dark:text-white">Respond to Quote Request</h1>
            <p class="mt-2 text-zinc-600 dark:text-zinc-400">Request: {{ $this->quoteRequest->title }} ({{ $this->quoteRequest->location }})</p>
        </div>

        <form wire:submit="submitResponse" class="space-y-6">
            <div>
                <label for="price" class="block text-sm font-semibold text-zinc-900 dark:text-zinc-200 mb-1">Proposed Price (Numeric only)</label>
                <input type="number" step="0.01" id="price" wire:model="price" required placeholder="e.g., 50000.00" class="w-full rounded-xl border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 focus:ring-sky-500 focus:border-sky-500">
                @error('price')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="estimated_days" class="block text-sm font-semibold text-zinc-900 dark:text-zinc-200 mb-1">Estimated Days to Complete</label>
                <input type="number" id="estimated_days" wire:model="estimated_days" required placeholder="e.g., 14" class="w-full rounded-xl border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 focus:ring-sky-500 focus:border-sky-500">
                @error('estimated_days')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="proposal" class="block text-sm font-semibold text-zinc-900 dark:text-zinc-200 mb-1">Detailed Proposal</label>
                <textarea id="proposal" wire:model="proposal" rows="6" required placeholder="Outline your approach, materials, and timeline..." class="w-full rounded-xl border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 focus:ring-sky-500 focus:border-sky-500"></textarea>
                @error('proposal')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label for="warranty" class="block text-sm font-semibold text-zinc-900 dark:text-zinc-200 mb-1">Warranty Details (Optional)</label>
                <input type="text" id="warranty" wire:model="warranty" placeholder="e.g., 5-year equipment warranty" class="w-full rounded-xl border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 focus:ring-sky-500 focus:border-sky-500">
                @error('warranty')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-4 flex gap-4">
                <button type="submit" class="flex-1 rounded-full bg-sky-600 px-6 py-3 text-base font-bold text-white shadow-sm transition-all hover:bg-sky-500 hover:shadow-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                    <span wire:loading.remove wire:target="submitResponse">Submit Response</span>
                    <span wire:loading wire:target="submitResponse">Submitting...</span>
                </button>
                <a wire:navigate href="{{ route($routePrefix . '.index') }}" class="inline-flex justify-center items-center rounded-full bg-zinc-200 dark:bg-zinc-800 px-6 py-3 text-base font-bold text-zinc-900 dark:text-white shadow-sm transition-all hover:bg-zinc-300 dark:hover:bg-zinc-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
