<?php

namespace App\Http\Controllers\Admin\V1;

use App\Classes\ApiResponseClass;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Validation\Validator;
use App\Http\Resources\Admin\ServiceSuperAdminResource;
use App\Repositories\Contracts\ServiceSuperAdminRepositoryInterface;
use Illuminate\Support\Facades\Validator as ValidatorFacade;
use OpenApi\Attributes as OA;
use Exception;

class ServiceSuperAdminController extends Controller {

    private array $form = [];
    private ?string $super_admin_id = null;
    private bool $is_edit_mode = false;

    public function __construct(
        private readonly ServiceSuperAdminRepositoryInterface $serviceSuperAdminRepository
    ) {
        //
    }

    #[OA\Get(
        path: "/admin/v1/admins/super-admins",
        summary: "Get a paginated list of service super admins",
        description: "Retrieves a paginated list of service super admins with their details.",
        tags: ["Admin: Admins Super Admins"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-admins-super-admins-list",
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
                description: "Search query for filtering service super admins",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", example: "Service Super Admin"),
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
                                property: "service_super_admins",
                                type: "array",
                                items: new OA\Items(
                                    type: "object",
                                    properties: [
                                        new OA\Property(property: "id", type: "string", example: "uuid"),
                                        new OA\Property(property: "description", type: "string", example: "Service Super Admin Description"),
                                        new OA\Property(property: "admin", type: "object", properties: [
                                            new OA\Property(property: "id", type: "string", example: "uuid"),
                                            new OA\Property(property: "username", type: "string", example: "admin_username"),
                                            new OA\Property(property: "firstname", type: "string", example: "Admin Firstname"),
                                            new OA\Property(property: "lastname", type: "string", example: "Admin Lastname"),
                                        ]),
                                        new OA\Property(property: "service", type: "object", properties: [
                                            new OA\Property(property: "id", type: "string", example: "uuid"),
                                            new OA\Property(property: "title", type: "string", example: "Service Title"),
                                            new OA\Property(property: "slug", type: "string", example: "service-title"),
                                            new OA\Property(property: "description", type: "string", example: "Service Description"),
                                            new OA\Property(property: "image", type: "string", example: "image_url"),
                                        ]),
                                        new OA\Property(property: "channel", type: "object", properties: [
                                            new OA\Property(property: "id", type: "string", example: "uuid"),
                                            new OA\Property(property: "title", type: "string", example: "Channel Title"),
                                            new OA\Property(property: "slug", type: "string", example: "channel-title"),
                                            new OA\Property(property: "description", type: "string", example: "Channel Description"),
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
    public function list(Request $request): JsonResponse {
        try {
            $serviceSuperAdmins = $this->serviceSuperAdminRepository->getAllServiceSuperAdmins($request);
            return ApiResponseClass::sendResponse(ServiceSuperAdminResource::collection($serviceSuperAdmins));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Get(
        path: "/admin/v1/admins/super-admins/{super_admin_id}",
        summary: "Get details of a single service super admin",
        description: "Retrieves detailed information of a specific service super admin.",
        tags: ["Admin: Admins Super Admins"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-admins-super-admins-single",
        parameters: [
            new OA\Parameter(name: "super_admin_id", in: "path", required: true, schema: new OA\Schema(type: "string"), example: "uuid"),
        ],
        responses: [
            new OA\Response(response: 200, description: "Success", content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: 'status', type: 'string', example: 'success'),
                    new OA\Property(property: 'data', type: 'object', properties: [
                        new OA\Property(property: "id", type: "string", example: "uuid"),
                        new OA\Property(property: "description", type: "string", example: "Service Super Admin Description"),
                        new OA\Property(property: "admin", type: "object", properties: [
                            new OA\Property(property: "id", type: "string", example: "uuid"),
                            new OA\Property(property: "username", type: "string", example: "admin_username"),
                            new OA\Property(property: "firstname", type: "string", example: "Admin Firstname"),
                            new OA\Property(property: "lastname", type: "string", example: "Admin Lastname"),
                        ]),
                        new OA\Property(property: "service", type: "object", properties: [
                            new OA\Property(property: "id", type: "string", example: "uuid"),
                            new OA\Property(property: "title", type: "string", example: "Service Title"),
                            new OA\Property(property: "slug", type: "string", example: "service-title"),
                            new OA\Property(property: "description", type: "string", example: "Service Description"),
                            new OA\Property(property: "image", type: "string", example: "image_url"),
                        ]),
                        new OA\Property(property: "channel", type: "object", properties: [
                            new OA\Property(property: "id", type: "string", example: "uuid"),
                            new OA\Property(property: "title", type: "string", example: "Channel Title"),
                            new OA\Property(property: "slug", type: "string", example: "channel-title"),
                            new OA\Property(property: "description", type: "string", example: "Channel Description"),
                            new OA\Property(property: "image", type: "string", example: "image_url"),
                        ]),
                    ])
                ],
            )),
            new OA\Response(response: 404, description: "Service Super Admin not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function single(string $super_admin_id): JsonResponse {
        try {
            $serviceSuperAdmin = $this->serviceSuperAdminRepository->getOrFailServiceSuperAdminById($super_admin_id);
            return ApiResponseClass::sendResponse(new ServiceSuperAdminResource($serviceSuperAdmin));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 404));
        }
    }

    #[OA\Post(
        path: "/admin/v1/admins/super-admins",
        summary: "Create a new service super admin",
        description: "Creates a new service super admin with validation and data processing.",
        tags: ["Admin: Admins Super Admins"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-admins-super-admins-create",
        parameters: [
            new OA\Parameter(name: "description", in: "query", required: false, schema: new OA\Schema(type: "string"), example: "Service Super Admin Description"),
            new OA\Parameter(name: "admin_id", in: "query", required: true, schema: new OA\Schema(type: "string"), example: "uuid"),
            new OA\Parameter(name: "service_id", in: "query", required: true, schema: new OA\Schema(type: "string"), example: "uuid"),
            new OA\Parameter(name: "channel_id", in: "query", required: true, schema: new OA\Schema(type: "string"), example: "uuid"),
        ],
        responses: [
            new OA\Response(response: 200, description: "Service Super Admin created successfully"),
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
        path: "/admin/v1/admins/super-admins/{super_admin_id}",
        summary: "Update an existing service super admin",
        description: "Updates a service super admin's details with validation and data processing.",
        tags: ["Admin: Admins Super Admins"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-admins-super-admins-update",
        parameters: [
            new OA\Parameter(name: "super_admin_id", in: "path", required: true, schema: new OA\Schema(type: "string"), example: "uuid"),
            new OA\Parameter(name: "description", in: "query", required: false, schema: new OA\Schema(type: "string"), example: "Service Super Admin Description"),
            new OA\Parameter(name: "admin_id", in: "query", required: true, schema: new OA\Schema(type: "string"), example: "uuid"),
            new OA\Parameter(name: "service_id", in: "query", required: true, schema: new OA\Schema(type: "string"), example: "uuid"),
            new OA\Parameter(name: "channel_id", in: "query", required: true, schema: new OA\Schema(type: "string"), example: "uuid"),
        ],
        responses: [
            new OA\Response(response: 200, description: "Service Super Admin updated successfully"),
            new OA\Response(response: 404, description: "Service Super Admin not found"),
            new OA\Response(response: 400, description: "Validation error"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function update(Request $request, string $super_admin_id): JsonResponse {
        try {
            $this->is_edit_mode = true;
            $this->super_admin_id = $super_admin_id;
            return $this->create_or_update($request);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Delete(
        path: "/admin/v1/admins/super-admins/{super_admin_id}",
        summary: "Delete a service super admin",
        description: "Deletes a specific service super admin from the system.",
        tags: ["Admin: Admins Super Admins"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-admins-super-admins-delete",
        parameters: [
            new OA\Parameter(name: "super_admin_id", in: "path", required: true, schema: new OA\Schema(type: "string"), example: "uuid"),
        ],
        responses: [
            new OA\Response(response: 200, description: "Deleted"),
            new OA\Response(response: 404, description: "Service Super Admin not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function delete(string $super_admin_id): JsonResponse|Response {
        try {
            $this->serviceSuperAdminRepository->deleteServiceSuperAdmin($super_admin_id);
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
        $serviceSuperAdmin = $this->is_edit_mode
            ? $this->serviceSuperAdminRepository->updateServiceSuperAdmin($this->super_admin_id, $this->form)
            : $this->serviceSuperAdminRepository->createServiceSuperAdmin($this->form);
        return ApiResponseClass::sendResponse(new ServiceSuperAdminResource($serviceSuperAdmin));
    }

    private function prepare_form_data(Request $request): void {
        $this->form['description'] = $request->description;
        $this->form['admin_id'] = $request->admin_id;
        $this->form['service_id'] = $request->service_id;
        $this->form['channel_id'] = $request->channel_id;
    }

    private function validate_request(): Validator {
        return ValidatorFacade::make($this->form, [
            'description' => ['nullable', 'string'],
            'admin_id' => ['required', 'uuid', 'exists:users,id'],
            'service_id' => ['required', 'uuid', 'exists:services,id'],
            'channel_id' => ['required', 'uuid', 'exists:channels,id'],
        ], [
            'admin_id.exists' => 'The selected admin does not exist.',
            'service_id.exists' => 'The selected service does not exist.',
            'channel_id.exists' => 'The selected channel does not exist.',
        ]);
    }
}