<?php

namespace App\Services;

use App\Events\WorkspaceSwitched;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class WorkspaceTransitionService
{
    protected const SESSION_KEY = 'active_workspace';

    /**
     * Transition the user to a new workspace context.
     *
     * @param string $toWorkspaceId
     * @return void
     */
    public function transition(string $toWorkspaceId): void
    {
        $user = Auth::user();
        if (!$user) {
            return;
        }

        $fromWorkspaceId = Session::get(self::SESSION_KEY, 'marketplace');

        // 1. Update Session
        Session::put(self::SESSION_KEY, $toWorkspaceId);

        // 2. Update Database Preference
        if ($user->last_workspace !== $toWorkspaceId) {
            $user->update(['last_workspace' => $toWorkspaceId]);
        }

        // 3. Fire Analytics Hook
        if ($fromWorkspaceId !== $toWorkspaceId) {
            WorkspaceSwitched::dispatch(
                $user->id,
                $fromWorkspaceId,
                $toWorkspaceId,
                now()->toIso8601String(),
                request()->header('User-Agent', 'unknown'),
                0 // duration logic can be implemented via frontend beacons later
            );
        }
    }
}
