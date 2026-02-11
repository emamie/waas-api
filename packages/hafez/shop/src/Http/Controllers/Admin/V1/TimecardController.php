<?php

namespace Hafez\Shop\Http\Controllers\Admin\V1;

use Hafez\Shop\Http\Controllers\Controller;
use Hafez\Shop\Classes\ApiResponseClass;
use Hafez\Shop\Repositories\Contracts\TimecardRepositoryInterface;
use Hafez\Shop\Http\Resources\TimecardResource;
use Hafez\Shop\Http\Requests\StoreTimecardRequest;
use Hafez\Shop\Http\Requests\UpdateTimecardRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Exception;
use OpenApi\Attributes as OA;

#[OA\Schema(schema: "ShopTimecard", type: "object", properties: [
    new OA\Property(property: "id", type: "string", format: "uuid"),
    new OA\Property(property: "staff_id", type: "string", format: "uuid"),
    new OA\Property(property: "clock_in_at", type: "string", format: "date-time"),
    new OA\Property(property: "clock_out_at", type: "string", format: "date-time"),
    new OA\Property(property: "status", type: "string"),
])]
class TimecardController extends Controller
{
    public function __construct(
        private readonly TimecardRepositoryInterface $timecardRepository
    ) {}

    #[OA\Get(path: "/api/shop/admin/v1/timecards", summary: "List timecards", tags: ["Shop Admin: Timecards"], security: [['AdminToken' => []]], responses: [new OA\Response(response: 200, description: "Success")])]
    public function list(Request $request): JsonResponse
    {
        try {
            $timecards = $this->timecardRepository->getAllTimecards($request);
            return ApiResponseClass::sendResponse([
                'timecards' => TimecardResource::collection($timecards->items()),
                'pagination' => [
                    'current_page' => $timecards->currentPage(),
                    'per_page' => $timecards->perPage(),
                    'total' => $timecards->total(),
                    'last_page' => $timecards->lastPage(),
                ],
            ]);
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 500));
        }
    }

    #[OA\Get(path: "/api/shop/admin/v1/timecards/{id}", summary: "Get single timecard", tags: ["Shop Admin: Timecards"], security: [['AdminToken' => []]], responses: [new OA\Response(response: 200, description: "Success"), new OA\Response(response: 404, description: "Not found")])]
    public function single(string $id): JsonResponse
    {
        try {
            $timecard = $this->timecardRepository->getOrFailTimecardById($id);
            return ApiResponseClass::sendResponse(new TimecardResource($timecard));
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 404));
        }
    }

    #[OA\Post(path: "/api/shop/admin/v1/timecards", summary: "Create timecard", tags: ["Shop Admin: Timecards"], security: [['AdminToken' => []]], responses: [new OA\Response(response: 200, description: "Success"), new OA\Response(response: 422, description: "Validation error")])]
    public function store(StoreTimecardRequest $request): JsonResponse
    {
        try {
            $timecard = $this->timecardRepository->createTimecard($request->validated());
            return ApiResponseClass::sendResponse(new TimecardResource($timecard));
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 500));
        }
    }

    #[OA\Put(path: "/api/shop/admin/v1/timecards/{id}", summary: "Update timecard", tags: ["Shop Admin: Timecards"], security: [['AdminToken' => []]], responses: [new OA\Response(response: 200, description: "Success"), new OA\Response(response: 404, description: "Not found")])]
    public function update(UpdateTimecardRequest $request, string $id): JsonResponse
    {
        try {
            $timecard = $this->timecardRepository->updateTimecard($id, $request->validated());
            return ApiResponseClass::sendResponse(new TimecardResource($timecard));
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 500));
        }
    }

    #[OA\Delete(path: "/api/shop/admin/v1/timecards/{id}", summary: "Delete timecard", tags: ["Shop Admin: Timecards"], security: [['AdminToken' => []]], responses: [new OA\Response(response: 200, description: "Deleted"), new OA\Response(response: 404, description: "Not found")])]
    public function delete(string $id): JsonResponse
    {
        try {
            $this->timecardRepository->deleteTimecard($id);
            return ApiResponseClass::sendResponse([], '', 200);
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 404));
        }
    }
}
