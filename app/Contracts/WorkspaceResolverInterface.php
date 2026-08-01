<?php

namespace App\Contracts;

use App\DataObjects\WorkspaceContext;

interface WorkspaceResolverInterface
{
    /**
     * Set the active workspace state for the UI.
     *
     * @param string $workspaceId
     * @return void
     */
    public function setActiveWorkspace(string $workspaceId): void;

    /**
     * Determine the active workspace context for the current request.
     * Uses memory persistence priority (Request -> Session -> DB -> Default).
     *
     * @return WorkspaceContext
     */
    public function resolveActiveWorkspace(): WorkspaceContext;
}
