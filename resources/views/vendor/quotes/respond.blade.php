@extends('vendor.layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
    <div class="bg-white dark:bg-zinc-900 rounded-3xl shadow-sm border border-zinc-200 dark:border-zinc-800 p-8">
        <div class="mb-8">
            <h1 class="text-3xl font-extrabold text-zinc-900 dark:text-white">Respond to Quote Request</h1>
            <p class="mt-2 text-zinc-600 dark:text-zinc-400">Request: {{ $quoteRequest->title }} ({{ $quoteRequest->location }})</p>
        </div>

        <form action="{{ route('vendor.quotes.store', $quoteRequest) }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label for="price" class="block text-sm font-semibold text-zinc-900 dark:text-zinc-200 mb-1">Proposed Price (Numeric only)</label>
                <input type="number" step="0.01" id="price" name="price" value="{{ old('price') }}" required placeholder="e.g., 50000.00" class="w-full rounded-xl border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 focus:ring-sky-500 focus:border-sky-500">
                @error('price')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="estimated_days" class="block text-sm font-semibold text-zinc-900 dark:text-zinc-200 mb-1">Estimated Days to Complete</label>
                <input type="number" id="estimated_days" name="estimated_days" value="{{ old('estimated_days') }}" required placeholder="e.g., 14" class="w-full rounded-xl border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 focus:ring-sky-500 focus:border-sky-500">
                @error('estimated_days')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="proposal" class="block text-sm font-semibold text-zinc-900 dark:text-zinc-200 mb-1">Detailed Proposal</label>
                <textarea id="proposal" name="proposal" rows="6" required placeholder="Outline your approach, materials, and timeline..." class="w-full rounded-xl border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 focus:ring-sky-500 focus:border-sky-500">{{ old('proposal') }}</textarea>
                @error('proposal')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label for="warranty" class="block text-sm font-semibold text-zinc-900 dark:text-zinc-200 mb-1">Warranty Details (Optional)</label>
                <input type="text" id="warranty" name="warranty" value="{{ old('warranty') }}" placeholder="e.g., 5-year equipment warranty" class="w-full rounded-xl border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 focus:ring-sky-500 focus:border-sky-500">
                @error('warranty')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-4 flex gap-4">
                <button type="submit" class="flex-1 rounded-full bg-sky-600 px-6 py-3 text-base font-bold text-white shadow-sm transition-all hover:bg-sky-500 hover:shadow-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                    Submit Response
                </button>
                <a href="{{ route('vendor.quotes.index') }}" class="inline-flex justify-center items-center rounded-full bg-zinc-200 dark:bg-zinc-800 px-6 py-3 text-base font-bold text-zinc-900 dark:text-white shadow-sm transition-all hover:bg-zinc-300 dark:hover:bg-zinc-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
