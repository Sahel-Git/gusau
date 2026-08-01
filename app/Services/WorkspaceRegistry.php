<?php

namespace App\Services;

use App\Constants\CapabilityName;
use Illuminate\Support\Facades\Auth;

class WorkspaceRegistry
{
    /**
     * Map of available workspaces in the ecosystem.
     * This is the absolute single source of truth for metadata, routing, and access control.
     */
    protected array $workspaces = [
        'marketplace' => [
            'name' => 'Marketplace',
            'icon' => 'globe-alt',
            'theme' => 'blue',
            'required_capability' => null,
            'required_role' => null,
            'destination_route' => 'user.dashboard',
            'landing_page' => '/user/dashboard',
        ],
        CapabilityName::BUSINESS => [
            'name' => 'Business Workspace',
            'icon' => 'briefcase',
            'theme' => 'dark-blue',
            'required_capability' => CapabilityName::BUSINESS,
            'required_role' => null,
            'destination_route' => 'business.dashboard',
            'landing_page' => '/business',
        ],
        'admin' => [
            'name' => 'Administration',
            'icon' => 'cog-6-tooth',
            'theme' => 'purple',
            'required_capability' => null,
            'required_role' => 'admin',
            'destination_route' => 'admin.dashboard',
            'landing_page' => '/admin/dashboard',
        ],
    ];

    /**
     * Get all available workspaces for a given user based on their capabilities.
     *
     * @param \App\Models\User $user
     * @return array
     */
    public function getAvailableWorkspacesForUser($user): array
    {
        $available = [];

        foreach ($this->workspaces as $id => $config) {
            if ($this->canUserAccessWorkspace($user, $id)) {
                $available[] = array_merge(['id' => $id], $config);
            }
        }

        return $available;
    }

    /**
     * Check if a user can access a specific workspace.
     *
     * @param \App\Models\User $user
     * @param string $workspaceId
     * @return bool
     */
    public function canUserAccessWorkspace($user, string $workspaceId): bool
    {
        $config = $this->getWorkspace($workspaceId);
        if (!$config) {
            return false;
        }

        // Marketplace is baseline and open to everyone
        if ($workspaceId === 'marketplace') {
            return true;
        }

        // Enforce required role if specified
        if (!empty($config['required_role']) && $user->role !== $config['required_role']) {
            return false;
        }

        // Enforce required capability if specified
        if (!empty($config['required_capability'])) {
            // Check capability grant or vendor role bypass for business
            if ($workspaceId === CapabilityName::BUSINESS && $user->role === 'vendor') {
                return true;
            }
            if (!$user->hasCapability($config['required_capability'])) {
                return false;
            }
        }

        return true;
    }

    /**
     * Get workspace configuration by ID.
     *
     * @param string $id
     * @return array|null
     */
    public function getWorkspace(string $id): ?array
    {
        return $this->workspaces[$id] ?? null;
    }
}
