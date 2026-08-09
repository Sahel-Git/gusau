<?php

use Livewire\Volt\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;

use Livewire\Attributes\Layout;

new #[Layout('admin.layouts.app')] class extends Component {
    public int $queueBacklog = 0;
    public int $failedJobs = 0;
    public array $recentAuditEvents = [];
    public int $auditEventsCount = 0;

    public function mount()
    {
        $this->refreshStats();
    }

    public function refreshStats()
    {
        try {
            $this->queueBacklog = DB::table('jobs')->count();
        } catch (\Exception $e) {
            $this->queueBacklog = 0;
        }

        try {
            $this->failedJobs = DB::table('failed_jobs')->count();
        } catch (\Exception $e) {
            $this->failedJobs = 0;
        }

        $this->loadAuditEvents();
    }

    private function loadAuditEvents()
    {
        $date = Carbon::today()->format('Y-m-d');
        $logPath = storage_path("logs/audit-{$date}.log");
        
        $events = [];
        $this->auditEventsCount = 0;

        if (File::exists($logPath)) {
            $file = new \SplFileObject($logPath, 'r');
            $file->seek(PHP_INT_MAX);
            $this->auditEventsCount = $file->key(); // Gives total lines memory-safely
            
            $linesToRead = 15;
            $startLine = max(0, $this->auditEventsCount - $linesToRead);
            $file->seek($startLine);
            
            $recentLines = [];
            while (!$file->eof()) {
                $line = $file->current();
                if (trim($line) !== '') {
                    $recentLines[] = $line;
                }
                $file->next();
            }
            
            foreach (array_reverse($recentLines) as $line) {
                // Extract json payload if possible
                preg_match('/audit\.INFO: (\{.*\})/', $line, $matches);
                if (isset($matches[1])) {
                    $events[] = json_decode($matches[1], true);
                }
            }
        }
        
        $this->recentAuditEvents = $events;
    }
}; ?>

<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">Operational Monitor</h1>
        <button wire:click="refreshStats" class="flex items-center gap-2 bg-white dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 px-4 py-2 rounded-lg text-sm font-medium text-zinc-700 dark:text-zinc-300 hover:bg-zinc-50 dark:hover:bg-zinc-700/50 transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
            Refresh
        </button>
    </div>

    <!-- Metrics -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white dark:bg-zinc-900 p-6 rounded-2xl shadow-sm border border-zinc-200 dark:border-zinc-800">
            <div class="flex items-center gap-4">
                <div class="h-12 w-12 rounded-xl bg-sky-50 dark:bg-sky-500/10 flex items-center justify-center text-sky-600 dark:text-sky-400">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Queue Backlog</p>
                    <p class="text-2xl font-bold text-zinc-900 dark:text-white">{{ $queueBacklog }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-zinc-900 p-6 rounded-2xl shadow-sm border border-zinc-200 dark:border-zinc-800">
            <div class="flex items-center gap-4">
                <div class="h-12 w-12 rounded-xl bg-red-50 dark:bg-red-500/10 flex items-center justify-center text-red-600 dark:text-red-400">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Failed Jobs</p>
                    <p class="text-2xl font-bold text-zinc-900 dark:text-white">{{ $failedJobs }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-zinc-900 p-6 rounded-2xl shadow-sm border border-zinc-200 dark:border-zinc-800">
            <div class="flex items-center gap-4">
                <div class="h-12 w-12 rounded-xl bg-emerald-50 dark:bg-emerald-500/10 flex items-center justify-center text-emerald-600 dark:text-emerald-400">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Audit Events Today</p>
                    <p class="text-2xl font-bold text-zinc-900 dark:text-white">{{ $auditEventsCount }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Audit Logs -->
    <div class="bg-white dark:bg-zinc-900 rounded-2xl shadow-sm border border-zinc-200 dark:border-zinc-800 overflow-hidden">
        <div class="px-6 py-5 border-b border-zinc-200 dark:border-zinc-800 flex justify-between items-center">
            <h3 class="text-lg font-bold text-zinc-900 dark:text-white">Recent Enterprise Operations</h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-zinc-50 dark:bg-zinc-900 border-b border-zinc-200 dark:border-zinc-800">
                    <tr>
                        <th class="px-6 py-3 font-semibold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider text-xs">Timestamp</th>
                        <th class="px-6 py-3 font-semibold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider text-xs">Actor</th>
                        <th class="px-6 py-3 font-semibold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider text-xs">Action</th>
                        <th class="px-6 py-3 font-semibold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider text-xs">Target</th>
                        <th class="px-6 py-3 font-semibold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider text-xs">Context</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                    @forelse($recentAuditEvents as $event)
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                            <td class="px-6 py-4 text-zinc-500 dark:text-zinc-400">
                                {{ \Carbon\Carbon::parse($event['timestamp'])->format('H:i:s') }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <span class="font-medium text-zinc-900 dark:text-white">{{ $event['actor_name'] }}</span>
                                    <span class="text-[10px] font-bold uppercase tracking-wider bg-zinc-100 dark:bg-zinc-800 text-zinc-500 px-1.5 py-0.5 rounded">{{ $event['actor_role'] }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 font-semibold text-sky-600 dark:text-sky-400">
                                {{ $event['action'] }}
                            </td>
                            <td class="px-6 py-4 text-zinc-900 dark:text-white">
                                {{ $event['target'] }}
                            </td>
                            <td class="px-6 py-4 text-xs text-zinc-500 dark:text-zinc-400">
                                @if(!empty($event['context']))
                                    <pre class="bg-zinc-50 dark:bg-zinc-950 p-2 rounded border border-zinc-200 dark:border-zinc-800 overflow-hidden text-ellipsis">{{ json_encode($event['context']) }}</pre>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-zinc-500 dark:text-zinc-400">
                                No operational events logged today.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
