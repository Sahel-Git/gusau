<?php

use Livewire\Volt\Component;
use Illuminate\Support\Facades\Auth;

new class extends Component {
    public int $unreadCount = 0;
    public array $latestNotifications = [];
    public bool $hasLoaded = false;

    public function mount()
    {
        $this->updateUnreadCount();
    }

    public function updateUnreadCount()
    {
        $this->unreadCount = Auth::user()->unreadNotifications()->count();
    }

    public function loadNotifications()
    {
        if (!$this->hasLoaded) {
            $this->latestNotifications = Auth::user()->notifications()->take(5)->get()->map(function($notification) {
                return [
                    'id' => $notification->id,
                    'title' => $notification->data['title'] ?? $notification->data['message'] ?? 'Notification',
                    'message' => $notification->data['message'] ?? $notification->data['body'] ?? '',
                    'action_url' => $notification->data['action_url'] ?? $notification->data['url'] ?? null,
                    'is_unread' => is_null($notification->read_at),
                    'created_at' => $notification->created_at->diffForHumans()
                ];
            })->toArray();
            $this->hasLoaded = true;
        }
    }

    public function markAsReadAndRedirect($id, $url = null)
    {
        $notification = Auth::user()->notifications()->find($id);
        if ($notification) {
            $notification->markAsRead();
        }
        
        if ($url) {
            $this->redirect($url);
        } else {
            // Reload if no URL
            $this->hasLoaded = false;
            $this->updateUnreadCount();
            $this->loadNotifications();
        }
    }

    public function clearAll()
    {
        Auth::user()->notifications()->delete();
        $this->updateUnreadCount();
        $this->hasLoaded = false;
        $this->loadNotifications();
    }

    public function markAllAsRead()
    {
        Auth::user()->unreadNotifications->markAsRead();
        $this->updateUnreadCount();
        $this->hasLoaded = false;
        $this->loadNotifications();
    }
}; ?>

<div wire:poll.60s="updateUnreadCount" class="relative">
    <flux:dropdown position="bottom" align="end">
        <button wire:click="loadNotifications" class="relative p-2 rounded-full hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors focus:outline-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
            <flux:icon name="bell" class="w-5 h-5 text-zinc-600 dark:text-zinc-300" />
            @if($unreadCount > 0)
                <span class="absolute top-1 right-1 bg-red-500 text-white text-[10px] font-bold rounded-full h-4 min-w-[16px] flex items-center justify-center px-1 shadow-sm border-2 border-white dark:border-zinc-900">
                    {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                </span>
            @endif
        </button>

        <flux:menu class="w-[320px] p-0 overflow-hidden sm:w-[380px]">
            <div class="px-4 py-3 border-b border-zinc-200 dark:border-zinc-700/50 bg-zinc-50/50 dark:bg-zinc-800/50 flex justify-between items-center">
                <span class="font-semibold text-sm text-zinc-900 dark:text-white">Notifications</span>
                <div class="flex items-center gap-2">
                    @if(Auth::user()->notifications()->count() > 0)
                        <button wire:click.stop="clearAll" wire:confirm="Are you sure you want to permanently clear all notifications?" class="text-xs font-semibold text-red-500 hover:text-red-600 dark:hover:text-red-400 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500 rounded px-1">Clear all</button>
                    @endif
                    @if($unreadCount > 0)
                        <button wire:click.stop="markAllAsRead" class="text-xs font-semibold text-zinc-500 hover:text-sky-600 dark:hover:text-sky-400 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 rounded px-1">Mark all read</button>
                        <span class="text-xs font-medium text-sky-600 dark:text-sky-400 bg-sky-50 dark:bg-sky-500/10 px-2 py-0.5 rounded-full">{{ $unreadCount }} unread</span>
                    @endif
                </div>
            </div>

            <div class="max-h-[360px] overflow-y-auto">
                @if(!$hasLoaded)
                    <div class="p-6 text-center text-sm text-zinc-500 flex flex-col items-center gap-2">
                        <svg class="animate-spin h-5 w-5 text-zinc-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Loading...
                    </div>
                @elseif(empty($latestNotifications))
                    <div class="p-6 text-center flex flex-col items-center">
                        <svg class="h-8 w-8 text-zinc-300 dark:text-zinc-600 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        <p class="text-sm text-zinc-500 dark:text-zinc-400">All caught up!</p>
                    </div>
                @else
                    <ul class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @foreach($latestNotifications as $notification)
                            @php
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
                                $priority = $notification['priority'] ?? 'medium';
                                $category = $notification['category'] ?? 'system';
                                $dotColor = $priorityColors[$priority] ?? 'bg-sky-500';
                            @endphp
                            <li>
                                <button wire:click="markAsReadAndRedirect('{{ $notification['id'] }}', '{{ $notification['action_url'] }}')" class="w-full text-left p-4 hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors {{ $notification['is_unread'] ? 'bg-sky-50/30 dark:bg-sky-900/10' : '' }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                                    <div class="flex gap-3">
                                        @if($notification['is_unread'])
                                            <div class="flex-shrink-0 mt-1.5">
                                                <div class="h-2 w-2 rounded-full {{ $dotColor }}" title="{{ ucfirst($priority) }} Priority"></div>
                                            </div>
                                        @endif
                                        <div class="flex-1 min-w-0">
                                            <div class="flex justify-between items-start gap-2 mb-0.5">
                                                <span class="text-[9px] font-bold uppercase tracking-wider text-zinc-400 dark:text-zinc-500">{{ $categoryNames[$category] ?? ucfirst($category) }}</span>
                                                <span class="text-[10px] text-zinc-400 dark:text-zinc-500">{{ $notification['created_at'] }}</span>
                                            </div>
                                            <p class="text-sm font-bold text-zinc-900 dark:text-white truncate">
                                                {{ $notification['title'] }}
                                            </p>
                                            <p class="text-xs text-zinc-600 dark:text-zinc-400 mt-0.5 line-clamp-2">
                                                {{ $notification['message'] }}
                                            </p>
                                        </div>
                                    </div>
                                </button>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div class="p-2 border-t border-zinc-200 dark:border-zinc-700/50 bg-zinc-50/50 dark:bg-zinc-800/50">
                <a href="{{ route('notifications.index') }}" class="block w-full text-center px-4 py-2 text-xs font-semibold text-sky-600 dark:text-sky-400 hover:text-sky-700 dark:hover:text-sky-300 rounded-md hover:bg-sky-50 dark:hover:bg-sky-500/10 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                    View all notifications
                </a>
            </div>
        </flux:menu>
    </flux:dropdown>
</div>
