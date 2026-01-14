<?php

namespace Hafez\Waas\Http\Controllers\Admin\V1;

use Hafez\Waas\Http\Controllers\Controller;
use Hafez\Waas\Classes\ApiResponseClass;
use Hafez\Waas\Repositories\Contracts\ServerRepositoryInterface;
use Hafez\Waas\Http\Resources\ServerResource;
use Hafez\Waas\Enums\ServerStatusEnum;
use Hafez\Waas\Enums\DatacenterEnum;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use OpenApi\Attributes as OA;
use Exception;

#[OA\Schema(
    schema: "Server",
    type: "object",
    properties: [
        new OA\Property(property: "id", type: "string", format: "uuid", example: "f47ac10b-58cc-4372-a567-0e02b2c3d479"),
        new OA\Property(property: "title", type: "string", nullable: true, example: "سرور اصلی"),
        new OA\Property(property: "description", type: "string", nullable: true),
        new OA\Property(property: "server_name", type: "string", example: "server-01"),
        new OA\Property(property: "ip_address", type: "string", example: "192.168.1.100"),
        new OA\Property(property: "datacenter", type: "integer", example: 1),
        new OA\Property(property: "datacenter_title", type: "string", example: "تهران 1"),
        new OA\Property(property: "connection_key", type: "string", nullable: true),
        new OA\Property(property: "upload_file", type: "string", nullable: true),
        new OA\Property(property: "status", type: "integer", example: 1),
        new OA\Property(property: "status_title", type: "string", example: "فعال"),
        new OA\Property(property: "created_at", type: "string", format: "date-time"),
        new OA\Property(property: "updated_at", type: "string", format: "date-time"),
    ]
)]
class ServerController extends Controller
{
    private array $form = [];
    private ?string $server_id = null;
    private bool $is_edit_mode = false;

    public function __construct(
        private readonly ServerRepositoryInterface $serverRepository
    ) {
        //
    }

