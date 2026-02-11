<?php

namespace Hafez\Waas\Http\Controllers\Admin\V1;

use Hafez\Waas\Http\Controllers\Controller;
use Hafez\Waas\Classes\ApiResponseClass;
use Hafez\Waas\Repositories\Contracts\SubscriptionRepositoryInterface;
use Hafez\Waas\Http\Resources\SubscriptionResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Exception;

class SubscriptionController extends Controller
{
    public function __construct(
        private readonly SubscriptionRepositoryInterface $subscriptionRepository
    ) {
        //
    }

    public function list(Request $request): JsonResponse
    {
        try {
            $subscriptions = $this->subscriptionRepository->getAllSubscriptions($request);
            return ApiResponseClass::sendResponse([
                'subscriptions' => SubscriptionResource::collection($subscriptions->items()),
                'pagination' => [
                    'current_page' => $subscriptions->currentPage(),
                    'per_page' => $subscriptions->perPage(),
                    'total' => $subscriptions->total(),
                    'last_page' => $subscriptions->lastPage(),
                ],
            ]);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    public function single(string $id): JsonResponse
    {
        try {
            $subscription = $this->subscriptionRepository->getOrFailSubscriptionById($id);
            return ApiResponseClass::sendResponse(new SubscriptionResource($subscription));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 404));
        }
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $subscription = $this->subscriptionRepository->createSubscription($request->all());
            return ApiResponseClass::sendResponse(new SubscriptionResource($subscription), '', 201);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $subscription = $this->subscriptionRepository->updateSubscription($id, $request->all());
            return ApiResponseClass::sendResponse(new SubscriptionResource($subscription));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    public function delete(string $id): JsonResponse
    {
        try {
            $this->subscriptionRepository->deleteSubscription($id);
            return ApiResponseClass::sendResponse([], '', 200);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 404));
        }
    }
}
