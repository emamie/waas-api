<?php

namespace Hafez\Shop\Http\Controllers\Admin\V1;

use Hafez\Shop\Http\Controllers\Controller;
use Hafez\Shop\Classes\ApiResponseClass;
use Hafez\Shop\Repositories\Contracts\StaffRepositoryInterface;
use Hafez\Shop\Http\Resources\StaffResource;
use Hafez\Shop\Http\Requests\StoreStaffRequest;
use Hafez\Shop\Http\Requests\UpdateStaffRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Exception;
use OpenApi\Attributes as OA;

#[OA\Schema(schema: "ShopStaff", type: "object", properties: [
    new OA\Property(property: "id", type: "string", format: "uuid"),
    new OA\Property(property: "first_name", type: "string"),
    new OA\Property(property: "last_name", type: "string"),
    new OA\Property(property: "email", type: "string"),
    new OA\Property(property: "status", type: "string"),
    new OA\Property(property: "role_id", type: "string", format: "uuid"),
])]
class StaffController extends Controller
{
    public function __construct(
        private readonly StaffRepositoryInterface $staffRepository
    ) {}

    #[OA\Get(path: "/api/shop/admin/v1/staff", summary: "List staff", tags: ["Shop Admin: Staff"], security: [['AdminToken' => []]], responses: [new OA\Response(response: 200, description: "Success")])]
    public function list(Request $request): JsonResponse
    {
        try {
            $staff = $this->staffRepository->getAllStaff($request);
            return ApiResponseClass::sendResponse([
                'staff' => StaffResource::collection($staff->items()),
                'pagination' => [
                    'current_page' => $staff->currentPage(),
                    'per_page' => $staff->perPage(),
                    'total' => $staff->total(),
                    'last_page' => $staff->lastPage(),
                ],
            ]);
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 500));
        }
    }

    #[OA\Get(path: "/api/shop/admin/v1/staff/{id}", summary: "Get single staff", tags: ["Shop Admin: Staff"], security: [['AdminToken' => []]], responses: [new OA\Response(response: 200, description: "Success"), new OA\Response(response: 404, description: "Not found")])]
    public function single(string $id): JsonResponse
    {
        try {
            $staff = $this->staffRepository->getOrFailStaffById($id);
            return ApiResponseClass::sendResponse(new StaffResource($staff));
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 404));
        }
    }

    #[OA\Post(path: "/api/shop/admin/v1/staff", summary: "Create staff", tags: ["Shop Admin: Staff"], security: [['AdminToken' => []]], responses: [new OA\Response(response: 200, description: "Success"), new OA\Response(response: 422, description: "Validation error")])]
    public function store(StoreStaffRequest $request): JsonResponse
    {
        try {
            $staff = $this->staffRepository->createStaff($request->validated());
            return ApiResponseClass::sendResponse(new StaffResource($staff));
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 500));
        }
    }

    #[OA\Put(path: "/api/shop/admin/v1/staff/{id}", summary: "Update staff", tags: ["Shop Admin: Staff"], security: [['AdminToken' => []]], responses: [new OA\Response(response: 200, description: "Success"), new OA\Response(response: 404, description: "Not found")])]
    public function update(UpdateStaffRequest $request, string $id): JsonResponse
    {
        try {
            $staff = $this->staffRepository->updateStaff($id, $request->validated());
            return ApiResponseClass::sendResponse(new StaffResource($staff));
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 500));
        }
    }

    #[OA\Delete(path: "/api/shop/admin/v1/staff/{id}", summary: "Delete staff", tags: ["Shop Admin: Staff"], security: [['AdminToken' => []]], responses: [new OA\Response(response: 200, description: "Deleted"), new OA\Response(response: 404, description: "Not found")])]
    public function delete(string $id): JsonResponse
    {
        try {
            $this->staffRepository->deleteStaff($id);
            return ApiResponseClass::sendResponse([], '', 200);
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 404));
        }
    }
}
