<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

new class extends Component {
    use WithPagination;

    public function rendering(\Illuminate\View\View $view): void
    {
        $role = Auth::user()->role ?? 'user';
        // Admin retains its isolated layout. All other roles (vendor, user, etc.)
        // render through the Universal Layout so the Workspace Switcher is accessible.
        $layout = $role === 'admin' ? 'admin.layouts.app' : 'components.layouts.app';
        $view->layout($layout);
    }

    public function markAsRead($id)
    {
        $notification = Auth::user()->notifications()->find($id);
        if ($notification) {
            $notification->markAsRead();
        }
    }

    public function clearAll()
    {
        Auth::user()->notifications()->delete();
    }

    public function markAllAsRead()
    {
        Auth::user()->unreadNotifications->markAsRead();
    }

    public function with(): array
    {
        return [
            'notifications' => Auth::user()->notifications()->paginate(15)
        ];
    }
}; ?>

<div class="flex flex-col gap-6 w-full max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">Notifications</h1>
        <div class="flex items-center gap-4">
            @if(Auth::user()->unreadNotifications->count() > 0)
                <button wire:click="markAllAsRead" class="text-sm font-medium text-sky-600 hover:text-sky-500 dark:text-sky-400 dark:hover:text-sky-300 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                    Mark all as read
                </button>
            @endif
            @if(Auth::user()->notifications()->count() > 0)
                <button wire:click="clearAll" wire:confirm="Are you sure you want to permanently clear all notifications?" class="text-sm font-bold text-red-600 hover:text-red-500 dark:text-red-400 dark:hover:text-red-300 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500">
                    Clear All
                </button>
            @endif
        </div>
    </div>

    <div class="bg-white dark:bg-zinc-900 rounded-2xl shadow-sm border border-zinc-200 dark:border-zinc-800 overflow-hidden">
        @if($notifications->isEmpty())
            <div class="p-12 text-center flex flex-col items-center">
                <svg class="h-12 w-12 text-zinc-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
                <p class="text-zinc-500 dark:text-zinc-400 font-medium">You have no notifications yet.</p>
            </div>
        @else
            <ul role="list" class="divide-y divide-zinc-200 dark:divide-zinc-800">
                @foreach($notifications as $notification)
                    @php
                        $isUnread = is_null($notification->read_at);
                        $title = $notification->data['title'] ?? $notification->data['message'] ?? 'Notification';
                        $message = $notification->data['message'] ?? $notification->data['body'] ?? '';
                        $actionUrl = $notification->data['action_url'] ?? $notification->data['url'] ?? null;
                        
                        $priorityColors = [
                            'critical' => 'bg-red-500',
                            'high' => 'bg-amber-500',
                            'medium' => 'bg-sky-500',
                            'low' => 'bg-zinc-400'
                        ];
                        $categoryNames = [
                            'marketplace' => 'Marketplace',
                            'account' => 'Account',
                            'admin' => 'Admin',
                            'system' => 'System',
                            'store' => 'Store'
                        ];
                        $priority = $notification->data['priority'] ?? 'medium';
                        $category = $notification->data['category'] ?? 'system';
                        $dotColor = $priorityColors[$priority] ?? 'bg-sky-500';
                    @endphp
                    <li class="p-4 sm:p-6 hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors {{ $isUnread ? 'bg-sky-50/30 dark:bg-sky-900/10' : '' }}">
                        <div class="flex items-start gap-4">
                            <div class="flex-shrink-0 mt-1">
                                <div class="h-10 w-10 rounded-full flex items-center justify-center {{ $isUnread ? 'bg-sky-100 dark:bg-sky-500/20' : 'bg-zinc-100 dark:bg-zinc-800' }}">
                                    <div class="h-3 w-3 rounded-full {{ $isUnread ? $dotColor : 'bg-zinc-400' }}" title="{{ ucfirst($priority) }} Priority"></div>
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400 border border-zinc-200 dark:border-zinc-700 px-2 py-0.5 rounded-full">{{ $categoryNames[$category] ?? ucfirst($category) }}</span>
                                </div>
                                <p class="text-sm font-bold text-zinc-900 dark:text-white">
                                    {{ $title }}
                                </p>
                                <p class="text-sm text-zinc-600 dark:text-zinc-400 mt-1">
                                    {{ $message }}
                                </p>
                                <div class="mt-2 flex items-center gap-4 text-xs">
                                    <span class="text-zinc-500 dark:text-zinc-500">
                                        {{ $notification->created_at->diffForHumans() }}
                                    </span>
                                    @if($actionUrl)
                                        <a href="{{ $actionUrl }}" class="font-medium text-sky-600 hover:text-sky-500 dark:text-sky-400 dark:hover:text-sky-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 transition-all duration-300">
                                            View Details &rarr;
                                        </a>
                                    @endif
                                </div>
                            </div>
                            @if($isUnread)
                                <div class="flex-shrink-0">
                                    <button wire:click="markAsRead('{{ $notification->id }}')" class="h-2.5 w-2.5 rounded-full bg-sky-600 dark:bg-sky-500 ring-4 ring-white dark:ring-zinc-900 hover:bg-sky-500" title="Mark as read"></button>
                                </div>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
            <div class="p-4 sm:p-6 border-t border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900/50">
                {{ $notifications->links() }}
            </div>
        @endif
    </div>
</div>
