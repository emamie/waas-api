<?php

namespace App\Repositories\Contracts;

use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface GroupRepositoryInterface {

    public function getAllGroupsPaginated(Request $request): LengthAwarePaginator;
    public function getAllGroupsForUser(string $uuid): Collection;
    public function getAllGroupsForUserAsTheOwner(string $uuid): Collection;
	public function getAllGroupsForUserPaginated(string $uuid): LengthAwarePaginator;
    public function getGroupById(int $group_id): Group;
	public function getOrFailGroupById(int $group_id): Group;
    public function createGroup(array $group_info): Group;
    public function updateGroup(int $group_id, array $group_info): Group;
    public function deleteGroup(int $group_id): void;

}
