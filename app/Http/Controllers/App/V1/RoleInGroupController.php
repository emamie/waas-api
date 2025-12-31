<?php

namespace App\Http\Controllers\App\V1;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\RoleInGroupResource;
use App\Repositories\Contracts\RoleInGroupRepositoryInterface;

class RoleInGroupController extends Controller {

    public function __construct(
        private readonly RoleInGroupRepositoryInterface $roleInGroupRepository,
    ) {
        //
    }

    public function list(Request $request): JsonResponse {
        $roles = $this->roleInGroupRepository->getAllActiveRoles($request);
        return response()->json(RoleInGroupResource::collection($roles));
    }

    public function single(int $role_id): JsonResponse {
        $role = $this->roleInGroupRepository->getOrFailActiveRoleById($role_id);
        return response()->json(new RoleInGroupResource($role));
    }

}
