<?php

use App\Models\ContactMessage;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;

new #[Layout('admin.layouts.app')] class extends Component {
    use WithPagination;

    public $search = '';

    public $viewingMessageId = null;
    public $viewingMessage = null;
    
    public $deletingMessageId = null;
    public $deletingMessage = null;

    public function updatedSearch() { $this->resetPage(); }

    public function viewMessage($id)
    {
        $this->viewingMessage = ContactMessage::findOrFail($id);
        $this->viewingMessageId = $id;
        $this->dispatch('open-view-modal');
    }

    public function closeViewModal()
    {
        $this->viewingMessageId = null;
        $this->viewingMessage = null;
        $this->dispatch('close-view-modal');
    }

    public function updateStatus($newStatus)
    {
        if (!$this->viewingMessage) return;

        $currentStatus = $this->viewingMessage->status;
        
        // Allowed transitions: 
        // new -> in_progress -> resolved -> closed
        // resolved -> in_progress
        $allowed = false;
        if ($currentStatus === 'new' && $newStatus === 'in_progress') $allowed = true;
        if ($currentStatus === 'in_progress' && $newStatus === 'resolved') $allowed = true;
        if ($currentStatus === 'resolved' && $newStatus === 'closed') $allowed = true;
        if ($currentStatus === 'resolved' && $newStatus === 'in_progress') $allowed = true;

        if (!$allowed) {
            session()->flash('status_error', "Invalid status transition from '{$currentStatus}' to '{$newStatus}'.");
            return;
        }

        $this->viewingMessage->update(['status' => $newStatus]);
        session()->flash('status_success', 'Status updated successfully.');
        
        if (function_exists('activity_log')) {
            activity_log('contact_message_status_updated', "Status updated to {$newStatus} for message #{$this->viewingMessage->id}");
        }
        
        // Refresh message state
        $this->viewingMessage = $this->viewingMessage->fresh();
    }

    public function confirmDelete($id)
    {
        $this->deletingMessage = ContactMessage::findOrFail($id);
        $this->deletingMessageId = $id;
        $this->dispatch('open-delete-modal');
    }

    public function closeDeleteModal()
    {
        $this->deletingMessageId = null;
        $this->deletingMessage = null;
        $this->dispatch('close-delete-modal');
    }

    public function deleteMessage()
    {
        if (!$this->deletingMessage) return;

        $this->deletingMessage->delete();
        
        if (function_exists('activity_log')) {
            activity_log('contact_message_deleted', "Deleted contact message #{$this->deletingMessageId}");
        }

        $this->closeDeleteModal();
        session()->flash('success', 'Message deleted successfully.');
    }

    public function with()
    {
        $messages = ContactMessage::query()
            ->when($this->search, function($query) {
                $query->where(function($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%')
                      ->orWhere('subject', 'like', '%' . $this->search . '%');
                });
            })
            ->latest()
            ->paginate(15);

        return [
            'messages' => $messages,
        ];
    }
}; ?>

