<?php

namespace Hafez\Waas\Repositories\Contracts;

use Hafez\Waas\Models\Server;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

interface ServerRepositoryInterface
{
    public function getAllServers(Request $request): LengthAwarePaginator;

    public function getOrFailServerById(string $uuid): Server;

    public function createServer(array $data): Server;

    public function updateServer(string $uuid, array $data): Server;

    public function deleteServer(string $uuid): void;
}
