<?php

namespace App\Providers;

use App\Support\WindowsSafeMountedDirectories;
use Illuminate\Support\ServiceProvider;
use Livewire\Volt\MountedDirectories;
use Livewire\Volt\Volt;

class VoltServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * Override the MountedDirectories singleton with our Windows-safe version
     * BEFORE Volt's own VoltServiceProvider boots, so that
     * isWithinMountedDirectory() correctly handles mixed path separators on Windows.
     */
    public function register(): void
    {
        // Replace the singleton so all Volt path-matching uses normalised separators.
        $this->app->singleton(MountedDirectories::class, WindowsSafeMountedDirectories::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        Volt::mount([
            config('livewire.view_path', resource_path('views/livewire')),
            resource_path('views/pages'),
        ]);
    }
}
