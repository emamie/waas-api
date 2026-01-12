<?php

namespace Emamie\Base\Services;

class PackageDomainService
{
    /**
     * Check if a package is currently active
     *
     * @param string $packageName
     * @return bool
     */
    public function isActivePackage(string $packageName): bool
    {
        if (!config('packages.package_routing_enabled', true)) {
            return true; // In production, all packages are available
        }

        $activePackage = config('packages.active_package');
        
        // If no active package is set, all packages are active
        if (empty($activePackage)) {
            return true;
        }

        return $activePackage === $packageName;
    }

    /**
     * Get the currently active package
     *
     * @return string|null
     */
    public function getActivePackage(): ?string
    {
        if (!config('packages.package_routing_enabled', true)) {
            return null; // In production, return null to indicate all packages
        }

        return config('packages.active_package');
    }

    /**
     * Check if package routing is enabled
     *
     * @return bool
     */
    public function isPackageRoutingEnabled(): bool
    {
        return config('packages.package_routing_enabled', true);
    }
}
