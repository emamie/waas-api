<?php

namespace Hafez\Waas\Repositories;

use Hafez\Waas\Models\Server;
use Hafez\Waas\Repositories\Contracts\ServerRepositoryInterface;
use Hafez\Waas\Enums\ServerStatusEnum;
use Hafez\Waas\Enums\DatacenterEnum;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class ServerRepository implements ServerRepositoryInterface
{
    /**
     * Get all servers paginated
     */
    public function getAllServers(Request $request): LengthAwarePaginator
    {
        $query = Server::query();

        // Apply filters
        if ($request->filled('datacenter')) {
            $datacenterValue = (int) $request->datacenter;
            $datacenter = DatacenterEnum::coerce($datacenterValue);
            if ($datacenter) {
                $query->where('datacenter', $datacenter->value);
            }
        }

        if ($request->filled('status')) {
            $statusValue = (int) $request->status;
            $status = ServerStatusEnum::coerce($statusValue);
            if ($status) {
                $query->where('status', $status->value);
            }
        }

        if ($request->filled('search')) {
            $searchTerm = trim($request->search);
            if (!empty($searchTerm)) {
                $query->where(function($q) use ($searchTerm) {
                    $q->where('title', 'ILIKE', '%' . $searchTerm . '%')
                      ->orWhere('server_name', 'ILIKE', '%' . $searchTerm . '%')
                      ->orWhere('ip_address', 'ILIKE', '%' . $searchTerm . '%')
                      ->orWhere('description', 'ILIKE', '%' . $searchTerm . '%');
                });
            }
        }

        if ($request->filled('ip_address')) {
            $query->where('ip_address', 'ILIKE', '%' . $request->ip_address . '%');
        }

        if ($request->filled('server_name')) {
            $query->where('server_name', 'ILIKE', '%' . $request->server_name . '%');
        }

        // Apply sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $perPage = $request->get('per_page', 15);

        return $query->paginate($perPage);
    }

    /**
     * Get server by ID
     */
    public function getServerById(string $uuid): ?Server
    {
        return Server::find($uuid);
    }

    /**
     * Get server by ID or fail
     */
    public function getOrFailServerById(string $uuid): Server
    {
        return Server::findOrFail($uuid);
    }

    /**
     * Create a new server
     */
    public function createServer(array $serverData): Server
    {
        DB::beginTransaction();

        try {
            $server = Server::create($serverData);

            DB::commit();
            return $server->fresh();
        } catch (Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
    }

    /**
     * Update server
     */
    public function updateServer(string $uuid, array $serverData): Server
    {
        DB::beginTransaction();

        try {
            $server = $this->getOrFailServerById($uuid);
            $server->update($serverData);

            DB::commit();
            return $server->fresh();
        } catch (Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
    }

    /**
     * Delete server (soft delete)
     */
    public function deleteServer(string $uuid): void
    {
        $server = $this->getOrFailServerById($uuid);
        $server->delete();
    }

    /**
     * Get servers by UUIDs
     */
    public function getServersByUuids(array $uuids): Collection
    {
        return Server::whereIn('id', $uuids)->get();
    }
}
