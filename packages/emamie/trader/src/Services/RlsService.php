<?php

namespace Emamie\Trader\Services;

use Illuminate\Support\Facades\DB;
use Emamie\Trader\Models\Site;

class RlsService
{
    /**
     * Set the RLS context for the current database connection
     * This sets PostgreSQL session variables that are used by RLS policies
     *
     * @param string|null $domain The current domain
     * @param string|null $userId The current user ID
     * @return void
     */
    public static function setContext(?string $domain = null, ?string $userId = null): void
    {
        $connectionName = config('trader.database.connection', 'pgsql');
        $connection = DB::connection($connectionName);
        
        // Only set RLS context for PostgreSQL connections
        if ($connection->getDriverName() !== 'pgsql') {
            return;
        }
        
        try {
            if ($domain) {
                $connection->statement("SET app.current_domain = ?", [$domain]);
            } else {
                $connection->statement("SET app.current_domain = ''");
            }

            if ($userId) {
                $connection->statement("SET app.current_user_id = ?", [$userId]);
            } else {
                $connection->statement("SET app.current_user_id = ''");
            }
        } catch (\Exception $e) {
            // Log error but don't fail the request
            \Illuminate\Support\Facades\Log::warning('Failed to set RLS context: ' . $e->getMessage());
        }
    }

    /**
     * Clear the RLS context
     *
     * @return void
     */
    public static function clearContext(): void
    {
        $connectionName = config('trader.database.connection', 'pgsql');
        $connection = DB::connection($connectionName);
        
        // Only clear RLS context for PostgreSQL connections
        if ($connection->getDriverName() !== 'pgsql') {
            return;
        }
        
        try {
            $connection->statement("SET app.current_domain = ''");
            $connection->statement("SET app.current_user_id = ''");
        } catch (\Exception $e) {
            // Log error but don't fail the request
            \Illuminate\Support\Facades\Log::warning('Failed to clear RLS context: ' . $e->getMessage());
        }
    }

    /**
     * Get the current site by domain
     *
     * @param string $domain
     * @return Site|null
     */
    public static function getSiteByDomain(string $domain): ?Site
    {
        return Site::where('domain', $domain)->first();
    }

    /**
     * Get the main domain site
     *
     * @return Site|null
     */
    public static function getMainDomainSite(): ?Site
    {
        return Site::where('is_main_domain', true)->first();
    }
}

