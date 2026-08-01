<?php
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.app')] class extends Component {
    public $orderId;
    public function mount($id) {
        $this->orderId = $id;
    }
};
?>
<div>
    <livewire:shared.orders.show :orderId="$orderId" routePrefix="vendor.orders" />
</div>
