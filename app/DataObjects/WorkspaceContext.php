<?php

namespace App\DataObjects;

class WorkspaceContext
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly string $icon,
        public readonly array $permissions = [],
        public readonly array $navigation = [],
        public readonly string $theme = 'default',
        public readonly array $breadcrumbs = []
    ) {}
}
