<?php

namespace App\Http\Controllers\Admin\V1;

use App\Classes\ApiResponseClass;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Validation\Validator;
use App\Http\Resources\Admin\AdminAdminRoleResource;
use App\Repositories\Contracts\AdminAdminRoleRepositoryInterface;
use Illuminate\Support\Facades\Validator as ValidatorFacade;
use OpenApi\Attributes as OA;
use Exception;

class AdminAdminRoleController extends Controller {

    private array $form = [];
    private ?string $admin_admin_role_id = null;
    private bool $is_edit_mode = false;
    private ?string $admin_id = null;

    public function __construct(
        private readonly AdminAdminRoleRepositoryInterface $adminAdminRoleRepository
    ) {
        //
    }

    #[OA\Get(
        path: "/admin/v1/admins/{admin_id}/roles",
        summary: "Get a paginated list of admin-admin roles",
        description: "Retrieves a paginated list of admin-admin roles with their details.",
        tags: ["Admin: Admins Roles Assignment"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-admin-admin-roles-list",
        parameters: [
            new OA\Parameter(
                name: "admin_id",
                description: "Admin ID",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "string", example: "uuid"),
            ),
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
                description: "Search query for filtering admin-admin roles",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", example: "Admin-Admin Role"),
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
                                property: "admin_admin_roles",
                                type: "array",
                                items: new OA\Items(
                                    type: "object",
                                    properties: [
                                        new OA\Property(property: "id", type: "string", example: "uuid"),
                                        new OA\Property(property: "description", type: "string", example: "Admin-Admin Role Description"),
                                        new OA\Property(property: "language_code", type: "string", example: "en"),
                                        new OA\Property(property: "admin_role", type: "object", properties: [
                                            new OA\Property(property: "id", type: "string", example: "uuid"),
                                            new OA\Property(property: "title", type: "string", example: "Admin Role Title"),
                                            new OA\Property(property: "description", type: "string", example: "Admin Role Description"),
                                            new OA\Property(property: "permissions", type: "array", items: new OA\Items(type: "string"), example: ["permission1", "permission2"]),
                                        ]),
                                        new OA\Property(property: "department", type: "object", properties: [
                                            new OA\Property(property: "id", type: "string", example: "uuid"),
                                            new OA\Property(property: "title", type: "string", example: "Department Title"),
                                            new OA\Property(property: "description", type: "string", example: "Department Description"),
                                        ]),
                                    ]
                                ),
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
    public function list(Request $request, string $admin_id): JsonResponse {
        try {
            $this->admin_id = $admin_id;
            $adminAdminRoles = $this->adminAdminRoleRepository->getAllAdminAdminRoles($request, $admin_id);
            return ApiResponseClass::sendResponse(AdminAdminRoleResource::collection($adminAdminRoles));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), 200);
        }
    }

    #[OA\Get(
        path: "/admin/v1/admins/{admin_id}/roles/{admin_admin_role_id}",
        summary: "Get details of a single admin-admin role",
        description: "Retrieves detailed information of a specific admin-admin role.",
        tags: ["Admin: Admins Roles Assignment"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-admin-admin-roles-single",
        parameters: [
            new OA\Parameter(name: "admin_id", in: "path", required: true, schema: new OA\Schema(type: "string"), example: "uuid"),
            new OA\Parameter(name: "admin_admin_role_id", in: "path", required: true, schema: new OA\Schema(type: "string"), example: "uuid"),
        ],
        responses: [
            new OA\Response(response: 200, description: "Success", content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: 'status', type: 'string', example: 'success'),
                    new OA\Property(property: 'data', type: 'object', properties: [
                        new OA\Property(property: "id", type: "string", example: "uuid"),
                        new OA\Property(property: "description", type: "string", example: "Admin-Admin Role Description"),
                        new OA\Property(property: "language_code", type: "string", example: "en"),
                        new OA\Property(property: "admin_role", type: "object", properties: [
                            new OA\Property(property: "id", type: "string", example: "uuid"),
                            new OA\Property(property: "title", type: "string", example: "Admin Role Title"),
                            new OA\Property(property: "description", type: "string", example: "Admin Role Description"),
                            new OA\Property(property: "permissions", type: "array", items: new OA\Items(type: "string"), example: ["permission1", "permission2"]),
                        ]),
                        new OA\Property(property: "department", type: "object", properties: [
                            new OA\Property(property: "id", type: "string", example: "uuid"),
                            new OA\Property(property: "title", type: "string", example: "Department Title"),
                            new OA\Property(property: "description", type: "string", example: "Department Description"),
                        ]),
                    ])
                ],
            )),
            new OA\Response(response: 404, description: "Admin-Admin Role not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function single(string $admin_id, string $admin_admin_role_id): JsonResponse {
        try {
            $this->admin_id = $admin_id;
            $adminAdminRole = $this->adminAdminRoleRepository->getOrFailAdminAdminRoleById($admin_admin_role_id, $admin_id);
            return ApiResponseClass::sendResponse(new AdminAdminRoleResource($adminAdminRole));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 404));
        }
    }

    #[OA\Post(
        path: "/admin/v1/admins/{admin_id}/roles",
        summary: "Create a new admin-admin role",
        description: "Creates a new admin-admin role with validation and data processing.",
        tags: ["Admin: Admins Roles Assignment"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-admin-admin-roles-create",
        parameters: [
            new OA\Parameter(name: "admin_id", in: "path", required: true, schema: new OA\Schema(type: "string"), example: "uuid"),
            new OA\Parameter(name: "description", in: "query", required: false, schema: new OA\Schema(type: "string"), example: "Admin-Admin Role Description"),
            new OA\Parameter(name: "admin_role_id", in: "query", required: true, schema: new OA\Schema(type: "string"), example: "uuid"),
            new OA\Parameter(name: "department_id", in: "query", required: true, schema: new OA\Schema(type: "string"), example: "uuid"),
            new OA\Parameter(name: "language_code", in: "query", required: true, schema: new OA\Schema(type: "string"), example: "en"),
        ],
        responses: [
            new OA\Response(response: 200, description: "Admin-Admin Role created successfully"),
            new OA\Response(response: 400, description: "Validation error"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function store(Request $request, string $admin_id): JsonResponse {
        try {
            $this->admin_id = $admin_id;
            return $this->create_or_update($request);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Put(
        path: "/admin/v1/admins/{admin_id}/roles/{admin_admin_role_id}",
        summary: "Update an existing admin-admin role",
        description: "Updates an admin-admin role's details with validation and data processing.",
        tags: ["Admin: Admins Roles Assignment"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-admin-admin-roles-update",
        parameters: [
            new OA\Parameter(name: "admin_id", in: "path", required: true, schema: new OA\Schema(type: "string"), example: "uuid"),
            new OA\Parameter(name: "admin_admin_role_id", in: "path", required: true, schema: new OA\Schema(type: "string"), example: "uuid"),
            new OA\Parameter(name: "description", in: "query", required: false, schema: new OA\Schema(type: "string"), example: "Admin-Admin Role Description"),
            new OA\Parameter(name: "admin_role_id", in: "query", required: true, schema: new OA\Schema(type: "string"), example: "uuid"),
            new OA\Parameter(name: "department_id", in: "query", required: true, schema: new OA\Schema(type: "string"), example: "uuid"),
            new OA\Parameter(name: "language_code", in: "query", required: true, schema: new OA\Schema(type: "string"), example: "en"),
        ],
        responses: [
            new OA\Response(response: 200, description: "Admin-Admin Role updated successfully"),
            new OA\Response(response: 404, description: "Admin-Admin Role not found"),
            new OA\Response(response: 400, description: "Validation error"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function update(Request $request, string $admin_id, string $admin_admin_role_id): JsonResponse {
        try {
            $this->is_edit_mode = true;
            $this->admin_id = $admin_id;
            $this->admin_admin_role_id = $admin_admin_role_id;
            return $this->create_or_update($request);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Delete(
        path: "/admin/v1/admins/{admin_id}/roles/{admin_admin_role_id}",
        summary: "Delete an admin-admin role",
        description: "Deletes a specific admin-admin role from the system.",
        tags: ["Admin: Admins Roles Assignment"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-admin-admin-roles-delete",
        parameters: [
            new OA\Parameter(name: "admin_id", in: "path", required: true, schema: new OA\Schema(type: "string"), example: "uuid"),
            new OA\Parameter(name: "admin_admin_role_id", in: "path", required: true, schema: new OA\Schema(type: "string"), example: "uuid"),
        ],
        responses: [
            new OA\Response(response: 200, description: "Deleted"),
            new OA\Response(response: 404, description: "Admin-Admin Role not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function delete(string $admin_id, string $admin_admin_role_id): JsonResponse|Response {
        try {
            $this->admin_id = $admin_id;
            $this->adminAdminRoleRepository->deleteAdminAdminRole($admin_admin_role_id, $admin_id);
            return ApiResponseClass::sendResponse([], '', 200);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 404));
        }
    }

    #[OA\Get(
        path: "/admin/v1/admin-roles/{role_uuid}/admins",
        summary: "Get all admins by role UUID",
        description: "Retrieves all admins that have the specified role UUID, returning their firstname and lastname.",
        tags: ["Admin: Admins Roles Assignment"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-get-admins-by-role",
        parameters: [
            new OA\Parameter(
                name: "role_uuid",
                description: "Role UUID to find admins for",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "string", example: "uuid"),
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
                        new OA\Property(property: 'data', type: 'array', items: new OA\Items(
                            type: "object",
                            properties: [
                                new OA\Property(property: "id", type: "string", example: "uuid"),
                                new OA\Property(property: "firstname", type: "string", example: "John"),
                                new OA\Property(property: "lastname", type: "string", example: "Doe"),
                            ]
                        )),
                    ],
                )
            ),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function getAdminsByRole(string $role_uuid): JsonResponse {
        try {
            $admins = $this->adminAdminRoleRepository->getAdminsByRoleUuid($role_uuid);
            return ApiResponseClass::sendResponse($admins);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    private function create_or_update(Request $request): JsonResponse {
        $this->prepare_form_data($request);
        $validator = $this->validate_request();
        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'messages' => $validator->errors()], 400);
        }
        $adminAdminRole = $this->is_edit_mode
            ? $this->adminAdminRoleRepository->updateAdminAdminRole($this->admin_admin_role_id, $this->form, $this->admin_id)
            : $this->adminAdminRoleRepository->createAdminAdminRole($this->form, $this->admin_id);
        return ApiResponseClass::sendResponse(new AdminAdminRoleResource($adminAdminRole));
    }

    private function prepare_form_data(Request $request): void {
        $this->form['description'] = $request->description;
        $this->form['admin_role_id'] = $request->admin_role_id;
        $this->form['department_id'] = $request->department_id;
        $this->form['language_code'] = $request->language_code;
        $this->form['admin_id'] = $this->admin_id;
    }

    private function validate_request(): Validator {
        return ValidatorFacade::make($this->form, [
            'description' => ['nullable', 'string'],
            'admin_role_id' => ['required', 'uuid', 'exists:admin_roles,id'],
            'department_id' => ['required', 'uuid', 'exists:departments,id'],
            'language_code' => ['required', 'string', 'size:2'],
            'admin_id' => [
                'required', 
                'uuid', 
                'exists:users,id',
                function ($attribute, $value, $fail) {
                    // Check if the user exists and is an admin
                    $user = \App\Models\Admin::find($value);
                    if (!$user || $user->user_type !== 'admin') {
                        $fail('The selected admin does not exist or is not an admin.');
                    }
                }
            ],
        ], [
            'admin_role_id.exists' => 'The selected admin role does not exist.',
            'department_id.exists' => 'The selected department does not exist.',
            'admin_id.exists' => 'The selected admin does not exist.',
        ]);
    }
}