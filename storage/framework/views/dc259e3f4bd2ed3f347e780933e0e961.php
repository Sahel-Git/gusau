<?php

use Livewire\Volt\Actions;
use Livewire\Volt\CompileContext;
use Livewire\Volt\Contracts\Compiled;
use Livewire\Volt\Component;

new class extends Component implements Livewire\Volt\Contracts\FunctionalComponent
{
    public static CompileContext $__context;

    use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

    public $selectedCategoryId;

    public $search;

    public $location;

    public $filter;

    public function mount()
    {
        (new Actions\InitializeState)->execute(static::$__context, $this, get_defined_vars());

        (new Actions\CallHook('mount'))->execute(static::$__context, $this, get_defined_vars());
    }

    #[\Livewire\Attributes\Computed()]
    public function categories()
    {
        $arguments = [static::$__context, $this, func_get_args()];

        return (new Actions\CallMethod('categories'))->execute(...$arguments);
    }

    #[\Livewire\Attributes\Computed()]
    public function topRated()
    {
        $arguments = [static::$__context, $this, func_get_args()];

        return (new Actions\CallMethod('topRated'))->execute(...$arguments);
    }

    #[\Livewire\Attributes\Computed()]
    public function recentlyActive()
    {
        $arguments = [static::$__context, $this, func_get_args()];

        return (new Actions\CallMethod('recentlyActive'))->execute(...$arguments);
    }

    #[\Livewire\Attributes\Computed()]
    public function newListings()
    {
        $arguments = [static::$__context, $this, func_get_args()];

        return (new Actions\CallMethod('newListings'))->execute(...$arguments);
    }

    #[\Livewire\Attributes\Computed()]
    public function allListings()
    {
        $arguments = [static::$__context, $this, func_get_args()];

        return (new Actions\CallMethod('allListings'))->execute(...$arguments);
    }

    public function selectCategory($id)
    {
        $arguments = [static::$__context, $this, func_get_args()];

        return (new Actions\CallMethod('selectCategory'))->execute(...$arguments);
    }

};