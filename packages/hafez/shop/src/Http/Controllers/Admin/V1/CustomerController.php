<?php

namespace Hafez\Shop\Http\Controllers\Admin\V1;

use Hafez\Shop\Http\Controllers\Controller;
use Hafez\Shop\Classes\ApiResponseClass;
use Hafez\Shop\Repositories\Contracts\CustomerRepositoryInterface;
use Hafez\Shop\Http\Resources\CustomerResource;
use Hafez\Shop\Enums\CustomerTypeEnum;
use Hafez\Shop\Enums\CustomerStatusEnum;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use OpenApi\Attributes as OA;
use Exception;

#[OA\Schema(
    schema: "ShopCustomer",
    type: "object",
    properties: [
        new OA\Property(property: "id", type: "string", format: "uuid", example: "f47ac10b-58cc-4372-a567-0e02b2c3d479"),
        new OA\Property(property: "type", type: "integer", example: 1),
        new OA\Property(property: "type_title", type: "string", example: "حقیقی"),
        new OA\Property(property: "description", type: "string", nullable: true),
        new OA\Property(property: "firstname", type: "string", nullable: true, description: "نام (for Natural) / نام نماینده (for Legal)"),
        new OA\Property(property: "lastname", type: "string", nullable: true, description: "نام خانوادگی (for Natural) / نام خانوادگی نماینده (for Legal)"),
        new OA\Property(property: "business_name", type: "string", nullable: true, description: "نام کسب و کار (for Legal)"),
        new OA\Property(property: "display_name", type: "string", example: "John Doe", description: "نام نمایشی"),
        new OA\Property(property: "mobile", type: "string", nullable: true, description: "شماره موبایل (for Natural) / شماره موبایل نماینده (for Legal)"),
        new OA\Property(property: "authentication_methods", type: "array", items: new OA\Items(type: "string"), nullable: true),
        new OA\Property(property: "access_levels", type: "array", items: new OA\Items(type: "string"), nullable: true),
        new OA\Property(property: "profile_image", type: "string", nullable: true),
        new OA\Property(property: "national_code", type: "string", nullable: true),
        new OA\Property(property: "economic_code", type: "string", nullable: true),
        new OA\Property(property: "birth_certificate_number", type: "string", nullable: true),
        new OA\Property(property: "country", type: "string", nullable: true),
        new OA\Property(property: "province_id", type: "integer", nullable: true),
        new OA\Property(property: "city_id", type: "integer", nullable: true),
        new OA\Property(property: "address", type: "string", nullable: true),
        new OA\Property(property: "postal_code", type: "string", nullable: true),
        new OA\Property(property: "phone", type: "string", nullable: true),
        new OA\Property(property: "email", type: "string", nullable: true),
        new OA\Property(property: "website", type: "string", nullable: true),
        new OA\Property(property: "birth_date", type: "string", format: "date", nullable: true),
        new OA\Property(property: "membership_date", type: "string", format: "date", nullable: true),
        new OA\Property(property: "status", type: "integer", example: 1),
        new OA\Property(property: "status_title", type: "string", example: "فعال"),
        new OA\Property(property: "tags", type: "array", items: new OA\Items(type: "object"), nullable: true),
        new OA\Property(property: "accounts", type: "array", items: new OA\Items(type: "object"), nullable: true),
        new OA\Property(property: "created_at", type: "string", format: "date-time"),
        new OA\Property(property: "updated_at", type: "string", format: "date-time"),
    ]
)]
class CustomerController extends Controller
{
    private array $form = [];
    private ?string $customer_id = null;
    private bool $is_edit_mode = false;

    public function __construct(
        private readonly CustomerRepositoryInterface $customerRepository
    ) {
        //
    }

