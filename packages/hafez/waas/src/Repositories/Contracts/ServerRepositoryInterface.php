<?php

namespace Hafez\Waas\Repositories\Contracts;

use Hafez\Waas\Models\Server;
use Illuminate\Http\Request;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface ServerRepositoryInterface
{
    /**
     * Get all servers paginated
     */
    public function getAllServers(Request $request): LengthAwarePaginator;

    /**
     * Get server by ID
     */
    public function getServerById(string $uuid): ?Server;

    /**
     * Get server by ID or fail
     */
    public function getOrFailServerById(string $uuid): Server;

    /**
     * Create a new server
     */
    public function createServer(array $serverData): Server;

    /**
     * Update server
     */
    public function updateServer(string $uuid, array $serverData): Server;

    /**
     * Delete server (soft delete)
     */
    public function deleteServer(string $uuid): void;

    /**
     * Get servers by UUIDs
     */
    public function getServersByUuids(array $uuids): Collection;
}
