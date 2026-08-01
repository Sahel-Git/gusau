<?php

use App\Models\ServiceBooking;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.app')] class extends Component {
    
    public function getBookingsProperty()
    {
        return ServiceBooking::where('store_id', auth()->user()->store->id)
            ->with(['user', 'listing'])
            ->latest()
            ->get();
    }

    public function updateStatus($id, $status)
    {
        $booking = ServiceBooking::where('store_id', auth()->user()->store->id)->findOrFail($id);
        
        $validStatuses = ['confirmed', 'in_progress', 'completed', 'cancelled'];
        if (!in_array($status, $validStatuses)) {
            return;
        }

        $booking->update(['status' => $status]);

        if ($status === 'completed') {
            $booking->update(['completed_at' => now()]);
        } elseif ($status === 'cancelled') {
            $booking->update(['cancelled_at' => now()]);
        }

        session()->flash('success', 'Booking status updated to ' . ucfirst($status));
    }
}; ?>

<div class="max-w-7xl mx-auto py-12 px-6">
    <div class="mb-10">
        <h1 class="text-3xl font-black text-zinc-900 dark:text-white tracking-tight">Service Bookings</h1>
        <p class="text-zinc-500 mt-1 font-medium">Manage your service schedule and appointments.</p>
    </div>

    @if (session()->has('success'))
        <div class="mb-6 p-4 rounded-2xl bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-500/20 font-bold text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white dark:bg-zinc-900 rounded-[2.5rem] border border-zinc-200 dark:border-zinc-800 overflow-hidden shadow-sm">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-zinc-50 dark:bg-zinc-800/50 border-b border-zinc-200 dark:border-zinc-800">
                    <th class="px-8 py-5 text-[10px] font-black text-zinc-400 uppercase tracking-widest">Customer</th>
                    <th class="px-8 py-5 text-[10px] font-black text-zinc-400 uppercase tracking-widest">Service</th>
                    <th class="px-8 py-5 text-[10px] font-black text-zinc-400 uppercase tracking-widest">Date & Time</th>
                    <th class="px-8 py-5 text-[10px] font-black text-zinc-400 uppercase tracking-widest">Status</th>
                    <th class="px-8 py-5 text-[10px] font-black text-zinc-400 uppercase tracking-widest text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                @forelse($this->bookings as $booking)
                    <tr class="group hover:bg-zinc-50 dark:hover:bg-zinc-800/30 transition-colors">
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center font-bold text-zinc-500">
                                    {{ substr($booking->user->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="text-sm font-black text-zinc-900 dark:text-white">{{ $booking->user->name }}</p>
                                    <p class="text-xs text-zinc-400 font-medium">{{ $booking->user->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            <p class="text-sm font-bold text-zinc-900 dark:text-white">{{ $booking->listing->title }}</p>
                            <p class="text-xs text-indigo-600 dark:text-indigo-400 font-black">₦{{ number_format($booking->total_price, 0) }}</p>
                        </td>
                        <td class="px-8 py-6">
                            <p class="text-sm font-bold text-zinc-900 dark:text-white">{{ $booking->booking_date->format('M d, Y') }}</p>
                            <p class="text-xs text-zinc-400 font-medium">{{ $booking->start_time ? date('h:i A', strtotime($booking->start_time)) : 'Anytime' }}</p>
                        </td>
                        <td class="px-8 py-6">
                            @php
                                $statusClasses = [
                                    'pending' => 'bg-amber-50 text-amber-700 border-amber-100 dark:bg-amber-950/30 dark:text-amber-400 dark:border-amber-900/50',
                                    'confirmed' => 'bg-blue-50 text-blue-700 border-blue-100 dark:bg-blue-950/30 dark:text-blue-400 dark:border-blue-900/50',
                                    'in_progress' => 'bg-indigo-50 text-indigo-700 border-indigo-100 dark:bg-indigo-950/30 dark:text-indigo-400 dark:border-indigo-900/50',
                                    'completed' => 'bg-emerald-50 text-emerald-700 border-emerald-100 dark:bg-emerald-950/30 dark:text-emerald-400 dark:border-emerald-900/50',
                                    'cancelled' => 'bg-red-50 text-red-700 border-red-100 dark:bg-red-950/30 dark:text-red-400 dark:border-red-900/50',
                                ];
                            @endphp
                            <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest border {{ $statusClasses[$booking->status] ?? 'bg-zinc-50 text-zinc-700' }}">
                                {{ str_replace('_', ' ', $booking->status) }}
                            </span>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex items-center justify-end gap-2">
                                @if($booking->status === 'pending')
                                    <button wire:click="updateStatus({{ $booking->id }}, 'confirmed')" class="px-4 py-2 rounded-xl bg-indigo-600 text-white text-xs font-black hover:bg-indigo-700 transition-all active:scale-95">Confirm</button>
                                    <button wire:click="updateStatus({{ $booking->id }}, 'cancelled')" class="px-4 py-2 rounded-xl bg-zinc-100 dark:bg-zinc-800 text-zinc-900 dark:text-white text-xs font-black border border-zinc-200 dark:border-zinc-700 hover:bg-zinc-200 dark:hover:bg-zinc-700 transition-all active:scale-95">Decline</button>
                                @elseif($booking->status === 'confirmed')
                                    <button wire:click="updateStatus({{ $booking->id }}, 'in_progress')" class="px-4 py-2 rounded-xl bg-blue-600 text-white text-xs font-black hover:bg-blue-700 transition-all active:scale-95">Start Service</button>
                                @elseif($booking->status === 'in_progress')
                                    <button wire:click="updateStatus({{ $booking->id }}, 'completed')" class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-xs font-black hover:bg-emerald-700 transition-all active:scale-95">Mark Completed</button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-8 py-20 text-center">
                            <div class="w-16 h-16 rounded-full bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center mx-auto mb-4 text-zinc-400">
                                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <h3 class="text-lg font-black text-zinc-900 dark:text-white">No bookings yet</h3>
                            <p class="text-sm text-zinc-500 font-medium">Your service appointments will appear here.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
