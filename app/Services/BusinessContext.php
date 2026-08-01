<?php

namespace App\Services;

use App\Models\User;
use App\Models\Store;
use App\DataObjects\BusinessState;
use Illuminate\Support\Facades\Auth;

class BusinessContext
{
    protected ?User $user;
    protected ?Store $store = null;
    protected ?BusinessState $state = null;

    public function __construct(?User $user = null)
    {
        $this->user = $user ?? Auth::user();
        if ($this->user) {
            // Retrieve store explicitly without using Auth::user()->store dynamic property
            $this->store = Store::where('user_id', $this->user->id)->first();
        }
    }

    public function getState(): BusinessState
    {
        if ($this->state) {
            return $this->state;
        }

        $hasWorkspace = $this->user && $this->user->hasCapability(\App\Constants\CapabilityName::BUSINESS);
        $hasStore = $this->store !== null;
        $isVerified = $hasStore && $this->store->isActive();
        $canPublish = $isVerified; // Simplified for Foundation phase
        $canTrade = $isVerified;

        $this->state = new BusinessState(
            hasWorkspace: $hasWorkspace,
            hasStore: $hasStore,
            isVerified: $isVerified,
            canPublish: $canPublish,
            canTrade: $canTrade,
            metadata: [
                'store_status' => $this->store ? $this->store->status : 'none',
                'store_id' => $this->store ? $this->store->id : null,
            ]
        );

        return $this->state;
    }

    public function hasStore(): bool
    {
        return $this->getState()->hasStore;
    }

    public function isVerified(): bool
    {
        return $this->getState()->isVerified;
    }

    public function canPublish(): bool
    {
        return $this->getState()->canPublish;
    }

    public function canTrade(): bool
    {
        return $this->getState()->canTrade;
    }
}
