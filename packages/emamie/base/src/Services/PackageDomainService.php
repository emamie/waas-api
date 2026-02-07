<?php

namespace Emamie\Base\Services;

class PackageDomainService
{
    /**
     * Get the currently active package
     *
     * @return string|null The active package name (e.g., 'emamie/trader') or null if none is set
     */
    public function getActivePackage(): ?string
    {
        $activePackage = config('packages.active_package');
        
        // Return null if empty, otherwise return the package name
        return empty($activePackage) ? null : $activePackage;
    }

    /**
     * Set the active package
     *
     * @param string|null $packageName The package name to set as active (e.g., 'emamie/trader')
     * @return void
     */
    public function setActivePackage(?string $packageName): void
    {
        config(['packages.active_package' => $packageName]);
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

    /**
     * Get all available packages
     *
     * @return array Array of package short names mapped to full package names
     */
    public function getAvailablePackages(): array
    {
        return [
            'trader' => 'emamie/trader',
            'waas' => 'hafez/waas',
            'shop' => 'hafez/shop',
        ];
    }

    /**
     * Get full package name from short name
     *
     * @param string $shortName The short package name (e.g., 'trader')
     * @return string|null The full package name or null if not found
     */
    public function getFullPackageName(string $shortName): ?string
    {
        $packages = $this->getAvailablePackages();
        return $packages[$shortName] ?? null;
    }

    /**
     * Check if a package is currently active
     *
     * @param string $packageName The package name to check (full or short name)
     * @return bool
     */
    public function isPackageActive(string $packageName): bool
    {
        $activePackage = $this->getActivePackage();
        
        // If no active package is set, all packages are considered active
        if ($activePackage === null) {
            return true;
        }

        // Check if the provided package name matches the active package
        if ($packageName === $activePackage) {
            return true;
        }

        // Check if it's a short name that matches
        $fullName = $this->getFullPackageName($packageName);
        return $fullName === $activePackage;
    }
}
