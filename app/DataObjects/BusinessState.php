<?php

namespace App\DataObjects;

class BusinessState
{
    public function __construct(
        public readonly bool $hasWorkspace = false,
        public readonly bool $hasStore = false,
        public readonly bool $isVerified = false,
        public readonly bool $canPublish = false,
        public readonly bool $canTrade = false,
        public readonly array $metadata = []
    ) {}
}
