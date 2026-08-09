<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Models\Store;
use App\Services\BusinessTrustService;
use Carbon\Carbon;

new #[Layout('admin.layouts.app')] class extends Component {
    public function getMetricsProperty()
    {
        return [
            'pending_identity' => Store::where('status', 'pending')->where('profile_completion', '>=', 100)->count(),
            'pending_registration' => Store::where('business_reg_status', 'pending')->count(),
            'pending_location' => Store::where('location_status', 'pending')->count(),
            'approved_today' => Store::where(function($q) {
                $q->where('location_status', 'verified')
                  ->orWhere('business_reg_status', 'verified');
            })->where('updated_at', '>=', Carbon::today())->count(),
            'rejected' => Store::where('location_status', 'rejected')->orWhere('business_reg_status', 'rejected')->count(),
            'more_info' => Store::where('location_status', 'more_info')->orWhere('business_reg_status', 'more_info')->count(),
        ];
    }

    public function getPendingRegistrationReviewsProperty()
    {
        return Store::where('business_reg_status', 'pending')->with('user')->orderBy('updated_at', 'desc')->get();
    }

    public function getPendingLocationReviewsProperty()
    {
        return Store::where('location_status', 'pending')->with('user')->orderBy('updated_at', 'desc')->get();
    }

    public function getPendingIdentityReviewsProperty()
    {
        return Store::where('status', 'pending')->where('profile_completion', '>=', 100)->with('user')->orderBy('updated_at', 'desc')->get();
    }

    public function getTrustState($store)
    {
        return app(BusinessTrustService::class)->getTrustState($store);
    }
}; ?>

