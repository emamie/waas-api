<?php

namespace Hafez\Shop\Http\Controllers\Admin\V1;

use Hafez\Shop\Http\Controllers\Controller;
use Hafez\Shop\Classes\ApiResponseClass;
use Hafez\Shop\Repositories\Contracts\CustomerAccountRepositoryInterface;
use Hafez\Shop\Http\Resources\CustomerAccountResource;
use Hafez\Shop\Http\Requests\StoreCustomerAccountRequest;
use Hafez\Shop\Http\Requests\UpdateCustomerAccountRequest;
use Hafez\Shop\Enums\AccountTypeEnum;
use Illuminate\Http\JsonResponse;
use Exception;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "ShopCustomerAccount",
    type: "object",
    properties: [
        new OA\Property(property: "id", type: "string", format: "uuid", example: "f47ac10b-58cc-4372-a567-0e02b2c3d479"),
        new OA\Property(property: "customer_id", type: "string", format: "uuid", example: "f47ac10b-58cc-4372-a567-0e02b2c3d479"),
        new OA\Property(property: "account_number", type: "string", example: "1234567890"),
        new OA\Property(property: "account_type", type: "string", nullable: true, example: "جاری"),
        new OA\Property(property: "bank_name", type: "string", nullable: true, example: "بانک ملی"),
        new OA\Property(property: "iban", type: "string", nullable: true, example: "IR123456789012345678901234"),
        new OA\Property(property: "card_number", type: "string", nullable: true, example: "6037991234567890"),
        new OA\Property(property: "is_default", type: "boolean", example: true),
        new OA\Property(property: "description", type: "string", nullable: true),
        new OA\Property(property: "created_at", type: "string", format: "date-time"),
        new OA\Property(property: "updated_at", type: "string", format: "date-time"),
    ]
)]
class CustomerAccountController extends Controller
{
    public function __construct(
        private readonly CustomerAccountRepositoryInterface $customerAccountRepository
    ) {
        //
    }

