<?php

namespace App\Http\Controllers\Admin\V1;

use App\Classes\ApiResponseClass;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Validation\Validator;
use App\Http\Resources\Admin\AdminRoleResource;
use App\Http\Resources\Admin\AdminRoleListResource;
use App\Repositories\Contracts\AdminRoleRepositoryInterface;
use Illuminate\Support\Facades\Validator as ValidatorFacade;
use OpenApi\Attributes as OA;
use Exception;

class AdminRoleController extends Controller {

    private array $form = [];
    private ?string $admin_role_id = null;
    private bool $is_edit_mode = false;
    private ?string $service_id = null;

    public function __construct(
        private readonly AdminRoleRepositoryInterface $adminRoleRepository
    ) {
        //
    }

    #[OA\Get(
        path: "/admin/v1/services/{service_id}/admin-roles",
        summary: "Get a paginated list of Service Roles",
        description: "Retrieves a paginated list of Service Roles with their details.",
        tags: ["Admin: Services Admin Roles"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-admin-roles-list",
        parameters: [
            new OA\Parameter(
                name: "service_id",
                description: "Service ID",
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
                description: "Search query for filtering Service Roles",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", example: "Admin Role"),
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
                                property: "admin_roles",
                                type: "array",
                                items: new OA\Items(
                                    type: "object",
                                    properties: [
                                        new OA\Property(property: "id", type: "string", example: "uuid"),
                                        new OA\Property(property: "title", type: "string", example: "Admin Role Title"),
                                        new OA\Property(property: "description", type: "string", example: "Admin Role Description"),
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
                                        new OA\Property(property: "service", type: "object", properties: [
                                            new OA\Property(property: "id", type: "string", example: "uuid"),
                                            new OA\Property(property: "title", type: "string", example: "Service Title"),
                                            new OA\Property(property: "slug", type: "string", example: "service-title"),
                                            new OA\Property(property: "description", type: "string", example: "Service Description"),
                                            new OA\Property(property: "image", type: "string", example: "image_url"),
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
    public function list(Request $request, string $service_id): JsonResponse {
        try {
            $this->service_id = $service_id;
            $adminRoles = $this->adminRoleRepository->getAllAdminRoles($request, $service_id);
            return ApiResponseClass::sendResponse(AdminRoleResource::collection($adminRoles));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Get(
        path: "/admin/v1/services/{service_id}/admin-roles/{admin_role_id}",
        summary: "Get details of a single admin role",
        description: "Retrieves detailed information of a specific admin role.",
        tags: ["Admin: Services Admin Roles"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-admin-roles-single",
        parameters: [
            new OA\Parameter(name: "service_id", in: "path", required: true, schema: new OA\Schema(type: "string"), example: "uuid"),
            new OA\Parameter(name: "admin_role_id", in: "path", required: true, schema: new OA\Schema(type: "string"), example: "uuid"),
        ],
        responses: [
            new OA\Response(response: 200, description: "Success", content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: 'status', type: 'string', example: 'success'),
                    new OA\Property(property: 'data', type: 'object', properties: [
                        new OA\Property(property: "id", type: "string", example: "uuid"),
                        new OA\Property(property: "title", type: "string", example: "Admin Role Title"),
                        new OA\Property(property: "description", type: "string", example: "Admin Role Description"),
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
                        new OA\Property(property: "service", type: "object", properties: [
                            new OA\Property(property: "id", type: "string", example: "uuid"),
                            new OA\Property(property: "title", type: "string", example: "Service Title"),
                            new OA\Property(property: "slug", type: "string", example: "service-title"),
                            new OA\Property(property: "description", type: "string", example: "Service Description"),
                            new OA\Property(property: "image", type: "string", example: "image_url"),
                        ]),
                    ])
                ],
            )),
            new OA\Response(response: 404, description: "Admin Role not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function single(string $service_id, string $admin_role_id): JsonResponse {
        try {
            $this->service_id = $service_id;
            $adminRole = $this->adminRoleRepository->getOrFailAdminRoleById($admin_role_id, $service_id);
            return ApiResponseClass::sendResponse(new AdminRoleResource($adminRole));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 404));
        }
    }

    #[OA\Post(
        path: "/admin/v1/services/{service_id}/admin-roles",
        summary: "Create a new admin role",
        description: "Creates a new admin role with validation and data processing.",
        tags: ["Admin: Services Admin Roles"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-admin-roles-create",
        parameters: [
            new OA\Parameter(name: "service_id", in: "path", required: true, schema: new OA\Schema(type: "string"), example: "uuid"),
            new OA\Parameter(name: "title", in: "query", required: true, schema: new OA\Schema(type: "string"), example: "Admin Role Title"),
            new OA\Parameter(name: "description", in: "query", required: false, schema: new OA\Schema(type: "string"), example: "Admin Role Description"),
            new OA\Parameter(name: "permissions", in: "query", required: false, description: "A JSON object mapping permission keys to titles.",
                schema: new OA\Schema(
                    type: "string",
                    example: "{\"perm1\": \"Perm1 Title\", \"perm2\": \"Perm2 Title\"}"
                )
            ),
        ],
        responses: [
            new OA\Response(response: 200, description: "Admin Role created successfully"),
            new OA\Response(response: 400, description: "Validation error"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function store(Request $request, string $service_id): JsonResponse {
        try {
            $this->service_id = $service_id;
            return $this->create_or_update($request);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Put(
        path: "/admin/v1/services/{service_id}/admin-roles/{admin_role_id}",
        summary: "Update an existing admin role",
        description: "Updates an admin role's details with validation and data processing.",
        tags: ["Admin: Services Admin Roles"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-admin-roles-update",
        parameters: [
            new OA\Parameter(name: "service_id", in: "path", required: true, schema: new OA\Schema(type: "string"), example: "uuid"),
            new OA\Parameter(name: "admin_role_id", in: "path", required: true, schema: new OA\Schema(type: "string"), example: "uuid"),
            new OA\Parameter(name: "title", in: "query", required: true, schema: new OA\Schema(type: "string"), example: "Admin Role Title"),
            new OA\Parameter(name: "description", in: "query", required: false, schema: new OA\Schema(type: "string"), example: "Admin Role Description"),
            new OA\Parameter(name: "permissions", in: "query", required: false, description: "A JSON object mapping permission keys to titles.",
                schema: new OA\Schema(
                    type: "string",
                    example: "{\"perm1\": \"Perm1 Title\", \"perm2\": \"Perm2 Title\"}"
                )
            ),
        ],
        responses: [
            new OA\Response(response: 200, description: "Admin Role updated successfully"),
            new OA\Response(response: 404, description: "Admin Role not found"),
            new OA\Response(response: 400, description: "Validation error"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function update(Request $request, string $service_id, string $admin_role_id): JsonResponse {
        try {
            $this->is_edit_mode = true;
            $this->service_id = $service_id;
            $this->admin_role_id = $admin_role_id;
            return $this->create_or_update($request);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Delete(
        path: "/admin/v1/services/{service_id}/admin-roles/{admin_role_id}",
        summary: "Delete an admin role",
        description: "Deletes a specific admin role from the system.",
        tags: ["Admin: Services Admin Roles"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-admin-roles-delete",
        parameters: [
            new OA\Parameter(name: "service_id", in: "path", required: true, schema: new OA\Schema(type: "string"), example: "uuid"),
            new OA\Parameter(name: "admin_role_id", in: "path", required: true, schema: new OA\Schema(type: "string"), example: "uuid"),
        ],
        responses: [
            new OA\Response(response: 200, description: "Deleted"),
            new OA\Response(response: 404, description: "Admin Role not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function delete(string $service_id, string $admin_role_id): JsonResponse|Response {
        try {
            $this->service_id = $service_id;
            $this->adminRoleRepository->deleteAdminRole($admin_role_id, $service_id);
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
        $adminRole = $this->is_edit_mode
            ? $this->adminRoleRepository->updateAdminRole($this->admin_role_id, $this->form, $this->service_id)
            : $this->adminRoleRepository->createAdminRole($this->form, $this->service_id);
        return ApiResponseClass::sendResponse(new AdminRoleResource($adminRole));
    }

    private function prepare_form_data(Request $request): void {
        $this->form['title'] = $request->title;
        $this->form['description'] = $request->description;
        $this->form['permissions'] = json_decode($request->permissions, true);
        $this->form['service_id'] = $this->service_id;
    }

    private function validate_request(): Validator {
        return ValidatorFacade::make($this->form, [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'permissions' => ['nullable', 'array'],
            'service_id' => ['required', 'uuid', 'exists:services,id'],
        ], [
            'service_id.exists' => 'The selected service does not exist.',
        ]);
    }

    #[OA\Get(
        path: "/admin/v1/services/admin-roles-by-slug/{service_slug}",
        summary: "Get admin roles by service slug",
        description: "Retrieves a list of admin roles for a specific service using the service slug.",
        tags: ["Admin: Services Admin Roles"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-admin-roles-by-service-slug",
        parameters: [
            new OA\Parameter(
                name: "service_slug",
                description: "Service slug",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "string", example: "service-title"),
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
                                property: "admin_roles",
                                type: "array",
                                items: new OA\Items(
                                    type: "object",
                                    properties: [
                                        new OA\Property(property: "id", type: "string", example: "uuid"),
                                        new OA\Property(property: "title", type: "string", example: "Admin Role Title"),
                                        new OA\Property(property: "description", type: "string", example: "Admin Role Description"),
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
                                        new OA\Property(property: "service", type: "object", properties: [
                                            new OA\Property(property: "id", type: "string", example: "uuid"),
                                            new OA\Property(property: "title", type: "string", example: "Service Title"),
                                            new OA\Property(property: "slug", type: "string", example: "service-title"),
                                            new OA\Property(property: "description", type: "string", example: "Service Description"),
                                            new OA\Property(property: "image", type: "string", example: "image_url"),
                                        ]),
                                    ]
                                ),
                            ),
                        ]),
                    ],
                )
            ),
            new OA\Response(response: 404, description: "Service not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function getByServiceSlug(string $service_slug): JsonResponse {
        try {
            $adminRoles = $this->adminRoleRepository->getAdminRolesByServiceSlug($service_slug);
            return ApiResponseClass::sendResponse(AdminRoleListResource::collection($adminRoles));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 404));
        }
    }
}