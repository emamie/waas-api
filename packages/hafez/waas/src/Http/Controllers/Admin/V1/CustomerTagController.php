<?php

namespace Hafez\Waas\Http\Controllers\Admin\V1;

use Hafez\Waas\Http\Controllers\Controller;
use Hafez\Waas\Classes\ApiResponseClass;
use Hafez\Waas\Repositories\Contracts\CustomerTagRepositoryInterface;
use Hafez\Waas\Http\Resources\CustomerTagResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Exception;

class CustomerTagController extends Controller
{
    public function __construct(
        private readonly CustomerTagRepositoryInterface $customerTagRepository
    ) {
        //
    }

    public function list(Request $request): JsonResponse
    {
        try {
            $tags = $this->customerTagRepository->getAllCustomerTags($request);
            return ApiResponseClass::sendResponse([
                'customer_tags' => CustomerTagResource::collection($tags->items()),
                'pagination' => [
                    'current_page' => $tags->currentPage(),
                    'per_page' => $tags->perPage(),
                    'total' => $tags->total(),
                    'last_page' => $tags->lastPage(),
                ],
            ]);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    public function single(string $id): JsonResponse
    {
        try {
            $tag = $this->customerTagRepository->getOrFailCustomerTagById($id);
            return ApiResponseClass::sendResponse(new CustomerTagResource($tag));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 404));
        }
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $tag = $this->customerTagRepository->createCustomerTag($request->all());
            return ApiResponseClass::sendResponse(new CustomerTagResource($tag), '', 201);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $tag = $this->customerTagRepository->updateCustomerTag($id, $request->all());
            return ApiResponseClass::sendResponse(new CustomerTagResource($tag));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    public function delete(string $id): JsonResponse
    {
        try {
            $this->customerTagRepository->deleteCustomerTag($id);
            return ApiResponseClass::sendResponse([], '', 200);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 404));
        }
    }
}