    #[OA\Get(
        path: "/api/shop/admin/v1/customers",
        summary: "Get a paginated list of customers",
        description: "Retrieves a paginated list of customers with their details. Supports text search and filtering by type and status.",
        tags: ["Shop Admin: Customers"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-customers-list",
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
                name: "search",
                description: "Text search query for filtering customers. Searches in: display_name, firstname, lastname, business_name, mobile, email, national_code",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", example: "John"),
            ),
            new OA\Parameter(
                name: "type",
                description: "Filter by customer type. 1: Natural (حقیقی), 2: Legal (حقوقی)",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "integer", enum: [1, 2], example: 1),
            ),
            new OA\Parameter(
                name: "status",
                description: "Filter by customer status. 1: Active (فعال), 2: InActive (غیرفعال)",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "integer", enum: [1, 2], example: 1),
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
                                property: "customers",
                                type: "array",
                                items: new OA\Items(ref: "#/components/schemas/ShopCustomer")
                            ),
                            new OA\Property(
                                property: 'pagination',
                                type: 'object',
                                description: "Pagination information",
                                properties: [
                                    new OA\Property(property: "current_page", type: "integer", example: 1, description: "Current page number"),
                                    new OA\Property(property: "per_page", type: "integer", example: 10, description: "Number of items per page"),
                                    new OA\Property(property: "total", type: "integer", example: 100, description: "Total number of items"),
                                    new OA\Property(property: "last_page", type: "integer", example: 10, description: "Last page number"),
                                ]
                            ),
                        ]),
                    ],
                )
            ),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function list(Request $request): JsonResponse
    {
        try {
            $customers = $this->customerRepository->getAllCustomers($request);
            return ApiResponseClass::sendResponse([
                'customers' => CustomerResource::collection($customers->items()),
                'pagination' => [
                    'current_page' => $customers->currentPage(),
                    'per_page' => $customers->perPage(),
                    'total' => $customers->total(),
                    'last_page' => $customers->lastPage(),
                ],
            ]);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Get(
        path: "/api/shop/admin/v1/customers/{customer_id}",
        summary: "Get details of a single customer",
        description: "Retrieves detailed information of a specific customer.",
        tags: ["Shop Admin: Customers"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-customers-single",
        parameters: [
            new OA\Parameter(name: "customer_id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid"), example: "f47ac10b-58cc-4372-a567-0e02b2c3d479"),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Success",
                content: new OA\JsonContent(
                    type: "object",
                    properties: [
                        new OA\Property(property: 'status', type: 'string', example: 'success'),
                        new OA\Property(property: 'data', ref: "#/components/schemas/ShopCustomer"),
                    ],
                )
            ),
            new OA\Response(response: 404, description: "Customer not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function single(string $customer_id): JsonResponse
    {
        try {
            $customer = $this->customerRepository->getOrFailCustomerById($customer_id);
            return ApiResponseClass::sendResponse(new CustomerResource($customer));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 404));
        }
    }

    #[OA\Post(
        path: "/api/shop/admin/v1/customers",
        summary: "Create a new customer",
        description: "Creates a new customer with validation and data processing.",
        tags: ["Shop Admin: Customers"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-customers-create",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                required: ["display_name"],
                properties: [
                    new OA\Property(property: "type", type: "integer", example: 1, description: "1: Natural (حقیقی), 2: Legal (حقوقی)"),
                    new OA\Property(property: "description", type: "string", nullable: true),
                    new OA\Property(property: "firstname", type: "string", nullable: true, description: "نام (for Natural) / نام نماینده (for Legal)"),
                    new OA\Property(property: "lastname", type: "string", nullable: true, description: "نام خانوادگی (for Natural) / نام خانوادگی نماینده (for Legal)"),
                    new OA\Property(property: "business_name", type: "string", nullable: true, description: "نام کسب و کار (for Legal)"),
                    new OA\Property(property: "display_name", type: "string", example: "John Doe", description: "نام نمایشی (required)"),
                    new OA\Property(property: "mobile", type: "string", nullable: true, description: "شماره موبایل (for Natural) / شماره موبایل نماینده (for Legal)"),
                    new OA\Property(property: "authentication_methods", type: "array", items: new OA\Items(type: "string"), nullable: true),
                    new OA\Property(property: "access_levels", type: "array", items: new OA\Items(type: "string"), nullable: true),
                    new OA\Property(property: "password", type: "string", nullable: true),
                    new OA\Property(property: "profile_image", type: "string", nullable: true),
                    new OA\Property(property: "national_code", type: "string", nullable: true),
                    new OA\Property(property: "economic_code", type: "string", nullable: true),
                    new OA\Property(property: "birth_certificate_number", type: "string", nullable: true),
                    new OA\Property(property: "country", type: "string", nullable: true),
                    new OA\Property(property: "province_id", type: "integer", nullable: true),
                    new OA\Property(property: "city_id", type: "integer", nullable: true),
                    new OA\Property(property: "address", type: "string", nullable: true),
                    new OA\Property(property: "postal_code", type: "string", nullable: true),
                    new OA\Property(property: "phone", type: "string", nullable: true),
                    new OA\Property(property: "email", type: "string", nullable: true),
                    new OA\Property(property: "website", type: "string", nullable: true),
                    new OA\Property(property: "birth_date", type: "string", format: "date", nullable: true),
                    new OA\Property(property: "membership_date", type: "string", format: "date", nullable: true),
                    new OA\Property(property: "status", type: "integer", example: 1, nullable: true),
                    new OA\Property(property: "tags", type: "array", items: new OA\Items(type: "string", format: "uuid"), nullable: true),
                    new OA\Property(property: "accounts", type: "array", items: new OA\Items(type: "object"), nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Customer created successfully"),
            new OA\Response(response: 400, description: "Validation error"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function store(Request $request): JsonResponse
    {
        try {
            return $this->create_or_update($request);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Put(
        path: "/api/shop/admin/v1/customers/{customer_id}",
        summary: "Update an existing customer",
        description: "Updates a customer's details with validation and data processing.",
        tags: ["Shop Admin: Customers"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-customers-update",
        parameters: [
            new OA\Parameter(name: "customer_id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid"), example: "f47ac10b-58cc-4372-a567-0e02b2c3d479"),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "type", type: "integer", example: 1, nullable: true, description: "1: Natural (حقیقی), 2: Legal (حقوقی)"),
                    new OA\Property(property: "description", type: "string", nullable: true),
                    new OA\Property(property: "firstname", type: "string", nullable: true, description: "نام (for Natural) / نام نماینده (for Legal)"),
                    new OA\Property(property: "lastname", type: "string", nullable: true, description: "نام خانوادگی (for Natural) / نام خانوادگی نماینده (for Legal)"),
                    new OA\Property(property: "business_name", type: "string", nullable: true, description: "نام کسب و کار (for Legal)"),
                    new OA\Property(property: "display_name", type: "string", nullable: true, description: "نام نمایشی"),
                    new OA\Property(property: "mobile", type: "string", nullable: true, description: "شماره موبایل (for Natural) / شماره موبایل نماینده (for Legal)"),
                    new OA\Property(property: "authentication_methods", type: "array", items: new OA\Items(type: "string"), nullable: true),
                    new OA\Property(property: "access_levels", type: "array", items: new OA\Items(type: "string"), nullable: true),
                    new OA\Property(property: "password", type: "string", nullable: true),
                    new OA\Property(property: "profile_image", type: "string", nullable: true),
                    new OA\Property(property: "national_code", type: "string", nullable: true),
                    new OA\Property(property: "economic_code", type: "string", nullable: true),
                    new OA\Property(property: "birth_certificate_number", type: "string", nullable: true),
                    new OA\Property(property: "country", type: "string", nullable: true),
                    new OA\Property(property: "province_id", type: "integer", nullable: true),
                    new OA\Property(property: "city_id", type: "integer", nullable: true),
                    new OA\Property(property: "address", type: "string", nullable: true),
                    new OA\Property(property: "postal_code", type: "string", nullable: true),
                    new OA\Property(property: "phone", type: "string", nullable: true),
                    new OA\Property(property: "email", type: "string", nullable: true),
                    new OA\Property(property: "website", type: "string", nullable: true),
                    new OA\Property(property: "birth_date", type: "string", format: "date", nullable: true),
                    new OA\Property(property: "membership_date", type: "string", format: "date", nullable: true),
                    new OA\Property(property: "status", type: "integer", example: 1, nullable: true),
                    new OA\Property(property: "tags", type: "array", items: new OA\Items(type: "string", format: "uuid"), nullable: true),
                    new OA\Property(property: "accounts", type: "array", items: new OA\Items(type: "object"), nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Customer updated successfully"),
            new OA\Response(response: 404, description: "Customer not found"),
            new OA\Response(response: 400, description: "Validation error"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function update(Request $request, string $customer_id): JsonResponse
    {
        try {
            $this->is_edit_mode = true;
            $this->customer_id = $customer_id;
            return $this->create_or_update($request);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Delete(
        path: "/api/shop/admin/v1/customers/{customer_id}",
        summary: "Delete a customer",
        description: "Deletes a specific customer from the system.",
        tags: ["Shop Admin: Customers"],
        security: [['AdminToken' => []]],
        operationId: "shop-admin-v1-customers-delete",
        parameters: [
            new OA\Parameter(name: "customer_id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid"), example: "f47ac10b-58cc-4372-a567-0e02b2c3d479"),
        ],
        responses: [
            new OA\Response(response: 200, description: "Deleted"),
            new OA\Response(response: 404, description: "Customer not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function delete(string $customer_id): JsonResponse
    {
        try {
            $this->customerRepository->deleteCustomer($customer_id);
            return ApiResponseClass::sendResponse([], '', 200);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 404));
        }
    }

    private function create_or_update(Request $request): JsonResponse
    {
        $this->prepare_form_data($request);
        $validator = $this->validate_request();
        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'messages' => $validator->errors()], 400);
        }
        $customer = $this->is_edit_mode
            ? $this->customerRepository->updateCustomer($this->customer_id, $this->form)
            : $this->customerRepository->createCustomer($this->form);
        return ApiResponseClass::sendResponse(new CustomerResource($customer));
    }

    private function prepare_form_data(Request $request): void
    {
        $this->form['type'] = $request->type ?? CustomerTypeEnum::Natural->value;
        $this->form['description'] = $request->description;
        $this->form['firstname'] = $request->firstname;
        $this->form['lastname'] = $request->lastname;
        $this->form['business_name'] = $request->business_name;
        $this->form['display_name'] = $request->display_name;
        $this->form['mobile'] = $request->mobile;
        $this->form['authentication_methods'] = $request->authentication_methods;
        $this->form['access_levels'] = $request->access_levels;
        // Only set password if provided (for create) or if explicitly provided (for update)
        if ($request->has('password') && !empty($request->password)) {
            $this->form['password'] = bcrypt($request->password);
        } elseif (!$this->is_edit_mode) {
            // For create, password is optional but can be null
            $this->form['password'] = null;
        }
        $this->form['profile_image'] = $request->profile_image;
        $this->form['national_code'] = $request->national_code;
        $this->form['economic_code'] = $request->economic_code;
        $this->form['birth_certificate_number'] = $request->birth_certificate_number;
        $this->form['country'] = $request->country;
        $this->form['province_id'] = $request->province_id;
        $this->form['city_id'] = $request->city_id;
        $this->form['address'] = $request->address;
        $this->form['postal_code'] = $request->postal_code;
        $this->form['phone'] = $request->phone;
        $this->form['email'] = $request->email;
        $this->form['website'] = $request->website;
        $this->form['birth_date'] = $request->birth_date;
        $this->form['membership_date'] = $request->membership_date;
        $this->form['status'] = $request->status ?? CustomerStatusEnum::Active->value;
        
        // Tags and accounts
        if ($request->has('tags')) {
            $this->form['tags'] = $request->tags;
        }
        if ($request->has('accounts')) {
            $this->form['accounts'] = $request->accounts;
        }
    }

    private function validate_request(): \Illuminate\Validation\Validator
    {
        $rules = [
            'type' => ['nullable', 'integer', 'in:1,2'],
            'description' => ['nullable', 'string'],
            'firstname' => ['nullable', 'string', 'max:255'],
            'lastname' => ['nullable', 'string', 'max:255'],
            'business_name' => ['nullable', 'string', 'max:255'],
            'display_name' => ['required', 'string', 'max:255'],
            'mobile' => ['nullable', 'string', 'max:15'],
            'authentication_methods' => ['nullable', 'array'],
            'access_levels' => ['nullable', 'array'],
            'password' => [$this->is_edit_mode ? 'nullable' : 'nullable', 'string', 'min:8'],
            'profile_image' => ['nullable', 'string'],
            'national_code' => ['nullable', 'string', 'size:10'],
            'economic_code' => ['nullable', 'string'],
            'birth_certificate_number' => ['nullable', 'string'],
            'country' => ['nullable', 'string', 'max:255'],
            'province_id' => ['nullable', 'integer', 'exists:provinces,id'],
            'city_id' => ['nullable', 'integer', 'exists:cities,id'],
            'address' => ['nullable', 'string'],
            'postal_code' => ['nullable', 'string', 'max:10'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'birth_date' => ['nullable', 'date'],
            'membership_date' => ['nullable', 'date'],
            'status' => ['nullable', 'integer', 'in:1,2'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['uuid', 'exists:shop_customer_tags,id'],
            'accounts' => ['nullable', 'array'],
            'accounts.*.account_number' => ['required_with:accounts', 'string'],
            'accounts.*.account_type' => ['nullable', 'string'],
            'accounts.*.bank_name' => ['nullable', 'string'],
            'accounts.*.iban' => ['nullable', 'string'],
            'accounts.*.card_number' => ['nullable', 'string'],
            'accounts.*.is_default' => ['nullable', 'boolean'],
            'accounts.*.description' => ['nullable', 'string'],
        ];

        return Validator::make($this->form, $rules);
    }
}
