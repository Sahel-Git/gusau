<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class AuditLogger
{
    /**
     * Log a standardized enterprise audit event.
     *
     * @param string $action
     * @param string $target
     * @param array $context
     * @param object|null $actor
     * @return void
     */
    public static function log(string $action, string $target, array $context = [], $actor = null): void
    {
        $actor = $actor ?? Auth::user();
        
        $payload = [
            'timestamp' => now()->toIso8601String(),
            'actor_id' => $actor ? $actor->id : 'system',
            'actor_name' => $actor ? $actor->name : 'System',
            'actor_role' => $actor ? ($actor->role ?? 'user') : 'system',
            'action' => $action,
            'target' => $target,
            'context' => $context,
            'ip_address' => request()->ip() ?? '127.0.0.1',
            'user_agent' => request()->userAgent() ?? 'CLI',
        ];

        try {
            Log::channel('audit')->info(json_encode($payload));
        } catch (\Throwable $e) {
            // Fail safely: record the audit failure to the standard application log
            // but NEVER interrupt the underlying business transaction.
            Log::error('Audit logging failed: ' . $e->getMessage(), [
                'intended_action' => $action,
                'target' => $target
            ]);
        }
    }
}
