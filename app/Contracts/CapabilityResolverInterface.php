<?php

namespace App\Contracts;

interface CapabilityResolverInterface
{
    /**
     * Resolve capabilities for a given user.
     *
     * @param int $userId
     * @return array
     */
    public function resolve(int $userId): array;
}