<div class="w-full max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8 flex flex-col gap-8">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center border-b border-zinc-200 dark:border-zinc-800 pb-5 gap-4">
        <div>
            <h1 class="text-3xl font-extrabold tracking-tight text-zinc-900 dark:text-white">
                Admin Trust & Verification Centre
            </h1>
            <p class="text-sm text-zinc-500 mt-1">Review evidence, verify physical locations, and manage business trust states.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.dashboard') }}" wire:navigate class="rounded-xl border border-zinc-200 dark:border-zinc-800 px-4 py-2 text-xs font-bold text-zinc-700 dark:text-zinc-300 hover:bg-zinc-50 dark:hover:bg-zinc-800/40 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                &larr; Admin Dashboard
            </a>
        </div>
    </div>

    {{-- Metrics Grid --}}
    @php
        $stats = $this->metrics;
    @endphp
    <div class="grid grid-cols-2 md:grid-cols-6 gap-4">
        <div class="rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 p-4 shadow-sm">
            <span class="text-xs font-semibold text-zinc-500 block">Pending Identity</span>
            <span class="text-2xl font-black text-zinc-900 dark:text-white mt-1 block">{{ $stats['pending_identity'] }}</span>
        </div>
        <div class="rounded-2xl border border-sky-200 dark:border-sky-800/40 bg-sky-50/20 dark:bg-sky-950/10 p-4 shadow-sm">
            <span class="text-xs font-semibold text-sky-650 dark:text-sky-400 block">Pending Regs</span>
            <span class="text-2xl font-black text-sky-700 dark:text-sky-350 mt-1 block">{{ $stats['pending_registration'] }}</span>
        </div>
        <div class="rounded-2xl border border-teal-200 dark:border-teal-800/40 bg-teal-50/20 dark:bg-teal-950/10 p-4 shadow-sm">
            <span class="text-xs font-semibold text-teal-650 dark:text-teal-400 block">Pending Locations</span>
            <span class="text-2xl font-black text-teal-700 dark:text-teal-350 mt-1 block">{{ $stats['pending_location'] }}</span>
        </div>
        <div class="rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 p-4 shadow-sm">
            <span class="text-xs font-semibold text-emerald-650 dark:text-emerald-400 block">Approved Today</span>
            <span class="text-2xl font-black text-emerald-700 dark:text-emerald-350 mt-1 block">{{ $stats['approved_today'] }}</span>
        </div>
        <div class="rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 p-4 shadow-sm">
            <span class="text-xs font-semibold text-red-650 dark:text-red-400 block">Rejected</span>
            <span class="text-2xl font-black text-red-750 dark:text-red-350 mt-1 block">{{ $stats['rejected'] }}</span>
        </div>
        <div class="rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 p-4 shadow-sm">
            <span class="text-xs font-semibold text-amber-650 dark:text-amber-400 block">Awaiting Info</span>
            <span class="text-2xl font-black text-amber-700 dark:text-amber-350 mt-1 block">{{ $stats['more_info'] }}</span>
        </div>
    </div>

    {{-- Workload Queues --}}
    <div class="flex flex-col gap-8">
        {{-- Queue 1: Pending Business Registration Reviews --}}
        <div class="rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 shadow-sm overflow-hidden">
            <div class="px-6 py-4 bg-zinc-50 dark:bg-zinc-900/50 border-b border-zinc-200 dark:border-zinc-800 flex justify-between items-center">
                <h3 class="text-sm font-bold text-zinc-900 dark:text-white uppercase tracking-wider">
                    Pending Business Registration Reviews ({{ count($this->pendingRegistrationReviews) }})
                </h3>
            </div>
            @if(count($this->pendingRegistrationReviews) > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-zinc-50/50 dark:bg-zinc-900/20 text-xs font-bold text-zinc-500 uppercase border-b border-zinc-200 dark:border-zinc-800">
                                <th class="p-4">Business Name</th>
                                <th class="p-4">Owner</th>
                                <th class="p-4">Location (State/LGA)</th>
                                <th class="p-4">Current Level</th>
                                <th class="p-4">Submitted Date</th>
                                <th class="p-4 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800 text-sm">
                            @foreach($this->pendingRegistrationReviews as $store)
                                @php $ts = $this->getTrustState($store); @endphp
                                <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/20">
                                    <td class="p-4 font-bold text-zinc-900 dark:text-white">{{ $store->name }}</td>
                                    <td class="p-4 text-zinc-650 dark:text-zinc-300">{{ $store->user->name ?? 'N/A' }}</td>
                                    <td class="p-4 text-zinc-550">{{ $store->state ?? 'N/A' }} / {{ $store->lga ?? 'N/A' }}</td>
                                    <td class="p-4">
                                        <span class="inline-flex items-center rounded-full bg-sky-50 dark:bg-sky-500/10 px-2 py-0.5 text-xs font-semibold text-sky-700 dark:text-sky-400">
                                            Level {{ $ts['current_level'] }}
                                        </span>
                                    </td>
                                    <td class="p-4 text-xs text-zinc-500">{{ $store->updated_at->format('M d, Y h:i A') }}</td>
                                    <td class="p-4 text-right">
                                        <a href="{{ route('admin.stores.show', $store->id) }}" wire:navigate class="inline-flex items-center rounded-lg bg-sky-600 px-3 py-1.5 text-xs font-bold text-white shadow-sm hover:bg-sky-550 transition">
                                            Review in Store →
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-6 text-center text-xs text-zinc-500 dark:text-zinc-400">
                    No pending registration reviews in this stage.
                </div>
            @endif
        </div>

        {{-- Queue 2: Pending Location Reviews --}}
        <div class="rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 shadow-sm overflow-hidden">
            <div class="px-6 py-4 bg-zinc-50 dark:bg-zinc-900/50 border-b border-zinc-200 dark:border-zinc-800 flex justify-between items-center">
                <h3 class="text-sm font-bold text-zinc-900 dark:text-white uppercase tracking-wider">
                    Pending Location Reviews ({{ count($this->pendingLocationReviews) }})
                </h3>
            </div>
            @if(count($this->pendingLocationReviews) > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-zinc-50/50 dark:bg-zinc-900/20 text-xs font-bold text-zinc-500 uppercase border-b border-zinc-200 dark:border-zinc-800">
                                <th class="p-4">Business Name</th>
                                <th class="p-4">Owner</th>
                                <th class="p-4">Location (State/LGA)</th>
                                <th class="p-4">Method</th>
                                <th class="p-4">Submitted Date</th>
                                <th class="p-4 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800 text-sm">
                            @foreach($this->pendingLocationReviews as $store)
                                <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/20">
                                    <td class="p-4 font-bold text-zinc-900 dark:text-white">{{ $store->name }}</td>
                                    <td class="p-4 text-zinc-650 dark:text-zinc-300">{{ $store->user->name ?? 'N/A' }}</td>
                                    <td class="p-4 text-zinc-550">{{ $store->state ?? 'N/A' }} / {{ $store->lga ?? 'N/A' }}</td>
                                    <td class="p-4 font-semibold text-xs capitalize text-teal-650 dark:text-teal-400">{{ str_replace('_', ' ', $store->location_verification_method) }}</td>
                                    <td class="p-4 text-xs text-zinc-500">{{ $store->updated_at->format('M d, Y h:i A') }}</td>
                                    <td class="p-4 text-right">
                                        <a href="{{ route('admin.stores.show', $store->id) }}" wire:navigate class="inline-flex items-center rounded-lg bg-sky-600 px-3 py-1.5 text-xs font-bold text-white shadow-sm hover:bg-sky-550 transition">
                                            Review in Store →
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-6 text-center text-xs text-zinc-500 dark:text-zinc-400">
                    No pending location reviews in this stage.
                </div>
            @endif
        </div>

        {{-- Queue 3: Pending Identity Reviews --}}
        <div class="rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 shadow-sm overflow-hidden">
            <div class="px-6 py-4 bg-zinc-50 dark:bg-zinc-900/50 border-b border-zinc-200 dark:border-zinc-800 flex justify-between items-center">
                <h3 class="text-sm font-bold text-zinc-900 dark:text-white uppercase tracking-wider">
                    Pending Identity Reviews ({{ count($this->pendingIdentityReviews) }})
                </h3>
            </div>
            @if(count($this->pendingIdentityReviews) > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-zinc-50/50 dark:bg-zinc-900/20 text-xs font-bold text-zinc-500 uppercase border-b border-zinc-200 dark:border-zinc-800">
                                <th class="p-4">Business Name</th>
                                <th class="p-4">Owner</th>
                                <th class="p-4">Location (State/LGA)</th>
                                <th class="p-4">Completion</th>
                                <th class="p-4">Submitted Date</th>
                                <th class="p-4 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800 text-sm">
                            @foreach($this->pendingIdentityReviews as $store)
                                <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/20">
                                    <td class="p-4 font-bold text-zinc-900 dark:text-white">{{ $store->name }}</td>
                                    <td class="p-4 text-zinc-650 dark:text-zinc-300">{{ $store->user->name ?? 'N/A' }}</td>
                                    <td class="p-4 text-zinc-550">{{ $store->state ?? 'N/A' }} / {{ $store->lga ?? 'N/A' }}</td>
                                    <td class="p-4">
                                        <div class="w-24 bg-zinc-200 dark:bg-zinc-800 rounded-full h-1.5 overflow-hidden">
                                            <div class="bg-emerald-500 h-1.5" style="width: {{ $store->profile_completion }}%"></div>
                                        </div>
                                        <span class="text-xs text-zinc-500 mt-1 block">{{ $store->profile_completion }}% completed</span>
                                    </td>
                                    <td class="p-4 text-xs text-zinc-500">{{ $store->updated_at->format('M d, Y h:i A') }}</td>
                                    <td class="p-4 text-right">
                                        <a href="{{ route('admin.stores.show', $store->id) }}" wire:navigate class="inline-flex items-center rounded-lg bg-sky-600 px-3 py-1.5 text-xs font-bold text-white shadow-sm hover:bg-sky-550 transition">
                                            Review in Store →
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-6 text-center text-xs text-zinc-500 dark:text-zinc-400">
                    No pending identity reviews in this stage.
                </div>
            @endif
        </div>
    </div>
</div>
