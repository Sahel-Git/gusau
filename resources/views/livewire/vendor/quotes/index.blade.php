<?php
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.app')] class extends Component {};
?>
<div>
    <livewire:shared.quotes.index routePrefix="vendor.quotes" />
</div>
