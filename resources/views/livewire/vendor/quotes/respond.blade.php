<?php
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.app')] class extends Component {
    public $quoteRequestId;
    public function mount($id) {
        $this->quoteRequestId = $id;
    }
};
?>
<div>
    <livewire:shared.quotes.respond :id="$quoteRequestId" routePrefix="vendor.quotes" />
</div>
