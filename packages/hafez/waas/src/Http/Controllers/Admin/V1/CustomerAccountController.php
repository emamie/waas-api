<?php

namespace Hafez\Waas\Http\Controllers\Admin\V1;

use Hafez\Waas\Http\Controllers\Controller;
use Hafez\Waas\Classes\ApiResponseClass;
use Hafez\Waas\Repositories\Contracts\CustomerAccountRepositoryInterface;
use Hafez\Waas\Http\Resources\CustomerAccountResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Exception;

class CustomerAccountController extends Controller
{
    public function __construct(
        private readonly CustomerAccountRepositoryInterface $customerAccountRepository
    ) {
        //
    }

    public function list(Request $request): JsonResponse
    {
        try {
            $accounts = $this->customerAccountRepository->getAllCustomerAccounts($request);
            return ApiResponseClass::sendResponse([
                'customer_accounts' => CustomerAccountResource::collection($accounts->items()),
                'pagination' => [
                    'current_page' => $accounts->currentPage(),
                    'per_page' => $accounts->perPage(),
                    'total' => $accounts->total(),
                    'last_page' => $accounts->lastPage(),
                ],
            ]);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    public function single(string $id): JsonResponse
    {
        try {
            $account = $this->customerAccountRepository->getOrFailCustomerAccountById($id);
            return ApiResponseClass::sendResponse(new CustomerAccountResource($account));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 404));
        }
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $account = $this->customerAccountRepository->createCustomerAccount($request->all());
            return ApiResponseClass::sendResponse(new CustomerAccountResource($account), '', 201);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $account = $this->customerAccountRepository->updateCustomerAccount($id, $request->all());
            return ApiResponseClass::sendResponse(new CustomerAccountResource($account));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    public function delete(string $id): JsonResponse
    {
        try {
            $this->customerAccountRepository->deleteCustomerAccount($id);
            return ApiResponseClass::sendResponse([], '', 200);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 404));
        }
    }
}
