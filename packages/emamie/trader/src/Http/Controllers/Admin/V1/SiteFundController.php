<?php

namespace Emamie\Trader\Http\Controllers\Admin\V1;

use Emamie\Trader\Classes\ApiResponseClass;
use Emamie\Trader\Http\Controllers\Controller;
use Emamie\Trader\Http\Resources\SiteFundResource;
use Emamie\Trader\Http\Requests\StoreSiteFundRequest;
use Emamie\Trader\Http\Requests\UpdateSiteFundRequest;
use Emamie\Trader\Http\Requests\ReorderSiteFundRequest;
use Emamie\Trader\Services\Contracts\SiteFundServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;
use Exception;

#[OA\Schema(
    schema: "SiteFund",
    type: "object",
    description: "Site Fund information",
    properties: [
        new OA\Property(property: "id", type: "string", format: "uuid", example: "550e8400-e29b-41d4-a716-446655440000"),
        new OA\Property(property: "uuid", type: "string", format: "uuid", example: "550e8400-e29b-41d4-a716-446655440000"),
        new OA\Property(property: "site_id", type: "string", format: "uuid", example: "550e8400-e29b-41d4-a716-446655440000"),
        new OA\Property(property: "etf_id", type: "integer", example: 2),
        new OA\Property(property: "title", type: "string", example: "گنجینه تتر"),
        new OA\Property(property: "type", type: "string", example: "Tether"),
        new OA\Property(property: "type_id", type: "integer", example: 1),
        new OA\Property(property: "type_title_fa", type: "string", example: "تتر"),
        new OA\Property(property: "status", type: "string", example: "Active"),
        new OA\Property(property: "status_id", type: "integer", example: 1),
        new OA\Property(property: "status_title_fa", type: "string", example: "فعال"),
        new OA\Property(property: "display_order", type: "integer", example: 1),
        new OA\Property(property: "created_at", type: "string", format: "date-time"),
        new OA\Property(property: "updated_at", type: "string", format: "date-time"),
    ]
)]
class SiteFundController extends Controller
{
    public function __construct(
        private readonly SiteFundServiceInterface $siteFundService
    ) {
    }

