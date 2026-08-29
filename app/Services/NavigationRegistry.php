<?php

namespace App\Services;

use App\Constants\CapabilityName;

class NavigationRegistry
{
    /**
     * Map of navigation structures for each workspace.
     */
    protected array $navigation = [
        'marketplace' => [
            'heading' => 'Marketplace Workspace',
            'items' => [
                [
                    'id' => 'marketplace.dashboard',
                    'label' => 'Overview',
                    'icon' => 'home',
                    'route' => 'user.dashboard',
                    'match' => 'user/dashboard',
                ],
                [
                    'id' => 'marketplace.home',
                    'label' => 'Shop Home',
                    'icon' => 'globe-alt',
                    'route' => 'home',
                ],
                [
                    'id' => 'marketplace.quotes',
                    'label' => 'My Quotes',
                    'icon' => 'clipboard-document-list',
                    'route' => 'user.quotes.index',
                ],
                [
                    'id' => 'marketplace.cart',
                    'label' => 'Cart',
                    'icon' => 'shopping-cart',
                    'route' => 'cart.index',
                ],
                [
                    'id' => 'marketplace.business_gateway',
                    'label' => 'Business Centre',
                    'icon' => 'building-storefront',
                    'route' => 'business.onboarding',
                    'match' => 'user/business-centre',
                ],
            ]
        ],
        CapabilityName::BUSINESS => [
            'heading' => 'Business Workspace',
            'items' => [
                [
                    'id' => 'business.dashboard',
                    'label' => 'Overview',
                    'icon' => 'briefcase',
                    'route' => 'business.dashboard',
                    'match' => 'business'
                ],
                [
                    'id' => 'business.products',
                    'label' => 'Products',
                    'icon' => 'cube',
                    'route' => 'business.products',
                ],
                [
                    'id' => 'business.services',
                    'label' => 'Services',
                    'icon' => 'wrench-screwdriver',
                    'route' => 'business.services',
                ],
                [
                    'id' => 'business.bookings',
                    'label' => 'Bookings',
                    'icon' => 'calendar-days',
                    'route' => 'business.bookings',
                ],
                [
                    'id' => 'business.orders',
                    'label' => 'Orders',
                    'icon' => 'shopping-cart',
                    'route' => 'business.orders.index',
                ],
                [
                    'id' => 'business.quotes',
                    'label' => 'Quote Centre',
                    'icon' => 'clipboard-document-list',
                    'route' => 'business.quotes.index',
                ],
                [
                    'id' => 'business.store',
                    'label' => 'Store Profile',
                    'icon' => 'building-storefront',
                    'route' => 'business.store',
                ],
                [
                    'id' => 'business.verification',
                    'label' => 'Verification',
                    'icon' => 'shield-check',
                    'route' => 'business.verification',
                ],
                [
                    'id' => 'business.settings',
                    'label' => 'Settings',
                    'icon' => 'cog-6-tooth',
                    'route' => 'business.settings',
                ],
                [
                    'id' => 'business.analytics',
                    'label' => 'Analytics',
                    'icon' => 'chart-bar',
                    'route' => 'business.analytics',
                ],
                [
                    'id' => 'business.wallet',
                    'label' => 'Wallet & Payouts',
                    'icon' => 'banknotes',
                    'route' => 'business.wallet',
                ],
            ]
        ],
    ];

    /**
     * Get navigation structure for a specific workspace.
     *
     * @param string $workspaceId
     * @return array
     */
    public function getNavigationFor(string $workspaceId): array
    {
        return $this->navigation[$workspaceId] ?? $this->navigation['marketplace'];
    }
}