    #[OA\Get(
        path: "/api/shop/admin/v1/customer-accounts",
        summary: "Get a paginated list of customer accounts",
        description: "Retrieves a paginated list of customer accounts with their details. Supports text search and filtering.",
        tags: ["Shop Admin: Customer Accounts"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-customer-accounts-list",
        parameters: [
            new OA\Parameter(
                name: "page",
                description: "Page number for pagination",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "integer", example: 1),
            ),
            new OA\Parameter(
                name: "per_page",
                description: "Number of items per page",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "integer", example: 10),
            ),
            new OA\Parameter(
                name: "customer_id",
                description: "Filter by customer ID",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", format: "uuid"),
            ),
            new OA\Parameter(
                name: "search",
                description: "Text search query for filtering accounts. Searches in: account_number, bank_name, iban, card_number, description",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", example: "123456"),
            ),
            new OA\Parameter(
                name: "account_type",
                description: "Filter by account type",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", example: "جاری"),
            ),
            new OA\Parameter(
                name: "bank_name",
                description: "Filter by bank name",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", example: "بانک ملی"),
            ),
            new OA\Parameter(
                name: "is_default",
                description: "Filter by default account",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "boolean", example: true),
            ),
            new OA\Parameter(
                name: "sort_by",
                description: "Sort field",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", example: "created_at"),
            ),
            new OA\Parameter(
                name: "sort_order",
                description: "Sort order (asc, desc)",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", example: "desc"),
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Success",
                content: new OA\JsonContent(
                    type: "object",
                    properties: [
                        new OA\Property(property: 'status', type: 'string', example: 'success'),
                        new OA\Property(property: 'data', type: 'object', properties: [
                            new OA\Property(
                                property: "accounts",
                                type: "array",
                                items: new OA\Items(ref: "#/components/schemas/ShopCustomerAccount")
                            ),
                            new OA\Property(
                                property: 'pagination',
                                type: 'object',
                                description: "Pagination information",
                                properties: [
                                    new OA\Property(property: "current_page", type: "integer", example: 1),
                                    new OA\Property(property: "per_page", type: "integer", example: 10),
                                    new OA\Property(property: "total", type: "integer", example: 100),
                                    new OA\Property(property: "last_page", type: "integer", example: 10),
                                ]
                            ),
                        ]),
                    ],
                )
            ),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function list(\Illuminate\Http\Request $request): JsonResponse
    {
        try {
            $accounts = $this->customerAccountRepository->getAllCustomerAccounts($request);
            return ApiResponseClass::sendResponse([
                'accounts' => CustomerAccountResource::collection($accounts->items()),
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

    #[OA\Get(
        path: "/api/shop/admin/v1/customer-accounts/{account_id}",
        summary: "Get details of a single customer account",
        description: "Retrieves detailed information of a specific customer account.",
        tags: ["Shop Admin: Customer Accounts"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-customer-accounts-single",
        parameters: [
            new OA\Parameter(name: "account_id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid"), example: "f47ac10b-58cc-4372-a567-0e02b2c3d479"),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Success",
                content: new OA\JsonContent(
                    type: "object",
                    properties: [
                        new OA\Property(property: 'status', type: 'string', example: 'success'),
                        new OA\Property(property: 'data', ref: "#/components/schemas/ShopCustomerAccount"),
                    ],
                )
            ),
            new OA\Response(response: 404, description: "Account not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function single(string $account_id, string $customer_id = null): JsonResponse
    {
        try {
            $route = request()->route();
            
            if ($route->hasParameter('customer_id')) {
                $customer_id = $route->parameter('customer_id');
                $account_id = $route->parameter('account_id');
            }
            
            $account = $this->customerAccountRepository->getOrFailCustomerAccountById($account_id);
            
            if ($customer_id !== null && $account->customer_id !== $customer_id) {
                return ApiResponseClass::throw(
                    new Exception('Account does not belong to the specified customer'),
                    'حساب به مشتری مشخص شده تعلق ندارد',
                    404
                );
            }
            
            return ApiResponseClass::sendResponse(new CustomerAccountResource($account));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 404));
        }
    }

    #[OA\Post(
        path: "/api/shop/admin/v1/customer-accounts",
        summary: "Create a new customer account",
        description: "Creates a new customer account with validation.",
        tags: ["Shop Admin: Customer Accounts"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-customer-accounts-create",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                required: ["customer_id", "account_number"],
                properties: [
                    new OA\Property(property: "customer_id", type: "string", format: "uuid", example: "f47ac10b-58cc-4372-a567-0e02b2c3d479", description: "شناسه مشتری"),
                    new OA\Property(property: "account_number", type: "string", example: "1234567890", description: "شماره حساب"),
                    new OA\Property(property: "account_type", type: "string", nullable: true, example: "جاری", description: "نوع حساب"),
                    new OA\Property(property: "bank_name", type: "string", nullable: true, example: "بانک ملی", description: "نام بانک"),
                    new OA\Property(property: "iban", type: "string", nullable: true, example: "IR123456789012345678901234", description: "شماره شبا"),
                    new OA\Property(property: "card_number", type: "string", nullable: true, example: "6037991234567890", description: "شماره کارت"),
                    new OA\Property(property: "is_default", type: "boolean", nullable: true, example: false, description: "حساب پیش‌فرض"),
                    new OA\Property(property: "description", type: "string", nullable: true, description: "توضیحات"),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Account created successfully"),
            new OA\Response(response: 400, description: "Validation error"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function store(StoreCustomerAccountRequest $request): JsonResponse
    {
        try {
            $accountData = $request->validated();
            $account = $this->customerAccountRepository->createCustomerAccount($accountData);
            return ApiResponseClass::sendResponse(new CustomerAccountResource($account));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Put(
        path: "/api/shop/admin/v1/customer-accounts/{account_id}",
        summary: "Update an existing customer account",
        description: "Updates a customer account's details with validation.",
        tags: ["Shop Admin: Customer Accounts"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-customer-accounts-update",
        parameters: [
            new OA\Parameter(name: "account_id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid"), example: "f47ac10b-58cc-4372-a567-0e02b2c3d479"),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "customer_id", type: "string", format: "uuid", nullable: true, example: "f47ac10b-58cc-4372-a567-0e02b2c3d479", description: "شناسه مشتری"),
                    new OA\Property(property: "account_number", type: "string", nullable: true, example: "1234567890", description: "شماره حساب"),
                    new OA\Property(property: "account_type", type: "string", nullable: true, example: "جاری", description: "نوع حساب"),
                    new OA\Property(property: "bank_name", type: "string", nullable: true, example: "بانک ملی", description: "نام بانک"),
                    new OA\Property(property: "iban", type: "string", nullable: true, example: "IR123456789012345678901234", description: "شماره شبا"),
                    new OA\Property(property: "card_number", type: "string", nullable: true, example: "6037991234567890", description: "شماره کارت"),
                    new OA\Property(property: "is_default", type: "boolean", nullable: true, example: false, description: "حساب پیش‌فرض"),
                    new OA\Property(property: "description", type: "string", nullable: true, description: "توضیحات"),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Account updated successfully"),
            new OA\Response(response: 404, description: "Account not found"),
            new OA\Response(response: 400, description: "Validation error"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function update(UpdateCustomerAccountRequest $request, string $account_id, string $customer_id = null): JsonResponse
    {
        try {
            $route = request()->route();
            
            if ($route->hasParameter('customer_id')) {
                $customer_id = $route->parameter('customer_id');
                $account_id = $route->parameter('account_id');
            }
            
            $account = $this->customerAccountRepository->getOrFailCustomerAccountById($account_id);
            
            if ($customer_id !== null && $account->customer_id !== $customer_id) {
                return ApiResponseClass::throw(
                    new Exception('Account does not belong to the specified customer'),
                    'حساب به مشتری مشخص شده تعلق ندارد',
                    404
                );
            }
            
            $accountData = $request->validated();
            
            if ($customer_id !== null) {
                $accountData['customer_id'] = $customer_id;
            }
            
            $account = $this->customerAccountRepository->updateCustomerAccount($account_id, $accountData);
            return ApiResponseClass::sendResponse(new CustomerAccountResource($account));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Delete(
        path: "/api/shop/admin/v1/customer-accounts/{account_id}",
        summary: "Delete a customer account",
        description: "Deletes a specific customer account from the system.",
        tags: ["Shop Admin: Customer Accounts"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-customer-accounts-delete",
        parameters: [
            new OA\Parameter(name: "account_id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid"), example: "f47ac10b-58cc-4372-a567-0e02b2c3d479"),
        ],
        responses: [
            new OA\Response(response: 200, description: "Deleted"),
            new OA\Response(response: 404, description: "Account not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function delete(string $account_id, string $customer_id = null): JsonResponse
    {
        try {
            $route = request()->route();
            
            if ($route->hasParameter('customer_id')) {
                $customer_id = $route->parameter('customer_id');
                $account_id = $route->parameter('account_id');
            }
            
            if ($customer_id !== null) {
                $account = $this->customerAccountRepository->getOrFailCustomerAccountById($account_id);
                if ($account->customer_id !== $customer_id) {
                    return ApiResponseClass::throw(
                        new Exception('Account does not belong to the specified customer'),
                        'حساب به مشتری مشخص شده تعلق ندارد',
                        404
                    );
                }
            }
            
            $this->customerAccountRepository->deleteCustomerAccount($account_id);
            return ApiResponseClass::sendResponse([], '', 200);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 404));
        }
    }

    #[OA\Get(
        path: "/api/shop/admin/v1/account-types",
        summary: "Get list of available account types",
        description: "Retrieves a list of available bank account types for customer accounts.",
        tags: ["Shop Admin: Customer Accounts"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-account-types-list",
        responses: [
            new OA\Response(
                response: 200,
                description: "Success",
                content: new OA\JsonContent(
                    type: "object",
                    properties: [
                        new OA\Property(property: 'status', type: 'string', example: 'success'),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                type: 'object',
                                properties: [
                                    new OA\Property(property: "value", type: "string", example: "current"),
                                    new OA\Property(property: "title_fa", type: "string", example: "جاری"),
                                ]
                            )
                        ),
                    ],
                )
            ),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function accountTypes(): JsonResponse
    {
        try {
            $accountTypes = AccountTypeEnum::getAllTypes();
            return ApiResponseClass::sendResponse($accountTypes);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Get(
        path: "/api/shop/admin/v1/customers/{customer_id}/accounts",
        summary: "Get a paginated list of customer accounts by customer",
        description: "Retrieves a paginated list of accounts for a specific customer.",
        tags: ["Shop Admin: Customer Accounts"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-customers-accounts-list",
        parameters: [
            new OA\Parameter(name: "customer_id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid"), example: "f47ac10b-58cc-4372-a567-0e02b2c3d479"),
            new OA\Parameter(name: "page", in: "query", required: false, schema: new OA\Schema(type: "integer")),
            new OA\Parameter(name: "per_page", in: "query", required: false, schema: new OA\Schema(type: "integer")),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Success",
                content: new OA\JsonContent(
                    type: "object",
                    properties: [
                        new OA\Property(property: 'status', type: 'string', example: 'success'),
                        new OA\Property(property: 'data', type: 'object', properties: [
                            new OA\Property(property: "accounts", type: "array", items: new OA\Items(ref: "#/components/schemas/ShopCustomerAccount")),
                            new OA\Property(property: 'pagination', type: 'object'),
                        ]),
                    ],
                )
            ),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function listByCustomer(\Illuminate\Http\Request $request, string $customer_id): JsonResponse
    {
        try {
            $request->merge(['customer_id' => $customer_id]);
            $accounts = $this->customerAccountRepository->getAllCustomerAccounts($request);
            return ApiResponseClass::sendResponse([
                'accounts' => CustomerAccountResource::collection($accounts->items()),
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

    #[OA\Post(
        path: "/api/shop/admin/v1/customers/{customer_id}/accounts",
        summary: "Create a new customer account for a specific customer",
        description: "Creates a new account for a specific customer. The customer_id is taken from the URL path.",
        tags: ["Shop Admin: Customer Accounts"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-customers-accounts-create",
        parameters: [
            new OA\Parameter(name: "customer_id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid"), example: "f47ac10b-58cc-4372-a567-0e02b2c3d479"),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                required: ["account_number"],
                properties: [
                    new OA\Property(property: "account_number", type: "string", example: "1234567890", description: "شماره حساب"),
                    new OA\Property(property: "account_type", type: "string", nullable: true, example: "جاری"),
                    new OA\Property(property: "bank_name", type: "string", nullable: true, example: "بانک ملی"),
                    new OA\Property(property: "iban", type: "string", nullable: true),
                    new OA\Property(property: "card_number", type: "string", nullable: true),
                    new OA\Property(property: "is_default", type: "boolean", nullable: true),
                    new OA\Property(property: "description", type: "string", nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Account created successfully"),
            new OA\Response(response: 422, description: "Validation error"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function storeForCustomer(\Illuminate\Http\Request $request, string $customer_id): JsonResponse
    {
        try {
            $request->merge(['customer_id' => $customer_id]);
            
            $validated = $request->validate([
                'account_number' => ['required', 'string', 'max:255', 'unique:shop_customer_accounts,account_number'],
                'account_type' => ['nullable', 'string', 'max:255'],
                'bank_name' => ['nullable', 'string', 'max:255'],
                'iban' => ['nullable', 'string', 'max:34'],
                'card_number' => ['nullable', 'string', 'max:19'],
                'is_default' => ['nullable', 'boolean'],
                'description' => ['nullable', 'string'],
            ], [
                'account_number.required' => 'شماره حساب الزامی است.',
                'account_number.unique' => 'این شماره حساب قبلاً استفاده شده است.',
            ]);
            
            $validated['customer_id'] = $customer_id;
            
            $account = $this->customerAccountRepository->createCustomerAccount($validated);
            return ApiResponseClass::sendResponse(new CustomerAccountResource($account));
        } catch (\Illuminate\Validation\ValidationException $exception) {
            return ApiResponseClass::throw($exception, 'خطا در اعتبارسنجی داده‌ها', 422);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }
}
