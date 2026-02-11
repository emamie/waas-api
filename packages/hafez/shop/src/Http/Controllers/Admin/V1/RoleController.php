<?php

namespace Hafez\Shop\Http\Controllers\Admin\V1;

use Hafez\Shop\Http\Controllers\Controller;
use Hafez\Shop\Classes\ApiResponseClass;
use Hafez\Shop\Repositories\Contracts\RoleRepositoryInterface;
use Hafez\Shop\Http\Resources\RoleResource;
use Hafez\Shop\Http\Requests\StoreRoleRequest;
use Hafez\Shop\Http\Requests\UpdateRoleRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Exception;
use OpenApi\Attributes as OA;

#[OA\Schema(schema: "ShopRole", type: "object", properties: [
    new OA\Property(property: "id", type: "string", format: "uuid"),
    new OA\Property(property: "name", type: "string"),
    new OA\Property(property: "display_name", type: "string"),
    new OA\Property(property: "description", type: "string", nullable: true),
    new OA\Property(property: "is_active", type: "boolean"),
])]
class RoleController extends Controller
{
    public function __construct(
        private readonly RoleRepositoryInterface $roleRepository
    ) {}

    #[OA\Get(path: "/api/shop/admin/v1/roles", summary: "List roles", tags: ["Shop Admin: Roles"], security: [['AdminToken' => []]], responses: [new OA\Response(response: 200, description: "Success")])]
    public function list(Request $request): JsonResponse
    {
        try {
            $roles = $this->roleRepository->getAllRoles($request);
            return ApiResponseClass::sendResponse([
                'roles' => RoleResource::collection($roles->items()),
                'pagination' => [
                    'current_page' => $roles->currentPage(),
                    'per_page' => $roles->perPage(),
                    'total' => $roles->total(),
                    'last_page' => $roles->lastPage(),
                ],
            ]);
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 500));
        }
    }

    #[OA\Get(path: "/api/shop/admin/v1/roles/{id}", summary: "Get single role", tags: ["Shop Admin: Roles"], security: [['AdminToken' => []]], responses: [new OA\Response(response: 200, description: "Success"), new OA\Response(response: 404, description: "Not found")])]
    public function single(string $id): JsonResponse
    {
        try {
            $role = $this->roleRepository->getOrFailRoleById($id);
            return ApiResponseClass::sendResponse(new RoleResource($role));
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 404));
        }
    }

    #[OA\Post(path: "/api/shop/admin/v1/roles", summary: "Create role", tags: ["Shop Admin: Roles"], security: [['AdminToken' => []]], responses: [new OA\Response(response: 200, description: "Success"), new OA\Response(response: 422, description: "Validation error")])]
    public function store(StoreRoleRequest $request): JsonResponse
    {
        try {
            $role = $this->roleRepository->createRole($request->validated());
            return ApiResponseClass::sendResponse(new RoleResource($role));
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 500));
        }
    }

    #[OA\Put(path: "/api/shop/admin/v1/roles/{id}", summary: "Update role", tags: ["Shop Admin: Roles"], security: [['AdminToken' => []]], responses: [new OA\Response(response: 200, description: "Success"), new OA\Response(response: 404, description: "Not found")])]
    public function update(UpdateRoleRequest $request, string $id): JsonResponse
    {
        try {
            $role = $this->roleRepository->updateRole($id, $request->validated());
            return ApiResponseClass::sendResponse(new RoleResource($role));
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 500));
        }
    }

    #[OA\Delete(path: "/api/shop/admin/v1/roles/{id}", summary: "Delete role", tags: ["Shop Admin: Roles"], security: [['AdminToken' => []]], responses: [new OA\Response(response: 200, description: "Deleted"), new OA\Response(response: 404, description: "Not found")])]
    public function delete(string $id): JsonResponse
    {
        try {
            $this->roleRepository->deleteRole($id);
            return ApiResponseClass::sendResponse([], '', 200);
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 404));
        }
    }
}
