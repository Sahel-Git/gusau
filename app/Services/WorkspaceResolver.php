<?php

namespace App\Services;

use App\Contracts\WorkspaceResolverInterface;
use App\DataObjects\WorkspaceContext;
use App\Constants\CapabilityName;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class WorkspaceResolver implements WorkspaceResolverInterface
{
    protected const SESSION_KEY = 'active_workspace';

    protected WorkspaceRegistry $registry;

    public function __construct(WorkspaceRegistry $registry)
    {
        $this->registry = $registry;
    }

    public function setActiveWorkspace(string $workspaceId): void
    {
        if (!$this->registry->getWorkspace($workspaceId)) {
            return;
        }

        // Set session memory
        Session::put(self::SESSION_KEY, $workspaceId);

        // Set database persistent memory
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->last_workspace !== $workspaceId) {
                // We use update() to avoid updating timestamps if we want, or just save()
                $user->update(['last_workspace' => $workspaceId]);
            }
        }
    }

    public function resolveActiveWorkspace(): WorkspaceContext
    {
        $workspaceId = $this->determineWorkspaceId();
        
        $config = $this->registry->getWorkspace($workspaceId) ?? $this->registry->getWorkspace('marketplace');

        return new WorkspaceContext(
            id: $workspaceId,
            name: $config['name'],
            icon: $config['icon'],
            permissions: [], // Can be populated from SMIA
            navigation: [], // Migrated to NavigationRegistry
            theme: $config['theme'],
            breadcrumbs: []
        );
    }

    protected function determineWorkspaceId(): string
    {
        // 1. Session Memory
        if (Session::has(self::SESSION_KEY)) {
            $id = Session::get(self::SESSION_KEY);
            if ($id && $this->canAccess($id)) {
                return $id;
            }
        }

        // 2. Database Preference Memory
        if (Auth::check()) {
            $id = Auth::user()->last_workspace;
            if ($id && $this->canAccess($id)) {
                // Sync to session
                Session::put(self::SESSION_KEY, $id);
                return $id;
            }
        }

        // 3. Role-Based Default
        // Vendor is a legacy routing namespace, not a workspace.
        // When no session or DB preference exists, vendor-role users enter the
        // Business workspace context — their route middleware already ensures access.
        if (Auth::check() && Auth::user()->role === 'vendor') {
            return CapabilityName::BUSINESS;
        }

        // 4. Universal Fallback
        return 'marketplace';
    }

    protected function canAccess(string $workspaceId): bool
    {
        if (Auth::check()) {
            return $this->registry->canUserAccessWorkspace(Auth::user(), $workspaceId);
        }

        return $workspaceId === 'marketplace';
    }
}
