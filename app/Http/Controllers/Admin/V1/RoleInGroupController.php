<?php

namespace App\Http\Controllers\Admin\V1;

use App\Classes\ApiResponseClass;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Validation\Validator;
use App\Http\Resources\Admin\RoleInGroupResource;
use App\Repositories\Contracts\RoleInGroupRepositoryInterface;
use Illuminate\Support\Facades\Validator as ValidatorFacade;
use OpenApi\Attributes as OA;
use Exception;

class RoleInGroupController extends Controller {

    private array $form = [];
    private ?int $role_id = null;
    private bool $is_edit_mode = false;

    public function __construct(
        private readonly RoleInGroupRepositoryInterface $roleInGroupRepository
    ) {
        //
    }


    #[OA\Get(
        path: "/admin/v1/users/roles",
        summary: "Get a paginated list of roles",
        description: "Retrieves a paginated list of roles with their details.",
        tags: ["Admin: Users Roles"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-roles-list",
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
                description: "Search query for filtering roles",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", example: "John"),
            ),
            new OA\Parameter(
                name: "is_active",
                description: "Filter roles by status",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "boolean", example: true)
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
                                property: "roles",
                                type: "array",
                                items: new OA\Items(
                                    type: "object",
                                    properties: [
                                        new OA\Property(property: "id", type: "integer", example: 1),
                                        new OA\Property(property: "title", type: "string", example: "Group 1"),
                                        new OA\Property(property: "is_active", type: "boolean", nullable: true, example: true),
                                        new OA\Property(property: "order_index", type: "integer", nullable: true, example: 1),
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
    public function list(Request $request): JsonResponse {
        try{
            $roles = $this->roleInGroupRepository->getAllRoles($request);
            return ApiResponseClass::sendResponse(RoleInGroupResource::collection($roles));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Get(
        path: "/admin/v1/users/roles/{role_id}",
        summary: "Get details of a single role",
        description: "Retrieves detailed information of a specific role.",
        tags: ["Admin: Users Roles"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-roles-single",
        parameters: [
            new OA\Parameter(name: "role_id", in: "path", required: true, schema: new OA\Schema(type: "integer"), example: 1),
        ],
        responses: [
            new OA\Response(response: 200, description: "Success", content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: 'status', type: 'string', example: 'success'),
                    new OA\Property(property: 'data', type: 'object', properties: [
                        new OA\Property(property: "id", type: "integer", example: 1),
                        new OA\Property(property: "title", type: "string", example: "Group 1"),
                        new OA\Property(property: "is_active", type: "boolean", nullable: true, example: true),
                        new OA\Property(property: "order_index", type: "integer", nullable: true, example: 1),
                    ])
                ],
            )),
            new OA\Response(response: 404, description: "Role not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]

    public function single(int $role_id): JsonResponse {
        try {
            $role = $this->roleInGroupRepository->getOrFailRoleById($role_id);
            return ApiResponseClass::sendResponse(new RoleInGroupResource($role));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 404));
        }
    }

    #[OA\Post(
        path: "/admin/v1/users/roles",
        summary: "Create a new role",
        description: "Creates a new role with validation and data processing.",
        tags: ["Admin: Users Roles"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-roles-create",
        parameters: [
            new OA\Parameter(name: "title", in: "query", required: true, schema: new OA\Schema(type: "string", minLength: 2, maxLength: 50), example: "Role 1"),
            new OA\Parameter(name: "is_active", in: "query", required: false, schema: new OA\Schema(type: "boolean"), example: true),
            new OA\Parameter(name: "order_index", in: "query", required: false, schema: new OA\Schema(type: "integer"), example: 1),
        ],        
        responses: [
            new OA\Response(response: 200, description: "Role created successfully"),
            new OA\Response(response: 400, description: "Validation error"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]  

    public function store(Request $request): JsonResponse {
        try {
            return $this->create_or_update($request);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Put(
        path: "/admin/v1/users/roles/{role_id}",
        summary: "Update an existing role",
        description: "Updates a role's details with validation and data processing.",
        tags: ["Admin: Users Roles"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-roles-update",
        parameters: [
            new OA\Parameter(name: "role_id", in: "path", required: true, schema: new OA\Schema(type: "integer"), example: 123),
            new OA\Parameter(name: "title", in: "query", required: true, schema: new OA\Schema(type: "string", minLength: 2, maxLength: 50), example: "Role 1"),
            new OA\Parameter(name: "is_active", in: "query", required: false, schema: new OA\Schema(type: "boolean"), example: true),
            new OA\Parameter(name: "order_index", in: "query", required: false, schema: new OA\Schema(type: "integer"), example: 1),
        ], 
        responses: [
            new OA\Response(response: 200, description: "Role updated successfully"),
            new OA\Response(response: 404, description: "Role not found"),
            new OA\Response(response: 400, description: "Validation error"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]

    public function update(Request $request, int $role_id): JsonResponse {
        try {
            $this->is_edit_mode = true;
            $this->role_id = $role_id;
            return $this->create_or_update($request);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }


    #[OA\Delete(
        path: "/admin/v1/users/roles/{role_id}",
        summary: "Delete a role",
        description: "Deletes a specific role from the system.",
        tags: ["Admin: Users Roles"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-roles-delete",
        parameters: [
            new OA\Parameter(name: "role_id", in: "path", required: true, schema: new OA\Schema(type: "integer"), example: 1),
        ],
        responses: [
            new OA\Response(response: 200, description: "Deleted"),
            new OA\Response(response: 404, description: "Role not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function delete(int $role_id): JsonResponse|Response {
        try {
            $role = $this->roleInGroupRepository->getOrFailRoleById($role_id);

            //Validations:
            if ($role->members()->exists()) {
                throw new Exception('امکان حذف نقش‌هایی که دارای عضو هستند وجود ندارد!', 400);
            }

            $this->roleInGroupRepository->deleteRole($role_id);
            return ApiResponseClass::sendResponse([], '', 200);
        }catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 404));
        }
    }

    //================================

    private function create_or_update(Request $request): JsonResponse {
        $this->prepare_form_data($request);
        $validator = $this->validate_request();
        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'messages' => $validator->errors()], 400);
        }
        $role = $this->is_edit_mode
            ? $this->roleInGroupRepository->updateRole($this->role_id, $this->form)
            : $this->roleInGroupRepository->createRole($this->form);
            return ApiResponseClass::sendResponse(new RoleInGroupResource($role));
    }

    private function prepare_form_data(Request $request): void {

        $this->form['title'] = to_fa_letter($request->title);
        $this->form['is_active'] = filter_var($request->is_active, FILTER_VALIDATE_BOOLEAN);
        $this->form['order_index'] = (int)$request->order_index;

    }

    private function validate_request(): Validator {

        return ValidatorFacade::make($this->form, [
            'title' => ['required', 'min:2', 'max:100', 'unique:App\Models\RoleInGroup,title,' . $this->role_id,],
            'is_active' => ['required', 'boolean'],
            'order_index' => ['nullable', 'int'],
        ], [
            'title.unique' => 'قبلا نقش دیگری با این عنوان به ثبت رسیده است.',
            'is_active.required' => 'وضعیت تعیین نشده است.',
            'is_active.boolean' => 'وضعیت تعیین شده معتبر نمی‌باشد.',
            'order_index.int' => 'شماره ترتیب تعیین شده معتبر نمی‌باشد.',
        ]);

    }

}