    #[OA\Get(
        path: "/api/v1/admin/site-funds",
        summary: "Get a paginated list of site funds",
        description: "Retrieves a paginated list of site funds for the authenticated admin's site.",
        tags: ["Admin: Site Funds"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-site-funds-list",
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
                name: "status",
                description: "Filter by fund status (1=Active, 2=Inactive, 3=ComingSoon)",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "integer", example: 1),
            ),
            new OA\Parameter(
                name: "type",
                description: "Filter by fund type (1=Tether, 2=Gold, 3=Bitcoin)",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "integer", example: 1),
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Success",
                content: new OA\JsonContent(
                    type: "object",
                    properties: [
                        new OA\Property(property: "status", type: "string", example: "success"),
                        new OA\Property(property: "code", type: "integer", example: 200),
                        new OA\Property(property: "message", type: "string", example: ""),
                        new OA\Property(
                            property: "data",
                            type: "object",
                            properties: [
                                new OA\Property(
                                    property: "data",
                                    type: "array",
                                    items: new OA\Items(ref: "#/components/schemas/SiteFund")
                                ),
                                new OA\Property(
                                    property: "pagination",
                                    type: "object",
                                    properties: [
                                        new OA\Property(property: "current_page", type: "integer", example: 1),
                                        new OA\Property(property: "per_page", type: "integer", example: 10),
                                        new OA\Property(property: "total", type: "integer", example: 4),
                                        new OA\Property(property: "last_page", type: "integer", example: 1),
                                    ]
                                ),
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function list(Request $request): JsonResponse
    {
        try {
            // Automatically filter by site_id from middleware
            $siteId = $request->attributes->get('trader_site_id');
            if ($siteId) {
                $request->merge(['site_id' => $siteId]);
            }

            $result = $this->siteFundService->getAllSiteFunds($request);

            return ApiResponseClass::sendResponse($result, '');
        } catch (Exception $e) {
            return ApiResponseClass::sendError($e->getMessage(), 500);
        }
    }

    #[OA\Get(
        path: "/api/v1/admin/site-funds/{id}",
        summary: "Get a specific site fund",
        description: "Retrieves details of a specific site fund by ID.",
        tags: ["Admin: Site Funds"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-site-funds-single",
        parameters: [
            new OA\Parameter(
                name: "id",
                description: "Site Fund UUID",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "string", format: "uuid"),
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Success",
                content: new OA\JsonContent(
                    type: "object",
                    properties: [
                        new OA\Property(property: "status", type: "string", example: "success"),
                        new OA\Property(property: "code", type: "integer", example: 200),
                        new OA\Property(property: "message", type: "string", example: ""),
                        new OA\Property(property: "data", ref: "#/components/schemas/SiteFund"),
                    ]
                )
            ),
            new OA\Response(response: 404, description: "Site fund not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function single(string $id): JsonResponse
    {
        try {
            $siteFund = $this->siteFundService->getSiteFundById($id);

            // Verify ownership - check if site fund belongs to admin's site
            $siteId = request()->attributes->get('trader_site_id');
            if ($siteFund->site_id !== $siteId) {
                return ApiResponseClass::sendError('دسترسی غیرمجاز', 403);
            }

            return ApiResponseClass::sendResponse(
                new SiteFundResource($siteFund),
                ''
            );
        } catch (Exception $e) {
            return ApiResponseClass::sendError($e->getMessage(), 500);
        }
    }

    #[OA\Post(
        path: "/api/v1/admin/site-funds",
        summary: "Create a new site fund",
        description: "Creates a new site fund for the authenticated admin's site. Maximum 4 funds per site.",
        tags: ["Admin: Site Funds"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-site-funds-store",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["etf_id"],
                properties: [
                    new OA\Property(property: "etf_id", type: "integer", example: 14, description: "ETF ID from API (required)"),
                    new OA\Property(property: "title", type: "string", example: "گنجینه BAF", description: "Fund title (optional, defaults to 'گنجینه {ETF name}' from API)"),
                    new OA\Property(property: "type", type: "integer", example: 3, description: "Fund type (optional, defaults to 3=Bitcoin): 1=Tether, 2=Gold, 3=Bitcoin"),
                    new OA\Property(property: "status", type: "integer", example: 2, description: "Fund status (optional, defaults to 2=Inactive): 1=Active, 2=Inactive, 3=ComingSoon"),
                    new OA\Property(property: "display_order", type: "integer", example: 1, description: "Display order (optional, defaults to next available 1-4)"),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Success",
                content: new OA\JsonContent(
                    type: "object",
                    properties: [
                        new OA\Property(property: "status", type: "string", example: "success"),
                        new OA\Property(property: "code", type: "integer", example: 200),
                        new OA\Property(property: "message", type: "string", example: "گنجینه با موفقیت ایجاد شد"),
                        new OA\Property(property: "data", ref: "#/components/schemas/SiteFund"),
                    ]
                )
            ),
            new OA\Response(response: 422, description: "Validation error"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function store(StoreSiteFundRequest $request): JsonResponse
    {
        try {
            $siteFund = $this->siteFundService->createSiteFund($request->validated());

            return ApiResponseClass::sendResponse(
                new SiteFundResource($siteFund),
                'گنجینه با موفقیت ایجاد شد'
            );
        } catch (Exception $e) {
            return ApiResponseClass::sendError($e->getMessage(), 500);
        }
    }

    #[OA\Put(
        path: "/api/v1/admin/site-funds/reorder",
        summary: "Reorder site funds",
        description: "Updates the display order of site funds. Pass an array of fund UUIDs in the desired order.",
        tags: ["Admin: Site Funds"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-site-funds-reorder",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["fund_ids"],
                properties: [
                    new OA\Property(
                        property: "fund_ids",
                        type: "array",
                        description: "Array of fund UUIDs in desired order (first = display_order 1)",
                        items: new OA\Items(type: "string", format: "uuid")
                    ),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Success",
                content: new OA\JsonContent(
                    type: "object",
                    properties: [
                        new OA\Property(property: "status", type: "string", example: "success"),
                        new OA\Property(property: "code", type: "integer", example: 200),
                        new OA\Property(property: "message", type: "string", example: "ترتیب گنجینه‌ها با موفقیت به‌روزرسانی شد"),
                        new OA\Property(
                            property: "data",
                            type: "object",
                            properties: [
                                new OA\Property(
                                    property: "data",
                                    type: "array",
                                    items: new OA\Items(ref: "#/components/schemas/SiteFund")
                                ),
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(response: 422, description: "Validation error"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function reorder(ReorderSiteFundRequest $request): JsonResponse
    {
        try {
            $result = $this->siteFundService->reorderSiteFunds($request->validated()['fund_ids']);

            $data = collect($result['data'])->map(fn ($fund) => new SiteFundResource($fund))->values()->all();

            return ApiResponseClass::sendResponse(
                ['data' => $data],
                'ترتیب گنجینه‌ها با موفقیت به‌روزرسانی شد'
            );
        } catch (Exception $e) {
            return ApiResponseClass::sendError($e->getMessage(), 500);
        }
    }

    #[OA\Put(
        path: "/api/v1/admin/site-funds/{id}",
        summary: "Update a site fund",
        description: "Updates an existing site fund.",
        tags: ["Admin: Site Funds"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-site-funds-update",
        parameters: [
            new OA\Parameter(
                name: "id",
                description: "Site Fund UUID",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "string", format: "uuid"),
            ),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "etf_id", type: "integer", example: 2),
                    new OA\Property(property: "title", type: "string", example: "گنجینه تتر به‌روزرسانی شده"),
                    new OA\Property(property: "type", type: "integer", example: 1),
                    new OA\Property(property: "status", type: "integer", example: 1),
                    new OA\Property(property: "display_order", type: "integer", example: 1),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Success",
                content: new OA\JsonContent(
                    type: "object",
                    properties: [
                        new OA\Property(property: "status", type: "string", example: "success"),
                        new OA\Property(property: "code", type: "integer", example: 200),
                        new OA\Property(property: "message", type: "string", example: "گنجینه با موفقیت به‌روزرسانی شد"),
                        new OA\Property(property: "data", ref: "#/components/schemas/SiteFund"),
                    ]
                )
            ),
            new OA\Response(response: 404, description: "Site fund not found"),
            new OA\Response(response: 422, description: "Validation error"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function update(UpdateSiteFundRequest $request, string $id): JsonResponse
    {
        try {
            $siteFund = $this->siteFundService->getSiteFundById($id);

            // Verify ownership
            $siteId = request()->attributes->get('trader_site_id');
            if ($siteFund->site_id !== $siteId) {
                return ApiResponseClass::sendError('دسترسی غیرمجاز', 403);
            }

            $siteFund = $this->siteFundService->updateSiteFund($id, $request->validated());

            return ApiResponseClass::sendResponse(
                new SiteFundResource($siteFund),
                'گنجینه با موفقیت به‌روزرسانی شد'
            );
        } catch (Exception $e) {
            return ApiResponseClass::sendError($e->getMessage(), 500);
        }
    }

    #[OA\Delete(
        path: "/api/v1/admin/site-funds/{id}",
        summary: "Delete a site fund",
        description: "Soft deletes a site fund.",
        tags: ["Admin: Site Funds"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-site-funds-delete",
        parameters: [
            new OA\Parameter(
                name: "id",
                description: "Site Fund UUID",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "string", format: "uuid"),
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Success",
                content: new OA\JsonContent(
                    type: "object",
                    properties: [
                        new OA\Property(property: "status", type: "string", example: "success"),
                        new OA\Property(property: "code", type: "integer", example: 200),
                        new OA\Property(property: "message", type: "string", example: "گنجینه با موفقیت حذف شد"),
                    ]
                )
            ),
            new OA\Response(response: 404, description: "Site fund not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function delete(string $id): JsonResponse
    {
        try {
            $siteFund = $this->siteFundService->getSiteFundById($id);

            // Verify ownership
            $siteId = request()->attributes->get('trader_site_id');
            if ($siteFund->site_id !== $siteId) {
                return ApiResponseClass::sendError('دسترسی غیرمجاز', 403);
            }

            $this->siteFundService->deleteSiteFund($id);

            return ApiResponseClass::sendResponse([], 'گنجینه با موفقیت حذف شد');
        } catch (Exception $e) {
            return ApiResponseClass::sendError($e->getMessage(), 500);
        }
    }
}
