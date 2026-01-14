<?php

namespace App\Http\Controllers\Admin\V1;

use App\Classes\ApiResponseClass;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\AdminBulkResource;
use Illuminate\Validation\Validator;
use App\Http\Resources\Admin\AdminResource;
use App\Repositories\Contracts\AdminRepositoryInterface;
use Illuminate\Support\Facades\Validator as ValidatorFacade;
use OpenApi\Attributes as OA;
use Exception;

class AdminController extends Controller {

    private array $form = [];
    private ?string $admin_id = null;
    private bool $is_edit_mode = false;

    public function __construct(
        private readonly AdminRepositoryInterface $adminRepository
    ) {
        //
    }

    #[OA\Get(
        path: "/admin/v1/admins",
        summary: "Get a paginated list of admins",
        description: "Retrieves a paginated list of admins with their details.",
        tags: ["Admin: Admins"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-admins-list",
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
                description: "Search query for filtering admins",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", example: "John"),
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
                                property: "admins",
                                type: "array",
                                items: new OA\Items(
                                    type: "object",
                                    properties: [
                                        new OA\Property(property: "id", type: "string", format: "uuid", example: "f47ac10b-58cc-4372-a567-0e02b2c3d479"),
                                        new OA\Property(property: "iam_id", type: "string", nullable: true),
                                        new OA\Property(property: "username", type: "string", example: "john_doe"),
                                        new OA\Property(property: "firstname", type: "string", nullable: true, example: "John"),
                                        new OA\Property(property: "lastname", type: "string", nullable: true, example: "Doe"),
                                        new OA\Property(property: "national_code", type: "string", nullable: true, example: "1234567890"),
                                        // new OA\Property(property: "scope", type: "array", items: new OA\Items(type: "string"), example: ["admin", "editor"]),
                                        new OA\Property(property: "mobile", type: "string", nullable: true, example: "09121234567"),
                                        new OA\Property(property: "can_login_with_mobile", type: "boolean", example: false),
                                        new OA\Property(property: "can_login_with_username", type: "boolean", example: true),
                                        new OA\Property(property: "can_login_with_sso", type: "boolean", example: false),
                                        new OA\Property(property: "created_by", type: "string", format: "uuid", nullable: true),
                                        new OA\Property(property: "updated_by", type: "string", format: "uuid", nullable: true),
                                        new OA\Property(property: "is_active", type: "boolean", example: true),
                                        new OA\Property(property: "created_at", type: "string", format: "date-time"),
                                        new OA\Property(property: "updated_at", type: "string", format: "date-time"),
                                    ]
                                )
                            ),                            
                            new OA\Property(
                                property: 'pagination',
                                type: 'object',
                                properties: [
                                    new OA\Property(property: "current_page", type: "integer", example: 1),
                                    new OA\Property(property: "per_page", type: "integer", example: 10),
                                    new OA\Property(property: "total_count", type: "integer", example: 100),
                                    new OA\Property(property: "last_page", type: "integer", example: 10),
                                    new OA\Property(property: "has_more_pages", type: "boolean", example: false),
                                ]
                            ),
                        ]),
                    ],
                )
            ),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function list(Request $request): JsonResponse {
        try {
            $admins = $this->adminRepository->getAllAdmins($request);
            return ApiResponseClass::sendResponse(AdminResource::collection($admins));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)((int)($exception->getCode() ?: 500)));
        }
    }

    #[OA\Get(
        path: "/admin/v1/admins/{admin_id}",
        summary: "Get details of a single admin",
        description: "Retrieves detailed information of a specific admin.",
        tags: ["Admin: Admins"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-admins-single",
        parameters: [
            new OA\Parameter(name: "admin_id", in: "path", required: true, schema: new OA\Schema(type: "string"), example: 'uuid'),
        ],
        responses: [
            new OA\Response(response: 200, description: "Success", content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: 'status', type: 'string', example: 'success'),
                    new OA\Property(property: 'data', type: 'object', properties: [
                        new OA\Property(property: "id", type: "string", format: "uuid", example: "f47ac10b-58cc-4372-a567-0e02b2c3d479"),
                        new OA\Property(property: "iam_id", type: "string", nullable: true),
                        new OA\Property(property: "username", type: "string", example: "john_doe"),
                        new OA\Property(property: "firstname", type: "string", nullable: true, example: "John"),
                        new OA\Property(property: "lastname", type: "string", nullable: true, example: "Doe"),
                        new OA\Property(property: "national_code", type: "string", nullable: true, example: "1234567890"),
                        // new OA\Property(property: "scope", type: "array", items: new OA\Items(type: "string"), example: ["admin", "editor"]),
                        new OA\Property(property: "mobile", type: "string", nullable: true, example: "09121234567"),
                        new OA\Property(property: "can_login_with_mobile", type: "boolean", example: false),
                        new OA\Property(property: "can_login_with_username", type: "boolean", example: true),
                        new OA\Property(property: "can_login_with_sso", type: "boolean", example: false),
                        new OA\Property(property: "created_by", type: "string", format: "uuid", nullable: true),
                        new OA\Property(property: "updated_by", type: "string", format: "uuid", nullable: true),
                        new OA\Property(property: "is_active", type: "boolean", example: true),
                        new OA\Property(property: "created_at", type: "string", format: "date-time"),
                        new OA\Property(property: "updated_at", type: "string", format: "date-time"),
                    ])
                ],
            )),
            new OA\Response(response: 404, description: "Admin not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function single(string $admin_id): JsonResponse {
        try {
            $admin = $this->adminRepository->getOrFailAdminById($admin_id);
            return ApiResponseClass::sendResponse(new AdminResource($admin));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 404));
        }
    }

    #[OA\Post(
        path: "/admin/v1/admins",
        summary: "Create a new admin",
        description: "Creates a new admin with validation and data processing.",
        tags: ["Admin: Admins"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-admins-create",
        parameters: [
            new OA\Parameter(name: "username", in: "query", required: true, schema: new OA\Schema(type: "string"), example: "1234567890"),
            new OA\Parameter(name: "password", in: "query", required: false, schema: new OA\Schema(type: "string", format: "password"), example: ""),
            new OA\Parameter(name: "firstname", in: "query", required: false, schema: new OA\Schema(type: "string"), example: "John"),
            new OA\Parameter(name: "lastname", in: "query", required: false, schema: new OA\Schema(type: "string"), example: "Doe"),
            new OA\Parameter(name: "national_code", in: "query", required: false, schema: new OA\Schema(type: "string"), example: "1234567890"),
            // new OA\Parameter(name: "scope", in: "query", required: false, schema: new OA\Schema(type: "array", items: new OA\Items(type: "string")), example: ["admin", "editor"]),
            new OA\Parameter(name: "mobile", in: "query", required: false, schema: new OA\Schema(type: "string"), example: "09121234567"),
            new OA\Parameter(name: "can_login_with_mobile", in: "query", required: false, schema: new OA\Schema(type: "boolean"), example: true),
            new OA\Parameter(name: "can_login_with_username", in: "query", required: false, schema: new OA\Schema(type: "boolean"), example: true),
            new OA\Parameter(name: "can_login_with_sso", in: "query", required: false, schema: new OA\Schema(type: "boolean"), example: true),
            new OA\Parameter(name: "is_active", in: "query", required: false, schema: new OA\Schema(type: "boolean"), example: true),
        ],
        responses: [
            new OA\Response(response: 200, description: "Admin created successfully"),
            new OA\Response(response: 400, description: "Validation error"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function store(Request $request): JsonResponse {
        try {
            return $this->create_or_update($request);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)((int)($exception->getCode() ?: 500)));
        }
    }

    #[OA\Put(
        path: "/admin/v1/admins/{admin_id}",
        summary: "Update an existing admin",
        description: "Updates an admin's details with validation and data processing.",
        tags: ["Admin: Admins"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-admins-update",
        parameters: [
            new OA\Parameter(name: "admin_id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid"), example: "f47ac10b-58cc-4372-a567-0e02b2c3d479"),
            new OA\Parameter(name: "username", in: "query", required: true, schema: new OA\Schema(type: "string"), example: "1234567890"),
            new OA\Parameter(name: "password", in: "query", required: false, schema: new OA\Schema(type: "string", format: "password"), example: ""),
            new OA\Parameter(name: "firstname", in: "query", required: false, schema: new OA\Schema(type: "string"), example: "John"),
            new OA\Parameter(name: "lastname", in: "query", required: false, schema: new OA\Schema(type: "string"), example: "Doe"),
            new OA\Parameter(name: "national_code", in: "query", required: false, schema: new OA\Schema(type: "string"), example: "1234567890"),
            // new OA\Parameter(name: "scope", in: "query", required: false, schema: new OA\Schema(type: "array", items: new OA\Items(type: "string")), example: ["admin", "editor"]),
            new OA\Parameter(name: "mobile", in: "query", required: false, schema: new OA\Schema(type: "string"), example: "09121234567"),
            new OA\Parameter(name: "can_login_with_mobile", in: "query", required: false, schema: new OA\Schema(type: "boolean"), example: true),
            new OA\Parameter(name: "can_login_with_username", in: "query", required: false, schema: new OA\Schema(type: "boolean"), example: true),
            new OA\Parameter(name: "can_login_with_sso", in: "query", required: false, schema: new OA\Schema(type: "boolean"), example: true),
            new OA\Parameter(name: "is_active", in: "query", required: false, schema: new OA\Schema(type: "boolean"), example: true),
        ],
        responses: [
            new OA\Response(response: 200, description: "Admin updated successfully"),
            new OA\Response(response: 404, description: "Admin not found"),
            new OA\Response(response: 400, description: "Validation error"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function update(Request $request, string $admin_id): JsonResponse {
        try {
            $this->is_edit_mode = true;
            $this->admin_id = $admin_id;
            return $this->create_or_update($request);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)((int)($exception->getCode() ?: 500)));
        }
    }

    #[OA\Delete(
        path: "/admin/v1/admins/{admin_id}",
        summary: "Delete an admin",
        description: "Deletes a specific admin from the system.",
        tags: ["Admin: Admins"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-admins-delete",
        parameters: [
            new OA\Parameter(name: "admin_id", in: "path", required: true, schema: new OA\Schema(type: "string"), example: 'uuid'),
        ],
        responses: [
            new OA\Response(response: 200, description: "Deleted"),
            new OA\Response(response: 404, description: "Admin not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function delete(string $admin_id): JsonResponse|Response {
        try {
            $this->adminRepository->deleteAdmin($admin_id);
            return ApiResponseClass::sendResponse([], '', 200);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 404));
        }
    }

    private function create_or_update(Request $request): JsonResponse {
        $this->prepare_form_data($request);
        $validator = $this->validate_request();
        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'messages' => $validator->errors()], 400);
        }
        $admin = $this->is_edit_mode
            ? $this->adminRepository->updateAdmin($this->admin_id, $this->form)
            : $this->adminRepository->createAdmin($this->form);
        return ApiResponseClass::sendResponse(new AdminResource($admin));
    }

    private function prepare_form_data(Request $request): void {
        $this->form['username'] = $request->username;
        $this->form['firstname'] = $request->firstname;
        $this->form['lastname'] = $request->lastname;
        $this->form['national_code'] = $request->national_code;
        $this->form['scope'] = $request->scope;
        $this->form['mobile'] = $request->mobile;
        $this->form['can_login_with_mobile'] = $request->can_login_with_mobile == true ? true : false;
        $this->form['can_login_with_username'] = $request->can_login_with_username == true ? true : false;
        $this->form['can_login_with_sso'] = $request->can_login_with_sso == true ? true : false;
        $this->form['is_active'] = $request->is_active == true ? true : false;
        $this->form['password'] = $request->password ? bcrypt($request->password) : null;
    }
    

    private function validate_request(): Validator {
        return ValidatorFacade::make($this->form, [
            'username' => ['required', 'string', 'max:255', 'unique:users,username,' . $this->admin_id],
            'firstname' => ['nullable', 'string', 'max:255'],
            'lastname' => ['nullable', 'string', 'max:255'],
            'national_code' => ['nullable', 'string', 'size:10'],
            'scope' => ['nullable', 'array'],
            'mobile' => ['nullable', 'string', 'max:15'],
            'is_active' => ['nullable', 'boolean'],
            'can_login_with_mobile' => ['nullable', 'boolean'],
            'can_login_with_username' => ['nullable', 'boolean'],
            'can_login_with_sso' => ['nullable', 'boolean'],
            'password' => [$this->is_edit_mode ? 'nullable' : 'nullable', 'string', 'min:8'],
        ], [
            'username.unique' => 'Username already exists.',
            'national_code.size' => 'national_code must be exactly 10 characters.',
        ]);
    }


    #[OA\Post(
        path: "/system/v1/get-admins-bulk",
        summary: "Get list of admins with UUIDs",
        description: "Get list of admins with UUIDs.",
        tags: ["System: Bulk"],
        security: [],
        operationId: "system-v1-get-admins-bulk",
        parameters: [
            new OA\Parameter(
                name: "uuids[]",
                description: "UUIDs",
                in: "query",
                required: true,
                schema: new OA\Schema(
                    type: "array",
                    items: new OA\Items(type: "string", format: "uuid", example: "9e2dac06-c128-45a6-bb9f-96089f33f85b")
                ),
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
                                property: "admins",
                                type: "array",
                                items: new OA\Items(
                                    type: "object",
                                    properties: [
                                        new OA\Property(property: "uuid", type: "uuid", example: '9e2dac06-c128-45a6-bb9f-96089f33f85b'),
                                        new OA\Property(property: "firstname", type: "string", example: "Mahdi"),
                                        new OA\Property(property: "lastname", type: "string", example: "Hosseini"),
                                        // new OA\Property(property: "mobile", type: "string", example: "09123456789"),
                                    ]
                                ),
                            ),
                            // new OA\Property(
                            //     property: 'pagination',
                            //     type: 'object',
                            //     properties: [
                            //         new OA\Property(property: "current_page", type: "integer", example: 1),
                            //         new OA\Property(property: "per_page", type: "integer", example: 10),
                            //         new OA\Property(property: "total_count", type: "integer", example: 100),
                            //         new OA\Property(property: "last_page", type: "integer", example: 10),
                            //         new OA\Property(property: "has_more_pages", type: "boolean", example: false),
                            //     ]
                            // ),
                        ]),
                    ],
                )
            ),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]

    #[OA\Post(
        path: "/admin/v1/admins/bulk",
        summary: "Get list of admins with UUIDs",
        description: "Get list of admins with UUIDs.",
        tags: ["Admin: Admins"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-admins-bulk",
        parameters: [
            new OA\Parameter(
                name: "uuids[]",
                description: "UUIDs",
                in: "query",
                required: true,
                schema: new OA\Schema(
                    type: "array",
                    items: new OA\Items(type: "string", format: "uuid", example: "9e2dac06-c128-45a6-bb9f-96089f33f85b")
                ),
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
                                property: "admins",
                                type: "array",
                                items: new OA\Items(
                                    type: "object",
                                    properties: [
                                        new OA\Property(property: "uuid", type: "uuid", example: '9e2dac06-c128-45a6-bb9f-96089f33f85b'),
                                        new OA\Property(property: "firstname", type: "string", example: "Mahdi"),
                                        new OA\Property(property: "lastname", type: "string", example: "Hosseini"),
                                        // new OA\Property(property: "mobile", type: "string", example: "09123456789"),
                                    ]
                                ),
                            ),
                            // new OA\Property(
                            //     property: 'pagination',
                            //     type: 'object',
                            //     properties: [
                            //         new OA\Property(property: "current_page", type: "integer", example: 1),
                            //         new OA\Property(property: "per_page", type: "integer", example: 10),
                            //         new OA\Property(property: "total_count", type: "integer", example: 100),
                            //         new OA\Property(property: "last_page", type: "integer", example: 10),
                            //         new OA\Property(property: "has_more_pages", type: "boolean", example: false),
                            //     ]
                            // ),
                        ]),
                    ],
                )
            ),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]

    public function adminBulk(Request $request): JsonResponse {
        
        try{
            
            $request->validate([
                'uuids'   => ['required', 'array', 'min:1'], // Ensure it's an array with at least one item
                'uuids.*' => ['required', 'uuid'], 
            ], [
                'uuids.required' => 'وارد کردن شناسه uuid الزامی است.',
                'uuids.uuid' => 'فرمت شناسه uuid معتبر نیست.'
            ]);

            $uuids = $request->input('uuids'); // Get list of UUIDs

            $users = $this->adminRepository->getAdminsByUuids($uuids);
            return ApiResponseClass::sendResponse([
                'admins' => AdminBulkResource::collection($users),
            ]);

        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), 400);
        }
    }

    #[OA\Get(
        path: "/admin/v1/my-roles",
        summary: "Get current admin roles grouped by service",
        description: "Retrieves the roles assigned to the currently authenticated admin, with roles as sub-arrays of services.",
        tags: ["Admin: Admins Auth"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-my-roles",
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
                                property: "roles",
                                type: "array",
                                items: new OA\Items(
                                    type: "object",
                                    properties: [
                                        new OA\Property(property: "id", type: "string", format: "uuid", example: "f47ac10b-58cc-4372-a567-0e02b2c3d479"),
                                        new OA\Property(property: "title", type: "string", example: "Service Title"),
                                        new OA\Property(property: "slug", type: "string", example: "service-slug"),
                                        new OA\Property(property: "description", type: "string", nullable: true),
                                        new OA\Property(
                                            property: "roles",
                                            type: "array",
                                            items: new OA\Items(
                                                type: "object",
                                                properties: [
                                                    new OA\Property(property: "id", type: "string", format: "uuid", example: "f47ac10b-58cc-4372-a567-0e02b2c3d479"),
                                                    new OA\Property(property: "title", type: "string", example: "Admin Role Title"),
                                                    new OA\Property(property: "description", type: "string", nullable: true, example: "Admin Role Description"),
                                                    new OA\Property(
                                                        property: "permissions",
                                                        type: "object",
                                                        additionalProperties: new OA\AdditionalProperties(
                                                            type: "string"
                                                        ),
                                                        example: [
                                                            "perm1" => "Perm1 Title",
                                                            "perm2" => "Perm2 Title"
                                                        ]
                                                    ),
                                                ]
                                            )
                                        ),
                                    ]
                                )
                            ),
                        ]),
                    ],
                )
            ),
            new OA\Response(response: 401, description: "Unauthorized"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function getMyRoles(Request $request): JsonResponse {
        try {
            // Get the current authenticated admin UUID from middleware
            $waas_uuid = $request->attributes->get('waas_uuid');

            // Get admin roles through the admin repository
            $roles = $this->adminRepository->getAdminRoles($waas_uuid);
            
            return ApiResponseClass::sendResponse([
                'roles' => $roles
            ]);

        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Get(
        path: "/admin/v1/my-info",
        summary: "Get current admin information",
        description: "Retrieves the information of the currently authenticated admin.",
        tags: ["Admin: Admins Auth"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-my-info",
        responses: [
            new OA\Response(
                response: 200,
                description: "Success",
                content: new OA\JsonContent(
                    type: "object",
                    properties: [
                        new OA\Property(property: 'status', type: 'string', example: 'success'),
                        new OA\Property(property: 'data', type: 'object', properties: [
                            new OA\Property(property: "admin", type: "object", properties: [
                                new OA\Property(property: "id", type: "string", format: "uuid", example: "f47ac10b-58cc-4372-a567-0e02b2c3d479"),
                                new OA\Property(property: "iam_id", type: "string", nullable: true),
                                new OA\Property(property: "username", type: "string", example: "john_doe"),
                                new OA\Property(property: "firstname", type: "string", nullable: true, example: "John"),
                                new OA\Property(property: "lastname", type: "string", nullable: true, example: "Doe"),
                                new OA\Property(property: "national_code", type: "string", nullable: true, example: "1234567890"),
                                new OA\Property(property: "scope", type: "array", items: new OA\Items(type: "string"), example: ["admin", "editor"]),
                                new OA\Property(property: "mobile", type: "string", nullable: true, example: "09121234567"),
                                new OA\Property(property: "can_login_with_mobile", type: "boolean", example: false),
                                new OA\Property(property: "can_login_with_username", type: "boolean", example: true),
                                new OA\Property(property: "can_login_with_sso", type: "boolean", example: false),
                                new OA\Property(property: "is_active", type: "boolean", example: true),
                                new OA\Property(property: "created_by", type: "string", format: "uuid", nullable: true),
                                new OA\Property(property: "updated_by", type: "string", format: "uuid", nullable: true),
                                new OA\Property(property: "created_at", type: "string", format: "date-time"),
                                new OA\Property(property: "updated_at", type: "string", format: "date-time"),
                            ]),
                        ]),
                    ],
                )
            ),
            new OA\Response(response: 401, description: "Unauthorized"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function getMyInfo(Request $request): JsonResponse {
        try {
            // Get the current authenticated admin UUID from middleware
            $waas_uuid = $request->attributes->get('waas_uuid');

            // Get admin from repository using the UUID
            $admin = $this->adminRepository->findAdminById($waas_uuid);
            
            if (!$admin) {
                return response()->json([
                    'status' => 'error',
                    'error' => [
                        'code' => 404,
                        'message' => ['Admin not found']
                    ]
                ], 404);
            }

            // Return admin information using the AdminResource
            return ApiResponseClass::sendResponse([
                'admin' => new AdminResource($admin)
            ]);

        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }
}