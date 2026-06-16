<flux:navlist.item icon="home" :href="route('vendor.dashboard')" :current="request()->routeIs('vendor.dashboard')" wire:navigate>Dashboard</flux:navlist.item>

<flux:navlist.group heading="Commerce">
    <flux:navlist.item icon="shopping-bag" :href="route('vendor.listings', ['filter' => 'product'])" :current="request()->routeIs('vendor.listings') && request()->query('filter') === 'product'" wire:navigate>Products</flux:navlist.item>
    <flux:navlist.item icon="briefcase" :href="route('vendor.listings', ['filter' => 'service'])" :current="request()->routeIs('vendor.listings') && request()->query('filter') === 'service'" wire:navigate>Services</flux:navlist.item>
    <flux:navlist.item icon="shopping-cart" :href="route('vendor.orders')" :current="request()->routeIs('vendor.orders*')" wire:navigate>Orders</flux:navlist.item>
    <flux:navlist.item icon="calendar" :href="route('vendor.bookings')" :current="request()->routeIs('vendor.bookings')" wire:navigate>Bookings</flux:navlist.item>
</flux:navlist.group>

<flux:navlist.item icon="banknotes" :href="route('vendor.wallet')" :current="request()->routeIs('vendor.wallet')" wire:navigate>Wallet & Payouts</flux:navlist.item>
<flux:navlist.item icon="star" href="#" wire:navigate>Reviews</flux:navlist.item>
<flux:navlist.item icon="chart-bar" :href="route('vendor.analytics')" :current="request()->routeIs('vendor.analytics')" wire:navigate>Analytics</flux:navlist.item>
<flux:navlist.item icon="inbox" :href="route('store.show', auth()->user()->store?->slug ?? '')" target="_blank">View Storefront</flux:navlist.item>