    #[OA\Get(
        path: "/api/waas/admin/v1/servers",
        summary: "Get a paginated list of servers",
        description: "Retrieves a paginated list of servers with their details. Supports text search and filtering by datacenter and status.",
        tags: ["WAAS Admin: Servers"],
        security: [['AdminToken' => []]],
        operationId: "waas-admin-v1-servers-list",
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
                description: "Text search query for filtering servers. Searches in: title, server_name, ip_address, description",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", example: "server-01"),
            ),
            new OA\Parameter(
                name: "datacenter",
                description: "Filter by datacenter. 1: Tehran1, 2: Tehran2, 3: Isfahan, 4: Mashhad, 5: Shiraz, 99: Other",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "integer", enum: [1, 2, 3, 4, 5, 99], example: 1),
            ),
            new OA\Parameter(
                name: "status",
                description: "Filter by server status. 1: Active (فعال), 2: InActive (غیرفعال)",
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
                                property: "servers",
                                type: "array",
                                items: new OA\Items(ref: "#/components/schemas/Server")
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
            $servers = $this->serverRepository->getAllServers($request);
            return ApiResponseClass::sendResponse([
                'servers' => ServerResource::collection($servers->items()),
                'pagination' => [
                    'current_page' => $servers->currentPage(),
                    'per_page' => $servers->perPage(),
                    'total' => $servers->total(),
                    'last_page' => $servers->lastPage(),
                ],
            ]);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Get(
        path: "/api/waas/admin/v1/servers/{server_id}",
        summary: "Get details of a single server",
        description: "Retrieves detailed information of a specific server.",
        tags: ["WAAS Admin: Servers"],
        security: [['AdminToken' => []]],
        operationId: "waas-admin-v1-servers-single",
        parameters: [
            new OA\Parameter(name: "server_id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid"), example: "f47ac10b-58cc-4372-a567-0e02b2c3d479"),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Success",
                content: new OA\JsonContent(
                    type: "object",
                    properties: [
                        new OA\Property(property: 'status', type: 'string', example: 'success'),
                        new OA\Property(property: 'data', ref: "#/components/schemas/Server"),
                    ],
                )
            ),
            new OA\Response(response: 404, description: "Server not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function single(string $server_id): JsonResponse
    {
        try {
            $server = $this->serverRepository->getOrFailServerById($server_id);
            return ApiResponseClass::sendResponse(new ServerResource($server));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 404));
        }
    }

    #[OA\Post(
        path: "/api/waas/admin/v1/servers",
        summary: "Create a new server",
        description: "Creates a new server with validation and data processing.",
        tags: ["WAAS Admin: Servers"],
        security: [['AdminToken' => []]],
        operationId: "waas-admin-v1-servers-create",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                required: ["server_name", "ip_address", "datacenter"],
                properties: [
                    new OA\Property(property: "title", type: "string", nullable: true),
                    new OA\Property(property: "description", type: "string", nullable: true),
                    new OA\Property(property: "server_name", type: "string", example: "server-01", description: "نام سرور (required)"),
                    new OA\Property(property: "ip_address", type: "string", example: "192.168.1.100", description: "آی پی (required)"),
                    new OA\Property(property: "datacenter", type: "integer", example: 1, description: "دیتاسنتر (required)"),
                    new OA\Property(property: "connection_key", type: "string", nullable: true),
                    new OA\Property(property: "upload_file", type: "string", nullable: true),
                    new OA\Property(property: "status", type: "integer", example: 1, nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Server created successfully"),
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
        path: "/api/waas/admin/v1/servers/{server_id}",
        summary: "Update an existing server",
        description: "Updates a server's details with validation and data processing.",
        tags: ["WAAS Admin: Servers"],
        security: [['AdminToken' => []]],
        operationId: "waas-admin-v1-servers-update",
        parameters: [
            new OA\Parameter(name: "server_id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid"), example: "f47ac10b-58cc-4372-a567-0e02b2c3d479"),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "title", type: "string", nullable: true),
                    new OA\Property(property: "description", type: "string", nullable: true),
                    new OA\Property(property: "server_name", type: "string", nullable: true),
                    new OA\Property(property: "ip_address", type: "string", nullable: true),
                    new OA\Property(property: "datacenter", type: "integer", nullable: true),
                    new OA\Property(property: "connection_key", type: "string", nullable: true),
                    new OA\Property(property: "upload_file", type: "string", nullable: true),
                    new OA\Property(property: "status", type: "integer", example: 1, nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Server updated successfully"),
            new OA\Response(response: 404, description: "Server not found"),
            new OA\Response(response: 400, description: "Validation error"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function update(Request $request, string $server_id): JsonResponse
    {
        try {
            $this->is_edit_mode = true;
            $this->server_id = $server_id;
            return $this->create_or_update($request);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Delete(
        path: "/api/waas/admin/v1/servers/{server_id}",
        summary: "Delete a server",
        description: "Deletes a specific server from the system.",
        tags: ["WAAS Admin: Servers"],
        security: [['AdminToken' => []]],
        operationId: "waas-admin-v1-servers-delete",
        parameters: [
            new OA\Parameter(name: "server_id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid"), example: "f47ac10b-58cc-4372-a567-0e02b2c3d479"),
        ],
        responses: [
            new OA\Response(response: 200, description: "Deleted"),
            new OA\Response(response: 404, description: "Server not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function delete(string $server_id): JsonResponse
    {
        try {
            $this->serverRepository->deleteServer($server_id);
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
            $errors = [];
            foreach ($validator->errors()->all() as $error) {
                $errors[] = $error;
            }
            return ApiResponseClass::sendError('خطا در اعتبارسنجی داده‌ها', 422, $errors);
        }
        $server = $this->is_edit_mode
            ? $this->serverRepository->updateServer($this->server_id, $this->form)
            : $this->serverRepository->createServer($this->form);
        return ApiResponseClass::sendResponse(new ServerResource($server));
    }

    private function prepare_form_data(Request $request): void
    {
        $this->form['title'] = $request->title;
        $this->form['description'] = $request->description;
        $this->form['server_name'] = $request->server_name;
        $this->form['ip_address'] = $request->ip_address;
        $this->form['datacenter'] = $request->datacenter;
        $this->form['connection_key'] = $request->connection_key;
        $this->form['upload_file'] = $request->upload_file;
        $this->form['status'] = $request->status ?? ServerStatusEnum::Active->value;
    }

    private function validate_request(): \Illuminate\Validation\Validator
    {
        $rules = [
            'title' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'server_name' => [$this->is_edit_mode ? 'nullable' : 'required', 'string', 'max:255'],
            'ip_address' => [$this->is_edit_mode ? 'nullable' : 'required', 'ip'],
            'datacenter' => [$this->is_edit_mode ? 'nullable' : 'required', 'integer', 'in:1,2,3,4,5,99'],
            'connection_key' => ['nullable', 'string'],
            'upload_file' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'integer', 'in:1,2'],
        ];

        return Validator::make($this->form, $rules);
    }
}
