<?php

namespace App\Repositories;

use App\Models\Group;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use App\Repositories\Contracts\GroupRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

readonly class GroupRepository implements GroupRepositoryInterface {

    public function getAllGroupsPaginated(Request $request): LengthAwarePaginator {
        return Group::query()
            ->filterSearchSort($request)
            ->with('owner:id,noor_id,firstname,lastname,mobile')
            ->withCount('users')
            ->paginate($request->per_page ?? 15);
    }

    public function getAllGroupsForUser(string $uuid): Collection {
        //تمامی گروه‌های عضوی که به هر نحو در آن عضو هست. (فارغ از نقش)
        return User::findOrFail($uuid)
            ->groups()
            ->orderByRaw("CASE WHEN `owner_id` = '{$uuid}' THEN 1 ELSE 2 END")
            ->get();
    }

    public function getAllGroupsForUserAsTheOwner(string $uuid): Collection {
        //تمامی گروه‌های عضوی که نقش مالک و ایجادکننده آن گروه را دارد
        return Group::where('owner_id', $uuid)->latest()->get();
    }

    public function getAllGroupsForUserPaginated(string $uuid): LengthAwarePaginator {
        return User::findOrFail($uuid)
            ->groups()
            ->orderByRaw("CASE WHEN `owner_id` = '{$uuid}' THEN 1 ELSE 2 END")
            ->paginate(10);
    }

    public function getGroupById(int $group_id): Group {
        return Group::find($group_id);
    }

    public function getOrFailGroupById(int $group_id): Group {
        return Group::findOrFail($group_id);
    }

    public function createGroup(array $group_info): Group {
        return Group::create($group_info);
    }

    public function updateGroup(int $group_id, array $group_info): Group {
        $group = $this->getOrFailGroupById($group_id);
        $group->update($group_info);
        return $group;
    }

    public function deleteGroup(int $group_id): void {
        $group = $this->getOrFailGroupById($group_id);
        $group->delete();
    }

}
