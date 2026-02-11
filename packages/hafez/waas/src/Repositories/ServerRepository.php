<?php

namespace Hafez\Waas\Repositories;

use Hafez\Waas\Models\Server;
use Hafez\Waas\Repositories\Contracts\ServerRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

class ServerRepository implements ServerRepositoryInterface
{
    public function getAllServers(Request $request): LengthAwarePaginator
    {
        $query = Server::query();
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);
        return $query->paginate($request->get('per_page', 15));
    }

    public function getOrFailServerById(string $uuid): Server
    {
        return Server::findOrFail($uuid);
    }

    public function createServer(array $data): Server
    {
        return Server::create($data);
    }

    public function updateServer(string $uuid, array $data): Server
    {
        $server = $this->getOrFailServerById($uuid);
        $server->update($data);
        return $server->fresh();
    }

    public function deleteServer(string $uuid): void
    {
        $this->getOrFailServerById($uuid)->delete();
    }
}
