@extends('user.layouts.workspace')

@section('content')
<div class="max-w-3xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
    <div class="bg-white dark:bg-zinc-900 rounded-3xl shadow-sm border border-zinc-200 dark:border-zinc-800 p-8">
        <div class="mb-8">
            <h1 class="text-3xl font-extrabold text-zinc-900 dark:text-white">Request a Quote</h1>
            <p class="mt-2 text-zinc-600 dark:text-zinc-400">Tell us what you need, and we'll connect you with the right professionals.</p>
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 rounded-xl bg-green-50 text-green-700 border border-green-200 dark:bg-green-500/10 dark:text-green-400 dark:border-green-500/20">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('quote.store') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label for="customer_type" class="block text-sm font-semibold text-zinc-900 dark:text-zinc-200 mb-1">I am a...</label>
                <select id="customer_type" name="customer_type" required class="w-full rounded-xl border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 focus:ring-sky-500 focus:border-sky-500">
                    <option value="">Select one</option>
                    <option value="home" {{ old('customer_type') == 'home' ? 'selected' : '' }}>Homeowner</option>
                    <option value="business" {{ old('customer_type') == 'business' ? 'selected' : '' }}>Business Owner</option>
                    <option value="institution" {{ old('customer_type') == 'institution' ? 'selected' : '' }}>Institution</option>
                    <option value="installer" {{ old('customer_type') == 'installer' ? 'selected' : '' }}>Installer</option>
                    <option value="other" {{ old('customer_type') == 'other' ? 'selected' : '' }}>Other</option>
                </select>
                @error('customer_type')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="location" class="block text-sm font-semibold text-zinc-900 dark:text-zinc-200 mb-1">Project Location</label>
                <input type="text" id="location" name="location" value="{{ old('location') }}" required placeholder="e.g., Sokoto City" class="w-full rounded-xl border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 focus:ring-sky-500 focus:border-sky-500">
                @error('location')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="need" class="block text-sm font-semibold text-zinc-900 dark:text-zinc-200 mb-1">What do you need?</label>
                <input type="text" id="need" name="need" value="{{ old('need') }}" required placeholder="e.g., 5kW Solar Installation" class="w-full rounded-xl border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 focus:ring-sky-500 focus:border-sky-500">
                @error('need')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="budget" class="block text-sm font-semibold text-zinc-900 dark:text-zinc-200 mb-1">Estimated Budget (Optional)</label>
                <input type="text" id="budget" name="budget" value="{{ old('budget') }}" placeholder="e.g., ₦1,500,000" class="w-full rounded-xl border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 focus:ring-sky-500 focus:border-sky-500">
                @error('budget')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold text-zinc-900 dark:text-zinc-200 mb-1">Project Description</label>
                <textarea id="description" name="description" rows="4" required placeholder="Describe your project requirements in detail..." class="w-full rounded-xl border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 focus:ring-sky-500 focus:border-sky-500">{{ old('description') }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full rounded-full bg-sky-600 px-6 py-3 text-base font-bold text-white shadow-sm transition-all hover:bg-sky-500 hover:shadow-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                    Submit Quote Request
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
