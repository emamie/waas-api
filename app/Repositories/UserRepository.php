<?php

namespace App\Repositories;

use App\Repositories\Contracts\UserRepositoryInterface;

use App\Models\User;
use App\Enums\UserGenderEnum;
use App\Enums\UserStatusEnum;
use Exception;
use Tymon\JWTAuth\Token;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Relations\Pivot;



class UserRepository implements UserRepositoryInterface
{

   public function firstOrCreate(string $mobile, string $project = null): ?User
   {
      $user = User::firstOrCreate(
         ['mobile' =>  $mobile],
         [
            'first_project' => $project,
         ]
      );

      return $user;
   }

   public function getAllUsersPaginated(Request $request): LengthAwarePaginator {
      return User::query()
          ->filterSearchSort($request)
          ->paginate($request->per_page ?? 15);
  }

  public function getUsersForGroup(int $group_id): Collection {
      return User::query()
          ->whereHas('groups', fn($q) => $q->where('group_id', $group_id))
          ->join('group_user', function ($join) use ($group_id) {
              $join->on('users.id', '=', 'group_user.user_id')->where('group_user.group_id', '=', $group_id);
          })
          ->join('groups', 'groups.id', '=', 'group_user.group_id')
          ->leftJoin('roles_in_group', 'roles_in_group.id', '=', 'group_user.role_id')
          ->select([
              'users.*',
              'groups.id as group_id',
              'groups.owner_id as group_owner_id',
              'roles_in_group.id as role_id',
              'roles_in_group.title as role_title',
          ])
          ->get();
  }

  public function getUserById(string $uuid): ?User {
      return User::find($uuid);
  }

  public function getOrFailUserById(string $uuid): ?User {
      return User::findOrFail($uuid);
  }

  public function getOrFailUserWithTrashedById(string $uuid): User {
      return User::withTrashed()->where('id', $uuid)->firstOrFail();
  }

  public function getUserBySession(): ?User {
      $token = str_replace('Bearer ', '', request()->header('Authorization'));
      try {
          $token = new Token($token);
          $payload=JWTAuth::decode($token);
          $claims = $payload->toArray();
      } catch(\Tymon\JWTAuth\Exceptions\JWTException $e) {
          return null;
      }

      return User::where('mobile', fixMobile($claims['mobile']))->first();

      // return Session::query()
      //     ->forUser()
      //     ->where('token', $token)
      //     ->first()
      //     ?->authenticable;
  }

  public function firstOrCreateUser($mobile): ?User {
      
      $mobile = fixMobile($mobile);
      $user = User::firstOrCreate(
          ['mobile' => $mobile],  // شرط جستجو (موبایل)
          [
              'gid' => $mobile,
              'national_code' => 0,
              'nationality' => "IR",
              'firstname' => '',
              'lastname' => '',
              'mobile' => $mobile,
              'gender' => UserGenderEnum::Unknown,
              'status' => UserStatusEnum::Active,
          ]  // مقادیر برای ایجاد کاربر جدید
      );

      return $user;
  }

  public function getUserByMobile(string $mobile): ?User {
      return User::where('mobile', $mobile)->first();
  }

  public function getOrFailUserByMobile(string $mobile): ?User {
      return User::where('mobile', $mobile)->firstOrFail();
  }

  public function getUserForGroup(int $group_id, string $uuid): ?User {
      return User::query()
          ->where('users.id', $uuid)
          ->whereHas('groups', fn($q) => $q->where('groups.id', $group_id))
          ->join('group_user', 'users.id', '=', 'group_user.user_id')
          ->join('groups', 'groups.id', '=', 'group_user.group_id')
          ->leftJoin('roles_in_group', 'roles_in_group.id', '=', 'group_user.role_id')
          ->select([
              'users.*',
              'groups.id as group_id',
              'groups.owner_id as group_owner_id',
              'roles_in_group.id as role_id',
              'roles_in_group.title as role_title',
          ])
          ->firstOrFail();
  }

  public function getUsersForGroups(array $groups_ids): Collection {
      return User::query()
          ->whereHas('groups', fn($q) => $q->whereIn('group_id', $groups_ids))
          ->get();
  }

  public function getSelfAndSubUsersIds(string $uuid, array $groups_ids): array {

      $users_ids = $this->getUsersForGroups($groups_ids)
          ->pluck('id')
          ->toArray();

      return [$uuid, ...$users_ids];
  }

  public function getJoinUser(int $noor_id, string $mobile): ?User {

      $owner = User::query()
          ->where('users.mobile', $mobile)
          ->join('group_user', 'users.id', '=', 'group_user.user_id')
          ->join('groups', 'groups.id', '=', 'group_user.group_id')
          ->select([
              'users.*',
              'groups.id as group_id',
              'groups.owner_id as group_owner_id',
              'group_user.role_id',
          ])
          ->first();
      if($owner){
          return User::query()
              ->join('groups', 'groups.id', '=', 'group_user.group_id')
              ->join('group_user', 'users.id', '=', 'group_user.user_id')
              ->where('groups.id', $owner->group_id)
              ->where('users.noor_id', $noor_id)
              ->whereNull('users.mobile')
              ->select([
                  'users.*',
                  'groups.id as group_id',
                  'groups.owner_id as group_owner_id',
                  'group_user.role_id',
              ])
              ->first();
      }

      return null;

  }

  public function createUser(array $user_info): User {
      return User::create($user_info);
  }

  public function createUserForGroup(int $group_id, array $user_info, array $meta): User {

      DB::beginTransaction();

      try{
          $new_user = User::create($user_info);
          $this->attachUserToGroup($new_user->id, $group_id, $meta);
      }catch (Exception $exception) {
          DB::rollBack();
          throw $exception;
      }

      DB::commit();
      return $this->getUserForGroup($group_id, $new_user->id);
  }

  public function attachUserToGroup(string $uuid, int $group_id, array $meta): void {
      $this->getOrFailUserById($uuid)->groups()->attach($group_id, $meta);
  }

  public function updateUser(string $uuid, array $user_info): User {

      DB::beginTransaction();

      try {
          $user = $this->getOrFailUserById($uuid);
          $user->update($user_info);
      }catch (Exception $exception) {
          DB::rollBack();
          throw $exception;
      }

      DB::commit();
      return $this->getOrFailUserById($uuid);
  }

  public function updateUserForGroup(string $uuid, array $user_info, array $meta): User {

      DB::beginTransaction();

      try {
          $user = $this->getOrFailUserById($uuid);
          $user->update($user_info);
          $user->groups()->where('group_id', $meta['group_id'])->first()?->pivot->update([
              'role_id' => $meta['role_id'],
          ]);
      }catch (Exception $exception) {
          DB::rollBack();
          throw $exception;
      }

      DB::commit();
      return $this->getUserForGroup($meta['group_id'], $uuid);
  }

  public function getUserPivotInfoInGroup(string $uuid, int $group_id): Pivot {
      return $this->getOrFailUserById($uuid)
          ->groups_with_pivot()
          ->where('groups.id', $group_id)
          ->firstOrFail()
          ->pivot;
  }

  public function deleteUser(string $uuid): void {
      $user = $this->getOrFailUserById($uuid);
      $user->delete();
  }

  public function getUsersByUuids($uuids) {
    return User::whereIn('id', $uuids)->get();
  }
}
