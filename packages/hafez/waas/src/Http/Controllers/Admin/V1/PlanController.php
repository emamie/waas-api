<?php

namespace Hafez\Waas\Http\Controllers\Admin\V1;

use Hafez\Waas\Http\Controllers\Controller;
use Hafez\Waas\Classes\ApiResponseClass;
use Hafez\Waas\Repositories\Contracts\PlanRepositoryInterface;
use Hafez\Waas\Http\Resources\PlanResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Exception;

class PlanController extends Controller
{
    public function __construct(
        private readonly PlanRepositoryInterface $planRepository
    ) {
        //
    }

    public function list(Request $request): JsonResponse
    {
        try {
            $plans = $this->planRepository->getAllPlans($request);
            return ApiResponseClass::sendResponse([
                'plans' => PlanResource::collection($plans->items()),
                'pagination' => [
                    'current_page' => $plans->currentPage(),
                    'per_page' => $plans->perPage(),
                    'total' => $plans->total(),
                    'last_page' => $plans->lastPage(),
                ],
            ]);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    public function single(string $id): JsonResponse
    {
        try {
            $plan = $this->planRepository->getOrFailPlanById($id);
            return ApiResponseClass::sendResponse(new PlanResource($plan));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 404));
        }
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $plan = $this->planRepository->createPlan($request->all());
            return ApiResponseClass::sendResponse(new PlanResource($plan), '', 201);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $plan = $this->planRepository->updatePlan($id, $request->all());
            return ApiResponseClass::sendResponse(new PlanResource($plan));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    public function delete(string $id): JsonResponse
    {
        try {
            $this->planRepository->deletePlan($id);
            return ApiResponseClass::sendResponse([], '', 200);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 404));
        }
    }
}
