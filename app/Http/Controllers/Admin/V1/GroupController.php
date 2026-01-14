<?php

namespace App\Http\Controllers\Admin\V1;

use App\Classes\ApiResponseClass;
use App\Enums\GroupTypeEnum;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\GroupResource;
use App\Http\Resources\Admin\GroupResourceDetailed;
use App\Repositories\Contracts\GroupRepositoryInterface;
use OpenApi\Attributes as OA;
use Exception;

class GroupController extends Controller {

    public function __construct(
        private readonly GroupRepositoryInterface $groupRepository,
    ) {}


    #[OA\Get(
        path: "/admin/v1/groups",
        summary: "Get a paginated list of groups",
        description: "Retrieves a paginated list of groups with their details.",
        tags: ["Admin: Users Groups"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-groups-list",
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
                description: "Search query for filtering groups",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", example: "John"),
            ),
            new OA\Parameter(
                name: "status",
                description: "Filter groups by status",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", enum: ["active", "inactive", "pending", "suspended"]), example: "active",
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
                                property: "groups",
                                type: "array",
                                items: new OA\Items(
                                    type: "object",
                                    properties: [
                                        new OA\Property(property: "id", type: "integer", example: 1),
                                        new OA\Property(property: "title", type: "string", example: "Group 1"),
                                        new OA\Property(property: "type", type: "string", nullable: true, example: 'family'),
                                        new OA\Property(property: "status", type: "string", nullable: true, example: 'active'),
                                        new OA\Property(property: "created_at", type: "string", format: "date-time", example: "2025-02-10T11:57:32.000000Z"),
                                        new OA\Property(property: "updated_at", type: "string", format: "date-time", example: "2025-02-10T11:57:32.000000Z"),
                                        new OA\Property(
                                            property: 'owner',
                                            type: 'object',
                                            properties: [
                                                new OA\Property(property: "uuid", type: "uuid", example: '9e2dac06-c128-45a6-bb9f-96089f33f85b'),
                                                new OA\Property(property: "noor_id", type: "integer", example: 98765),
                                                new OA\Property(property: "firstname", type: "string", example: "Mahdi"),
                                                new OA\Property(property: "lastname", type: "string", example: "Hosseini"),
                                                new OA\Property(property: "mobile", type: "string", example: "09123456789"),
                                            ]
                                        ),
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
            $groups = $this->groupRepository->getAllGroupsPaginated($request);
            return ApiResponseClass::sendResponse([
                'groups' => GroupResource::collection($groups),
                ...get_pagination_info($groups),
            ]);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Get(
        path: "/admin/v1/groups/{group_id}",
        summary: "Get details of a single group",
        description: "Retrieves detailed information of a specific group.",
        tags: ["Admin: Users Groups"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-groups-single",
        parameters: [
            new OA\Parameter(name: "group_id", in: "path", required: true, schema: new OA\Schema(type: "integer"), example: 1),
        ],
        responses: [
            new OA\Response(response: 200, description: "Success", content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: 'status', type: 'string', example: 'success'),
                    new OA\Property(property: 'data', type: 'object', properties: [
                        new OA\Property(property: "id", type: "integer", example: 1),
                        new OA\Property(property: "title", type: "string", example: "Group 1"),
                        new OA\Property(property: "type", type: "string", nullable: true, example: 'family'),
                        new OA\Property(property: "status", type: "string", nullable: true, example: 'active'),
                        new OA\Property(property: "created_at", type: "string", format: "date-time", example: "2025-02-10T11:57:32.000000Z"),
                        new OA\Property(property: "updated_at", type: "string", format: "date-time", example: "2025-02-10T11:57:32.000000Z"),
                        new OA\Property(
                            property: 'owner',
                            type: 'object',
                            properties: [
                                new OA\Property(property: "uuid", type: "uuid", example: '9e2dac06-c128-45a6-bb9f-96089f33f85b'),
                                new OA\Property(property: "noor_id", type: "integer", example: 98765),
                                new OA\Property(property: "firstname", type: "string", example: "Mahdi"),
                                new OA\Property(property: "lastname", type: "string", example: "Hosseini"),
                                new OA\Property(property: "mobile", type: "string", example: "09123456789"),
                            ]
                        ),
                    ])
                ],
            )),
            new OA\Response(response: 404, description: "Group not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]

    public function single(int $group_id): JsonResponse {
        try {
            $group = $this->groupRepository->getOrFailGroupById($group_id);
            return ApiResponseClass::sendResponse(new GroupResourceDetailed($group));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 404));
        }
    }

    public function types_list(): JsonResponse {
        $types = collect(GroupTypeEnum::getInstances())->map(fn($type) => [
            'value' => $type->value,
            'key' => $type->key,
            'title_fa' => $type->title_fa,
        ])->values();
        return ApiResponseClass::sendResponse($types);
    }

}
