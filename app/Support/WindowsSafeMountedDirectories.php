<?php

namespace App\Support;

use Livewire\Volt\MountedDirectories;

/**
 * Windows-safe override of MountedDirectories.
 *
 * On Windows, Livewire's component finder can produce mixed-slash paths
 * (e.g. "C:\PROJECTS\app\resources\views/livewire/user/category-page.blade.php"),
 * while resource_path() returns all-backslash paths. The default
 * isWithinMountedDirectory() check uses str_starts_with(), which fails when
 * the separators differ. This subclass normalises both sides to forward
 * slashes before comparing.
 */
class WindowsSafeMountedDirectories extends MountedDirectories
{
    /**
     * Determine if the given path is within a mounted directory.
     * Normalises directory separators to forward slashes before comparing.
     */
    public function isWithinMountedDirectory(string $path): bool
    {
        $normalizedPath = str_replace('\\', '/', $path);

        return collect($this->paths)
            ->pluck('path')
            ->contains(fn (string $m) => str_starts_with($normalizedPath, str_replace('\\', '/', $m)));
    }
}
