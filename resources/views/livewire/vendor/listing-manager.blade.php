<?php
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.app')] class extends Component {
    public $filter = '';
    
    public function mount()
    {
        $this->filter = request()->query('filter', '');
    }
};
?>
<div>
    <livewire:shared.listing-manager :filter="$filter" />
</div>