<div class="flex flex-col gap-6 w-full max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8" 
     x-data="{ viewOpen: false, deleteOpen: false }"
     @open-view-modal.window="viewOpen = true"
     @close-view-modal.window="viewOpen = false"
     @open-delete-modal.window="deleteOpen = true"
     @close-delete-modal.window="deleteOpen = false">
    
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">Contact Messages</h1>
            <p class="text-sm text-zinc-500 mt-1">Manage incoming inquiries and support requests.</p>
        </div>
    </div>

    @if (session()->has('success'))
        <div class="p-4 rounded-xl bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-500/20">
            {{ session('success') }}
        </div>
    @endif

    {{-- Search --}}
    <div class="bg-white dark:bg-zinc-900 p-4 rounded-2xl border dark:border-zinc-800/50 shadow-sm">
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search by name, email, or subject..." class="w-full max-w-md rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm focus:ring-zinc-900 dark:focus:ring-white">
    </div>

    @php
        $statusColors = [
            'new' => 'bg-blue-100 text-blue-800 dark:bg-blue-500/10 dark:text-blue-400 border border-blue-200/50 dark:border-blue-500/20',
            'in_progress' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-500/10 dark:text-yellow-400 border border-yellow-200/50 dark:border-yellow-500/20',
            'resolved' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/10 dark:text-emerald-400 border border-emerald-200/50 dark:border-emerald-500/20',
            'closed' => 'bg-zinc-100 text-zinc-800 dark:bg-zinc-500/10 dark:text-zinc-400 border border-zinc-200 dark:border-zinc-700'
        ];
        $statusLabels = [
            'new' => 'New',
            'in_progress' => 'In Progress',
            'resolved' => 'Resolved',
            'closed' => 'Closed'
        ];
    @endphp

    {{-- Messages List --}}
    <div class="border dark:border-zinc-800/50 bg-white dark:bg-zinc-900 rounded-2xl overflow-hidden shadow-sm flex flex-col h-min">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-800">
                <thead class="bg-zinc-50 dark:bg-zinc-900/50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Sender</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Subject</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-zinc-500 uppercase tracking-wider sticky right-0 bg-zinc-50 dark:bg-zinc-900/50 z-10 shadow-[-12px_0_12px_-12px_rgba(0,0,0,0.1)]">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                    @forelse($messages as $msg)
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="font-bold text-zinc-900 dark:text-zinc-200">{{ $msg->name }}</div>
                                <div class="text-xs text-zinc-500">{{ $msg->email }}</div>
                                @if($msg->phone)
                                    <div class="text-xs text-zinc-500">{{ $msg->phone }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-zinc-900 dark:text-zinc-200 line-clamp-1 max-w-xs">{{ $msg->subject }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $statusColors[$msg->status] ?? $statusColors['new'] }}">
                                    {{ $statusLabels[$msg->status] ?? 'Unknown' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-zinc-500">
                                {{ $msg->created_at->format('M d, Y h:i A') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm space-x-3 sticky right-0 bg-white dark:bg-zinc-900 z-10 shadow-[-12px_0_12px_-12px_rgba(0,0,0,0.1)]">
                                <button wire:click="viewMessage({{ $msg->id }})" class="text-blue-600 dark:text-blue-400 hover:text-blue-900 font-medium transition-colors">View</button>
                                <button wire:click="confirmDelete({{ $msg->id }})" class="text-red-600 dark:text-red-400 hover:text-red-900 font-medium transition-colors">Delete</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-zinc-500">No contact messages found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($messages->hasPages())
            <div class="p-4 border-t border-zinc-200 dark:border-zinc-800">
                {{ $messages->links(data: ['scrollTo' => false]) }}
            </div>
        @endif
    </div>

    {{-- Delete Confirmation Modal --}}
    <div x-show="deleteOpen" class="relative z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
        <div x-show="deleteOpen" x-transition.opacity class="fixed inset-0 bg-zinc-900/80 backdrop-blur-sm transition-opacity"></div>
        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div x-show="deleteOpen" x-transition class="relative transform overflow-hidden rounded-2xl bg-white dark:bg-zinc-900 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg border dark:border-zinc-800/50" @click.away="$wire.closeDeleteModal()">
                    <div class="bg-white dark:bg-zinc-900 px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 dark:bg-red-500/20 sm:mx-0 sm:h-10 sm:w-10">
                                <svg class="h-6 w-6 text-red-600 dark:text-red-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                <h3 class="text-lg font-bold leading-6 text-zinc-900 dark:text-white" id="modal-title">Delete Contact Message</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-zinc-500">Are you sure you want to permanently delete this message? This action cannot be undone.</p>
                                    @if($deletingMessage)
                                        <div class="mt-4 p-3 bg-zinc-50 dark:bg-zinc-800/50 rounded-lg border border-zinc-200 dark:border-zinc-700 text-sm">
                                            <div class="font-bold text-zinc-900 dark:text-zinc-200">{{ $deletingMessage->name }}</div>
                                            <div class="text-zinc-500 mb-1">{{ $deletingMessage->email }}</div>
                                            <div class="text-zinc-700 dark:text-zinc-300 font-medium border-t border-zinc-200 dark:border-zinc-700 pt-1 mt-1">Subject: {{ $deletingMessage->subject }}</div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-zinc-50 dark:bg-zinc-800/50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 border-t border-zinc-200 dark:border-zinc-800">
                        <button type="button" wire:click="deleteMessage" class="inline-flex w-full justify-center rounded-lg bg-red-600 px-3 py-2 text-sm font-bold text-white shadow-sm hover:bg-red-500 sm:ml-3 sm:w-auto transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Yes, delete it</button>
                        <button type="button" wire:click="closeDeleteModal" class="mt-3 inline-flex w-full justify-center rounded-lg bg-white dark:bg-zinc-900 px-3 py-2 text-sm font-bold text-zinc-900 dark:text-white shadow-sm ring-1 ring-inset ring-zinc-300 dark:ring-zinc-700 hover:bg-zinc-50 dark:hover:bg-zinc-800 sm:mt-0 sm:w-auto transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- View Message & Status Workflow Modal --}}
    <div x-show="viewOpen" class="relative z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
        <div x-show="viewOpen" x-transition.opacity class="fixed inset-0 bg-zinc-900/80 backdrop-blur-sm transition-opacity"></div>
        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div x-show="viewOpen" x-transition class="relative transform overflow-hidden rounded-2xl bg-white dark:bg-zinc-900 text-left shadow-xl transition-all sm:my-8 w-full max-w-2xl border dark:border-zinc-800/50" @click.away="$wire.closeViewModal()">
                    
                    @if($viewingMessage)
                        <div class="px-6 py-5 border-b border-zinc-200 dark:border-zinc-800 flex justify-between items-center bg-zinc-50 dark:bg-zinc-800/50">
                            <h3 class="text-lg font-bold text-zinc-900 dark:text-white">Message Details</h3>
                            <button type="button" wire:click="closeViewModal" class="text-zinc-400 hover:text-zinc-500 dark:hover:text-zinc-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 transition-all duration-300">
                                <span class="sr-only">Close</span>
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                            </button>
                        </div>

                        <div class="px-6 py-5">
                            
                            @if (session()->has('status_success'))
                                <div class="mb-4 p-3 rounded-lg bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-500/20 text-sm">
                                    {{ session('status_success') }}
                                </div>
                            @endif
                            @if (session()->has('status_error'))
                                <div class="mb-4 p-3 rounded-lg bg-red-50 text-red-700 dark:bg-red-500/10 dark:text-red-400 border border-red-200 dark:border-red-500/20 text-sm">
                                    {{ session('status_error') }}
                                </div>
                            @endif

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6 text-sm">
                                <div>
                                    <p class="text-zinc-500 mb-1">Sender</p>
                                    <p class="font-bold text-zinc-900 dark:text-white">{{ $viewingMessage->name }}</p>
                                </div>
                                <div>
                                    <p class="text-zinc-500 mb-1">Email</p>
                                    <p class="font-medium text-zinc-900 dark:text-white">{{ $viewingMessage->email }}</p>
                                </div>
                                @if($viewingMessage->phone)
                                    <div>
                                        <p class="text-zinc-500 mb-1">Phone</p>
                                        <p class="font-medium text-zinc-900 dark:text-white">{{ $viewingMessage->phone }}</p>
                                    </div>
                                @endif
                                <div>
                                    <p class="text-zinc-500 mb-1">Received</p>
                                    <p class="font-medium text-zinc-900 dark:text-white">{{ $viewingMessage->created_at->format('M d, Y h:i A') }}</p>
                                </div>
                                <div class="md:col-span-2">
                                    <p class="text-zinc-500 mb-1">Subject</p>
                                    <p class="font-bold text-zinc-900 dark:text-white text-base">{{ $viewingMessage->subject }}</p>
                                </div>
                            </div>

                            <div class="mb-6">
                                <p class="text-zinc-500 mb-2 text-sm">Message</p>
                                <div class="bg-zinc-50 dark:bg-zinc-800/50 p-4 rounded-xl border border-zinc-200 dark:border-zinc-700 text-sm text-zinc-800 dark:text-zinc-200 whitespace-pre-wrap leading-relaxed max-h-64 overflow-y-auto">{{ $viewingMessage->message }}</div>
                            </div>

                            <div class="border-t border-zinc-200 dark:border-zinc-800 pt-5">
                                <p class="text-zinc-500 mb-3 text-sm font-medium">Status Workflow</p>
                                <div class="flex flex-wrap items-center gap-3">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ $statusColors[$viewingMessage->status] ?? '' }}">
                                        Current: {{ $statusLabels[$viewingMessage->status] ?? 'Unknown' }}
                                    </span>
                                    
                                    <div class="w-px h-6 bg-zinc-300 dark:bg-zinc-700 mx-2"></div>

                                    @if($viewingMessage->status === 'new')
                                        <button wire:click="updateStatus('in_progress')" class="px-3 py-1 text-xs font-bold rounded-lg bg-yellow-600 text-white hover:bg-yellow-500 transition-colors shadow-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Mark In Progress</button>
                                    @elseif($viewingMessage->status === 'in_progress')
                                        <button wire:click="updateStatus('resolved')" class="px-3 py-1 text-xs font-bold rounded-lg bg-emerald-600 text-white hover:bg-emerald-500 transition-colors shadow-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Mark Resolved</button>
                                    @elseif($viewingMessage->status === 'resolved')
                                        <button wire:click="updateStatus('closed')" class="px-3 py-1 text-xs font-bold rounded-lg bg-zinc-600 text-white hover:bg-zinc-500 transition-colors shadow-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Close Ticket</button>
                                        <button wire:click="updateStatus('in_progress')" class="px-3 py-1 text-xs font-bold rounded-lg bg-yellow-600 text-white hover:bg-yellow-500 transition-colors shadow-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Re-open (In Progress)</button>
                                    @elseif($viewingMessage->status === 'closed')
                                        <span class="text-sm text-zinc-500 italic">This message is closed.</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

</div>
