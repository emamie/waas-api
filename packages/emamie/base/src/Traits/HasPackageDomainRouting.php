<?php

namespace Emamie\Base\Traits;

trait HasPackageDomainRouting
{
    /**
     * Check if routes should be loaded based on active package configuration
     *
     * @param string $packageName The full package name (e.g., 'emamie/trader')
     * @return bool
     */
    protected function shouldLoadRoutes(string $packageName): bool
    {
        // Base package routes always load
        if ($packageName === 'emamie/base') {
            return true;
        }

        // If package routing is disabled, always load routes
        if (!config('packages.package_routing_enabled', true)) {
            return true;
        }

        $activePackage = config('packages.active_package');

        // If no active package is set, load all packages
        if (empty($activePackage)) {
            return true;
        }

        // Load routes only if this package is the active one
        return $activePackage === $packageName;
    }
}
