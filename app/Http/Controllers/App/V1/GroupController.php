<?php

namespace App\Http\Controllers\App\V1;

use App\Models\User;
use App\Enums\GroupTypeEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Enums\GroupStatusEnum;
use BenSampo\Enum\Rules\EnumKey;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Resources\GroupResource;
use Illuminate\Support\Facades\Validator;
use App\Repositories\Contracts\GroupRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;

class GroupController extends Controller {

    private User $authenticated_user;

    public function __construct(
        private readonly GroupRepositoryInterface $groupRepository,
        private readonly UserRepositoryInterface $memberRepository,
    ) {

    }

    public function list(): JsonResponse {
        $this->authenticated_user = request()->attributes->get('waas_user');
        $groups = $this->groupRepository->getAllGroupsForUser($this->authenticated_user->id);
        return response()->json(GroupResource::collection($groups));
    }

    public function single(int $group_id): JsonResponse {
        $this->authenticated_user = request()->attributes->get('waas_user');
        $group = $this->groupRepository->getOrFailGroupById($group_id);
        abort_if(!in_array($this->authenticated_user->id, $group->members()->pluck('member_id')->toArray()), 404);
        return response()->json(new GroupResource($group));
    }

    public function store(Request $request): JsonResponse {
        $this->authenticated_user = request()->attributes->get('waas_user');
        $new_group = null;

        //Validation:
        $validator = $this->validate_request($request);
        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'messages' => $validator->errors()], 400);
        }

        DB::transaction(function() use($request, &$new_group) {

            //Create new group:
            $new_group = $this->groupRepository->createGroup([
                'title' => $request->title,
                'owner_id' => $this->authenticated_user->id,
                'type' => GroupTypeEnum::fromKey($request->type),
                'status' => GroupStatusEnum::Active(),
            ]);
            //Register owner as the first member of this group:
            $this->memberRepository->attachUserToGroup($this->authenticated_user->id, $new_group->id, [
                'role_id' => to_fa_letter($request->role_id),
            ]);

        });

        return response()->json(new GroupResource($new_group), 201);

    }

    public function update(Request $request, int $group_id): JsonResponse {
        $this->authenticated_user = request()->attributes->get('waas_user');
        $request->merge([
            'status' => $request->status?ucfirst(strtolower($request->status)):null, // Convert to proper case
            'type' => $request->type?ucfirst(strtolower($request->type)):null, // Convert to proper case
        ]);

        $group = $this->groupRepository->getOrFailGroupById($group_id);
        abort_if($group->owner_id !== $this->authenticated_user->id, 404);

        //Validation:
        $validator = $this->validate_request($request);
        if($validator->fails()) {
            return response()->json(['status' => 'error', 'messages' => $validator->errors()], 400);
        }

        $updated_group = $this->groupRepository->updateGroup($group_id, [
            'title' => $request->title,
            'type' => GroupTypeEnum::fromKey($request->type),
            'status' => GroupStatusEnum::Active(),
        ]);

        return response()->json(new GroupResource($updated_group));

    }

    public function delete(int $group_id): Response {
        $this->authenticated_user = request()->attributes->get('waas_user');
        $group = $this->groupRepository->getOrFailGroupById($group_id);
        if ($group->owner_id !== $this->authenticated_user->id) {
            return response()->json(['status' => 'error', 'message' => 'امکان حذف گروه، فقط در اختیار مدیر گروه می‌باشد!'], 403);
        }
        $this->groupRepository->deleteGroup($group_id);
        return response()->noContent();
    }

    //================================

    private function validate_request(Request $request) {
        return Validator::make($request->only(['title', 'type', 'role_id']), [
            'title' => ['required', 'min:3', 'max:20'],
            'type' => ['required', new EnumKey(GroupTypeEnum::class)],
            'role_id' => ['nullable', 'integer', 'exists:App\Models\RoleInGroup,id'],
        ], [
            'title.required' => 'فیلد عنوان گروه ضروری است.',
            'title.min' => 'حداقل طول عنوان ۳ کاراکتر است.',
            'title.max' => 'حداکثر طول عنوان ۲۰ کاراکتر است.',
            'type' => 'نوع گروه انتخاب شده معتبر نمی‌باشد.',
            'role_id.exists' => 'نقش تعیین شده معتبر نمی‌باشد.',
        ]);
    }

}
