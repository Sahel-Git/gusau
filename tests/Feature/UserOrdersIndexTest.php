<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * OPT-2 Regression Test — /user/orders pagination (Sprint 8.5-G)
 *
 * Covers the specific risk surface of the OPT-2 change:
 *   - Replacing unbounded ->get() with ->paginate(20) + Livewire WithPagination.
 *
 * Verifies:
 *   1. Authenticated users see only their own orders (user isolation).
 *   2. Orders are displayed newest-first (latest() ordering preserved).
 *   3. Empty-state renders correctly when the user has no orders.
 *   4. Page size is 20 — exactly 20 orders are rendered on page 1 of 21.
 *   5. Page 2 contains the 21st (oldest) order — pagination navigates correctly.
 *   6. A second user's orders never appear on the first user's page.
 *   7. Unauthenticated access redirects to login.
 *
 * Schema notes:
 *   - store_id is nullable on orders (added in 2026_04_23 migration).
 *   - Omitting store_id is valid and simplest for these isolation tests.
 *   - Only scalar columns are accessed in the template (id, total_amount, status).
 */
class UserOrdersIndexTest extends TestCase
{
    use RefreshDatabase;

    // ─── Helpers ────────────────────────────────────────────────────────────────

    /**
     * Create a minimal valid Order for $user.
     * store_id is nullable; omitted here to keep fixtures lean.
     */
    private function makeOrder(User $user, array $overrides = []): Order
    {
        return Order::create(array_merge([
            'user_id'      => $user->id,
            'total_amount' => 5000,
            'status'       => 'pending',
        ], $overrides));
    }

    // ─── Tests ──────────────────────────────────────────────────────────────────

    #[Test]
    public function authenticated_user_sees_only_their_own_orders(): void
    {
        $user  = User::factory()->create();
        $other = User::factory()->create();

        $myOrder    = $this->makeOrder($user);
        $theirOrder = $this->makeOrder($other);

        $response = $this->actingAs($user)->get('/user/orders');

        $response->assertOk();
        $response->assertSee('Order #' . $myOrder->id);
        $response->assertDontSee('Order #' . $theirOrder->id);
    }

    #[Test]
    public function another_users_orders_never_appear_even_on_later_pages(): void
    {
        $user  = User::factory()->create();
        $other = User::factory()->create();

        // Create 21 of user's own orders and 5 of other user's orders
        for ($i = 0; $i < 21; $i++) {
            $this->makeOrder($user);
        }
        $intruder = $this->makeOrder($other);

        // Page 1
        $this->actingAs($user)
            ->get('/user/orders')
            ->assertOk()
            ->assertDontSee('Order #' . $intruder->id);

        // Page 2
        $this->actingAs($user)
            ->get('/user/orders?page=2')
            ->assertOk()
            ->assertDontSee('Order #' . $intruder->id);
    }

    #[Test]
    public function orders_are_displayed_newest_first(): void
    {
        $user = User::factory()->create();

        // Create two orders with explicit timestamps so ordering is deterministic
        $older = $this->makeOrder($user);
        $older->forceFill(['created_at' => now()->subSeconds(10)])->save();

        $newer = $this->makeOrder($user);
        $newer->forceFill(['created_at' => now()])->save();

        $response = $this->actingAs($user)->get('/user/orders');
        $response->assertOk();

        $content = $response->getContent();
        $newerPos = strpos($content, 'Order #' . $newer->id);
        $olderPos = strpos($content, 'Order #' . $older->id);

        $this->assertNotFalse($newerPos, 'Newer order not found in response');
        $this->assertNotFalse($olderPos, 'Older order not found in response');
        $this->assertLessThan(
            $olderPos,
            $newerPos,
            'Newest order should appear before older order in HTML (latest-first)'
        );
    }

    #[Test]
    public function empty_state_is_shown_when_user_has_no_orders(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/user/orders');

        $response->assertOk();
        $response->assertSee('No Orders Yet');
        $response->assertDontSee('Order #');
    }

    #[Test]
    public function page_one_renders_exactly_20_orders_when_21_exist(): void
    {
        $user = User::factory()->create();

        for ($i = 0; $i < 21; $i++) {
            $this->makeOrder($user);
        }

        $response = $this->actingAs($user)->get('/user/orders');
        $response->assertOk();

        // Count "Order #" occurrences — each order card contains exactly one
        $orderCount = substr_count($response->getContent(), 'Order #');
        $this->assertSame(
            20,
            $orderCount,
            'Page 1 should render exactly 20 order cards (page size = 20)'
        );
    }

    #[Test]
    public function page_two_contains_the_21st_oldest_order(): void
    {
        $user = User::factory()->create();

        // Create the order that will end up on page 2.
        // Use a distinctive total_amount (₦99999) as a unique sentinel
        // so we can assert its presence/absence without relying on the order ID,
        // which could appear incidentally inside Livewire pagination wire:key strings.
        $oldest = $this->makeOrder($user, ['total_amount' => 99999]);
        $oldest->forceFill(['created_at' => now()->subHour()])->save();

        // Create 20 newer orders that will fill page 1
        for ($i = 0; $i < 20; $i++) {
            $this->makeOrder($user, ['total_amount' => 1000 + $i]);
        }

        // Page 1: the sentinel ₦99,999 order must NOT appear (it is on page 2)
        $this->actingAs($user)
            ->get('/user/orders')
            ->assertOk()
            ->assertDontSee('99,999.00');

        // Page 2: the sentinel order MUST appear
        $this->actingAs($user)
            ->get('/user/orders?page=2')
            ->assertOk()
            ->assertSee('99,999.00');
    }

    #[Test]
    public function unauthenticated_user_is_redirected_to_login(): void
    {
        $response = $this->get('/user/orders');

        $response->assertRedirect('/login');
    }
}
