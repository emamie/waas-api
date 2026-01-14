<?php

namespace App\Http\Controllers\Admin\V1;

use App\Classes\ApiResponseClass;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Validation\Validator;
use App\Http\Resources\Admin\DepartmentResource;
use App\Repositories\Contracts\DepartmentRepositoryInterface;
use Illuminate\Support\Facades\Validator as ValidatorFacade;
use OpenApi\Attributes as OA;
use Exception;

class DepartmentController extends Controller {

    private array $form = [];
    private ?string $department_id = null;
    private bool $is_edit_mode = false;
    private ?string $channel_id = null;

    public function __construct(
        private readonly DepartmentRepositoryInterface $departmentRepository
    ) {
        //
    }

    #[OA\Get(
        path: "/admin/v1/channels/{channel_id}/departments",
        summary: "Get a paginated list of departments",
        description: "Retrieves a paginated list of departments with their details.",
        tags: ["Admin: Channels Departments"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-departments-list",
        parameters: [
            new OA\Parameter(
                name: "channel_id",
                description: "Channel ID",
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
                description: "Search query for filtering departments",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", example: "Department"),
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
                                property: "departments",
                                type: "array",
                                items: new OA\Items(
                                    type: "object",
                                    properties: [
                                        new OA\Property(property: "id", type: "string", example: "uuid"),
                                        new OA\Property(property: "title", type: "string", example: "Department Title"),
                                        new OA\Property(property: "description", type: "string", example: "Department Description"),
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
    public function list(Request $request, string $channel_id): JsonResponse {
        try {
            $this->channel_id = $channel_id;
            $departments = $this->departmentRepository->getAllDepartments($request, $channel_id);
            return ApiResponseClass::sendResponse(DepartmentResource::collection($departments));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Get(
        path: "/admin/v1/channels/{channel_id}/departments/{department_id}",
        summary: "Get details of a single department",
        description: "Retrieves detailed information of a specific department.",
        tags: ["Admin: Channels Departments"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-departments-single",
        parameters: [
            new OA\Parameter(name: "channel_id", in: "path", required: true, schema: new OA\Schema(type: "string"), example: "uuid"),
            new OA\Parameter(name: "department_id", in: "path", required: true, schema: new OA\Schema(type: "string"), example: "uuid"),
        ],
        responses: [
            new OA\Response(response: 200, description: "Success", content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: 'status', type: 'string', example: 'success'),
                    new OA\Property(property: 'data', type: 'object', properties: [
                        new OA\Property(property: "id", type: "string", example: "uuid"),
                        new OA\Property(property: "title", type: "string", example: "Department Title"),
                        new OA\Property(property: "description", type: "string", example: "Department Description"),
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
            new OA\Response(response: 404, description: "Department not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function single(string $channel_id, string $department_id): JsonResponse {
        try {
            $this->channel_id = $channel_id;
            $department = $this->departmentRepository->getOrFailDepartmentById($department_id, $channel_id);
            return ApiResponseClass::sendResponse(new DepartmentResource($department));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 404));
        }
    }

    #[OA\Post(
        path: "/admin/v1/channels/{channel_id}/departments",
        summary: "Create a new department",
        description: "Creates a new department with validation and data processing.",
        tags: ["Admin: Channels Departments"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-departments-create",
        parameters: [
            new OA\Parameter(name: "channel_id", in: "path", required: true, schema: new OA\Schema(type: "string"), example: "uuid"),
            new OA\Parameter(name: "title", in: "query", required: true, schema: new OA\Schema(type: "string"), example: "Department Title"),
            new OA\Parameter(name: "description", in: "query", required: false, schema: new OA\Schema(type: "string"), example: "Department Description"),
        ],
        responses: [
            new OA\Response(response: 200, description: "Department created successfully"),
            new OA\Response(response: 400, description: "Validation error"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function store(Request $request, string $channel_id): JsonResponse {
        try {
            $this->channel_id = $channel_id;
            return $this->create_or_update($request);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Put(
        path: "/admin/v1/channels/{channel_id}/departments/{department_id}",
        summary: "Update an existing department",
        description: "Updates a department's details with validation and data processing.",
        tags: ["Admin: Channels Departments"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-departments-update",
        parameters: [
            new OA\Parameter(name: "channel_id", in: "path", required: true, schema: new OA\Schema(type: "string"), example: "uuid"),
            new OA\Parameter(name: "department_id", in: "path", required: true, schema: new OA\Schema(type: "string"), example: "uuid"),
            new OA\Parameter(name: "title", in: "query", required: true, schema: new OA\Schema(type: "string"), example: "Department Title"),
            new OA\Parameter(name: "description", in: "query", required: false, schema: new OA\Schema(type: "string"), example: "Department Description"),
        ],
        responses: [
            new OA\Response(response: 200, description: "Department updated successfully"),
            new OA\Response(response: 404, description: "Department not found"),
            new OA\Response(response: 400, description: "Validation error"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function update(Request $request, string $channel_id, string $department_id): JsonResponse {
        try {
            $this->is_edit_mode = true;
            $this->channel_id = $channel_id;
            $this->department_id = $department_id;
            return $this->create_or_update($request);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Delete(
        path: "/admin/v1/channels/{channel_id}/departments/{department_id}",
        summary: "Delete a department",
        description: "Deletes a specific department from the system.",
        tags: ["Admin: Channels Departments"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-departments-delete",
        parameters: [
            new OA\Parameter(name: "channel_id", in: "path", required: true, schema: new OA\Schema(type: "string"), example: "uuid"),
            new OA\Parameter(name: "department_id", in: "path", required: true, schema: new OA\Schema(type: "string"), example: "uuid"),
        ],
        responses: [
            new OA\Response(response: 200, description: "Deleted"),
            new OA\Response(response: 404, description: "Department not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function delete(string $channel_id, string $department_id): JsonResponse|Response {
        try {
            $this->channel_id = $channel_id;
            $this->departmentRepository->deleteDepartment($department_id, $channel_id);
            return ApiResponseClass::sendResponse([], '', 200);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 404));
        }
    }

    #[OA\Post(
        path: "/system/v1/get-departments-bulk",
        summary: "Get departments by UUIDs",
        description: "Retrieves multiple departments by their UUIDs.",
        tags: ["System: Bulk"],
        security: [['AdminToken' => []]],
        operationId: "system-v1-departments-bulk",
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
                                property: "departments",
                                type: "array",
                                items: new OA\Items(
                                    type: "object",
                                    properties: [
                                        new OA\Property(property: "id", type: "string", example: "uuid"),
                                        new OA\Property(property: "title", type: "string", example: "Department Title"),
                                        new OA\Property(property: "description", type: "string", example: "Department Description"),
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
                        ])
                    ]
                )
            ),
            new OA\Response(response: 400, description: "Validation error"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function departmentBulk(Request $request): JsonResponse {
        try {
            $request->validate([
                'uuids'   => ['required', 'array', 'min:1'], // Ensure it's an array with at least one item
                'uuids.*' => ['required', 'uuid'], 
            ], [
                'uuids.required' => 'وارد کردن شناسه uuid الزامی است.',
                'uuids.uuid' => 'فرمت شناسه uuid معتبر نیست.'
            ]);

            $uuids = $request->input('uuids'); // Get list of UUIDs

            $departments = $this->departmentRepository->getDepartmentsByUuids($uuids);
            return ApiResponseClass::sendResponse([
                'departments' => DepartmentResource::collection($departments),
            ]);

        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), 400);
        }
    }

    private function create_or_update(Request $request): JsonResponse {
        $this->prepare_form_data($request);
        $validator = $this->validate_request();
        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'messages' => $validator->errors()], 400);
        }
        $department = $this->is_edit_mode
            ? $this->departmentRepository->updateDepartment($this->department_id, $this->form, $this->channel_id)
            : $this->departmentRepository->createDepartment($this->form, $this->channel_id);
        return ApiResponseClass::sendResponse(new DepartmentResource($department));
    }

    private function prepare_form_data(Request $request): void {
        $this->form['title'] = $request->title;
        $this->form['description'] = $request->description;
        $this->form['channel_id'] = $this->channel_id;
    }

    private function validate_request(): Validator {
        return ValidatorFacade::make($this->form, [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'channel_id' => ['required', 'uuid', 'exists:channels,id'],
        ], [
            'channel_id.exists' => 'The selected channel does not exist.',
        ]);
    }
}