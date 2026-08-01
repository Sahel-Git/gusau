<?php

namespace App\ViewModels;

use App\Services\BusinessContext;
use App\Services\BusinessDashboardService;

class BusinessDashboardViewModel
{
    protected BusinessDashboardService $service;

    public function __construct(protected $user)
    {
        $context = new BusinessContext($this->user);
        $this->service = new BusinessDashboardService($this->user, $context);
    }

    public function getStore()
    {
        $state = $this->service->getMetrics()['state'];
        $storeId = $state->metadata['store_id'] ?? null;
        if ($storeId) {
            return \App\Models\Store::find($storeId);
        }
        return null;
    }

    public function getMetrics(): array
    {
        return $this->service->getMetrics();
    }
}
