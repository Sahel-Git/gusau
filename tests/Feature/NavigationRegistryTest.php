<?php

namespace Tests\Feature;

use App\Constants\CapabilityName;
use App\Services\NavigationRegistry;
use Tests\TestCase;

class NavigationRegistryTest extends TestCase
{
    public function test_business_workspace_navigation_contains_bookings_in_correct_position()
    {
        $registry = new NavigationRegistry();
        $nav = $registry->getNavigationFor(CapabilityName::BUSINESS);
        
        $items = $nav['items'];
        
        // 1, 2, 3: Find Bookings and verify properties
        $bookingsIndex = -1;
        foreach ($items as $index => $item) {
            if ($item['id'] === 'business.bookings') {
                $bookingsIndex = $index;
                $this->assertEquals('Bookings', $item['label']);
                $this->assertEquals('business.bookings', $item['route']);
                break;
            }
        }
        
        $this->assertNotEquals(-1, $bookingsIndex, 'Bookings navigation item not found.');
        
        // 4. Verify position immediately after Services
        $this->assertEquals('business.services', $items[$bookingsIndex - 1]['id']);
        
        // 5. Verify position immediately before Orders
        $this->assertEquals('business.orders', $items[$bookingsIndex + 1]['id']);
    }
}
