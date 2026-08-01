<?php
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.app')] class extends Component {};
?>
<div>
    <livewire:shared.orders.index routePrefix="vendor.orders" />
</div>
