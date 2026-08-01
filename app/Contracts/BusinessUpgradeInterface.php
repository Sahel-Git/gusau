<?php

namespace App\Contracts;

use Illuminate\Http\Request;

interface BusinessUpgradeInterface
{
    /**
     * Process a business upgrade request.
     *
     * @param Request $request
     * @return bool
     */
    public function processUpgrade(Request $request): bool;
}
