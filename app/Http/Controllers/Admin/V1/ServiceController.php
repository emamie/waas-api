<?php

namespace App\Http\Controllers\Admin\V1;

use App\Classes\ApiResponseClass;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Validation\Validator;
use App\Http\Resources\Admin\ServiceResource;
use App\Repositories\Contracts\ServiceRepositoryInterface;
use Illuminate\Support\Facades\Validator as ValidatorFacade;
use OpenApi\Attributes as OA;
use Exception;

class ServiceController extends Controller {

    private array $form = [];
    private ?string $service_id = null;
    private bool $is_edit_mode = false;

    public function __construct(
        private readonly ServiceRepositoryInterface $serviceRepository
    ) {
        //
    }

    #[OA\Get(
        path: "/admin/v1/services",
        summary: "Get a paginated list of services",
        description: "Retrieves a paginated list of services with their details.",
        tags: ["Admin: Services"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-services-list",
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
                description: "Search query for filtering services",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", example: "Service"),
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
                                property: "services",
                                type: "array",
                                items: new OA\Items(
                                    type: "object",
                                    properties: [
                                        new OA\Property(property: "id", type: "string", example: "uuid"),
                                        new OA\Property(property: "title", type: "string", example: "Service Title"),
                                        new OA\Property(property: "slug", type: "string", example: "service-title"),
                                        new OA\Property(property: "description", type: "string", example: "Service Description"),
                                        new OA\Property(property: "image", type: "string", example: "image_url"),
                                        new OA\Property(property: "permission_url", type: "string", example: "permission_url"),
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
                                        )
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
            $services = $this->serviceRepository->getAllServices($request);
            return ApiResponseClass::sendResponse(ServiceResource::collection($services));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Get(
        path: "/admin/v1/services/{service_id}",
        summary: "Get details of a single service",
        description: "Retrieves detailed information of a specific service.",
        tags: ["Admin: Services"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-services-single",
        parameters: [
            new OA\Parameter(name: "service_id", in: "path", required: true, schema: new OA\Schema(type: "string"), example: "uuid"),
        ],
        responses: [
            new OA\Response(response: 200, description: "Success", content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: 'status', type: 'string', example: 'success'),
                    new OA\Property(property: 'data', type: 'object', properties: [
                        new OA\Property(property: "id", type: "string", example: "uuid"),
                        new OA\Property(property: "title", type: "string", example: "Service Title"),
                        new OA\Property(property: "slug", type: "string", example: "service-title"),
                        new OA\Property(property: "description", type: "string", example: "Service Description"),
                        new OA\Property(property: "image", type: "string", example: "image_url"),
                        new OA\Property(property: "permission_url", type: "string", example: "permission_url"),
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
                        )
                    ])
                ]
            )),
            new OA\Response(response: 404, description: "Service not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500")
        ]        
    )]
    public function single(string $service_id): JsonResponse {
        try {
            $service = $this->serviceRepository->getOrFailServiceById($service_id);
            return ApiResponseClass::sendResponse(new ServiceResource($service));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 404));
        }
    }

    #[OA\Post(
        path: "/admin/v1/services",
        summary: "Create a new service",
        description: "Creates a new service with validation and data processing.",
        tags: ["Admin: Services"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-services-create",
        parameters: [
            new OA\Parameter(name: "title", in: "query", required: true, schema: new OA\Schema(type: "string"), example: "Service Title"),
            new OA\Parameter(name: "slug", in: "query", required: true, schema: new OA\Schema(type: "string"), example: "service-title"),
            new OA\Parameter(name: "description", in: "query", required: false, schema: new OA\Schema(type: "string"), example: "Service Description"),
            new OA\Parameter(name: "image", in: "query", required: false, schema: new OA\Schema(type: "string"), example: "image_url"),
            new OA\Parameter(name: "permission_url", in: "query", required: false, schema: new OA\Schema(type: "string"), example: "permission_url"),
            new OA\Parameter(name: "permissions", in: "query", required: false, description: "A JSON object mapping permission keys to titles.",
                schema: new OA\Schema(
                    type: "string",
                    example: "{\"perm1\": \"Perm1 Title\", \"perm2\": \"Perm2 Title\"}"
                )
            ),
        ],
        responses: [
            new OA\Response(response: 200, description: "Service created successfully"),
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
        path: "/admin/v1/services/{service_id}",
        summary: "Update an existing service",
        description: "Updates a service's details with validation and data processing.",
        tags: ["Admin: Services"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-services-update",
        parameters: [
            new OA\Parameter(name: "service_id", in: "path", required: true, schema: new OA\Schema(type: "string"), example: "uuid"),
            new OA\Parameter(name: "title", in: "query", required: true, schema: new OA\Schema(type: "string"), example: "Service Title"),
            new OA\Parameter(name: "slug", in: "query", required: true, schema: new OA\Schema(type: "string"), example: "service-title"),
            new OA\Parameter(name: "description", in: "query", required: false, schema: new OA\Schema(type: "string"), example: "Service Description"),
            new OA\Parameter(name: "image", in: "query", required: false, schema: new OA\Schema(type: "string"), example: "image_url"),
            new OA\Parameter(name: "permission_url", in: "query", required: false, schema: new OA\Schema(type: "string"), example: "permission_url"),
            new OA\Parameter(name: "permissions", in: "query", required: false, description: "A JSON object mapping permission keys to titles.",
                schema: new OA\Schema(
                    type: "string",
                    example: "{\"perm1\": \"Perm1 Title\", \"perm2\": \"Perm2 Title\"}"
                )
            ),
        ],
        responses: [
            new OA\Response(response: 200, description: "Service updated successfully"),
            new OA\Response(response: 404, description: "Service not found"),
            new OA\Response(response: 400, description: "Validation error"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function update(Request $request, string $service_id): JsonResponse {
        try {
            $this->is_edit_mode = true;
            $this->service_id = $service_id;
            return $this->create_or_update($request);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Delete(
        path: "/admin/v1/services/{service_id}",
        summary: "Delete a service",
        description: "Deletes a specific service from the system.",
        tags: ["Admin: Services"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-services-delete",
        parameters: [
            new OA\Parameter(name: "service_id", in: "path", required: true, schema: new OA\Schema(type: "string"), example: "uuid"),
        ],
        responses: [
            new OA\Response(response: 200, description: "Deleted"),
            new OA\Response(response: 404, description: "Service not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function delete(string $service_id): JsonResponse|Response {
        try {
            $this->serviceRepository->deleteService($service_id);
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
        $service = $this->is_edit_mode
            ? $this->serviceRepository->updateService($this->service_id, $this->form)
            : $this->serviceRepository->createService($this->form);
        return ApiResponseClass::sendResponse(new ServiceResource($service));
    }

    private function prepare_form_data(Request $request): void {
        $this->form['title'] = $request->title;
        $this->form['slug'] = $request->slug;
        $this->form['description'] = $request->description;
        $this->form['image'] = $request->image;
        $this->form['permission_url'] = $request->permission_url;
        $this->form['permissions'] = json_decode($request->permissions, true);
    }

    private function validate_request(): Validator {
        return ValidatorFacade::make($this->form, [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9_]+$/', 'unique:services,slug,' . $this->service_id],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'string', 'max:255'],
            'permission_url' => ['nullable', 'string', 'max:500'],
            'permissions' => ['nullable', 'array'],
        ], [
            'slug.unique' => 'Slug already exists.',
            'slug.regex' => 'Slug can only contain lowercase letters (a-z), numbers (0-9), and underscores (_).',
        ]);
    }
}