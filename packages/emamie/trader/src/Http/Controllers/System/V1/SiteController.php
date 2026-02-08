<?php

namespace Emamie\Trader\Http\Controllers\System\V1;

use Emamie\Trader\Classes\ApiResponseClass;
use Emamie\Trader\Http\Controllers\Controller;
use Emamie\Trader\Http\Requests\System\V1\StoreSiteRequest;
use Emamie\Trader\Http\Requests\System\V1\UpdateSiteRequest;
use Emamie\Trader\Http\Resources\SiteResource;
use Emamie\Trader\Repositories\Contracts\SiteRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(
    name: "System: Sites",
    description: "System admin endpoints for managing sites"
)]
class SiteController extends Controller
{
    public function __construct(
        private readonly SiteRepositoryInterface $siteRepository
    ) {
    }

    #[OA\Get(
        path: "/system/v1/sites",
        summary: "Get a paginated list of sites",
        description: "Retrieves a paginated list of all sites. Only accessible by system administrators.",
        tags: ["System: Sites"],
        security: [['SysAdminToken' => []]],
        operationId: "system-v1-sites-list",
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
                schema: new OA\Schema(type: "integer", example: 15),
            ),
            new OA\Parameter(
                name: "domain",
                description: "Filter by domain (partial match)",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", example: "example.com"),
            ),
            new OA\Parameter(
                name: "site_title",
                description: "Filter by site title (partial match)",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", example: "My Site"),
            ),
            new OA\Parameter(
                name: "admin_mobile",
                description: "Filter by admin mobile number",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", example: "09123456789"),
            ),
            new OA\Parameter(
                name: "is_main_domain",
                description: "Filter by main domain status",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "boolean", example: true),
            ),
            new OA\Parameter(
                name: "sort_by",
                description: "Field to sort by",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", example: "created_at"),
            ),
            new OA\Parameter(
                name: "sort_order",
                description: "Sort order (asc or desc)",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", enum: ["asc", "desc"], example: "desc"),
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Success",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "status", type: "string", example: "success"),
                        new OA\Property(property: "code", type: "integer", example: 200),
                        new OA\Property(property: "message", type: "string", example: "لیست سایت‌ها با موفقیت دریافت شد."),
                        new OA\Property(
                            property: "data",
                            type: "object",
                            properties: [
                                new OA\Property(
                                    property: "sites",
                                    type: "array",
                                    items: new OA\Items(ref: "#/components/schemas/Site")
                                ),
                                new OA\Property(
                                    property: "pagination",
                                    type: "object",
                                    properties: [
                                        new OA\Property(property: "current_page", type: "integer", example: 1),
                                        new OA\Property(property: "per_page", type: "integer", example: 15),
                                        new OA\Property(property: "total", type: "integer", example: 50),
                                        new OA\Property(property: "last_page", type: "integer", example: 4),
                                    ]
                                ),
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(response: 500, description: "Server error"),
        ]
    )]
    /**
     * Get list of all sites
     */
    public function list(Request $request): JsonResponse
    {
        try {
            $sites = $this->siteRepository->getAllSitesPaginated($request);
            
            return ApiResponseClass::sendResponse([
                'sites' => SiteResource::collection($sites->items()),
                'pagination' => [
                    'current_page' => $sites->currentPage(),
                    'per_page' => $sites->perPage(),
                    'total' => $sites->total(),
                    'last_page' => $sites->lastPage(),
                ],
            ], 'لیست سایت‌ها با موفقیت دریافت شد.', 200);
        } catch (\Exception $e) {
            return ApiResponseClass::sendError('خطا در دریافت لیست سایت‌ها: ' . $e->getMessage(), 500);
        }
    }

    #[OA\Get(
        path: "/system/v1/sites/{id}",
        summary: "Get a specific site",
        description: "Retrieves details of a specific site by ID. Only accessible by system administrators.",
        tags: ["System: Sites"],
        security: [['SysAdminToken' => []]],
        operationId: "system-v1-sites-single",
        parameters: [
            new OA\Parameter(
                name: "id",
                description: "Site UUID",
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
                    properties: [
                        new OA\Property(property: "status", type: "string", example: "success"),
                        new OA\Property(property: "code", type: "integer", example: 200),
                        new OA\Property(property: "message", type: "string", example: "اطلاعات سایت با موفقیت دریافت شد."),
                        new OA\Property(
                            property: "data",
                            type: "object",
                            properties: [
                                new OA\Property(property: "site", ref: "#/components/schemas/Site"),
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(response: 404, description: "Site not found"),
            new OA\Response(response: 500, description: "Server error"),
        ]
    )]
    /**
     * Get single site by ID
     */
    public function single(string $id): JsonResponse
    {
        try {
            $site = $this->siteRepository->getSiteById($id);
            
            if (!$site) {
                return ApiResponseClass::sendError('سایت یافت نشد.', 404);
            }
            
            return ApiResponseClass::sendResponse([
                'site' => new SiteResource($site),
            ], 'اطلاعات سایت با موفقیت دریافت شد.', 200);
        } catch (\Exception $e) {
            return ApiResponseClass::sendError('خطا در دریافت اطلاعات سایت: ' . $e->getMessage(), 500);
        }
    }

    #[OA\Post(
        path: "/system/v1/sites",
        summary: "Create a new site",
        description: "Creates a new site. Only accessible by system administrators.",
        tags: ["System: Sites"],
        security: [['SysAdminToken' => []]],
        operationId: "system-v1-sites-store",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["domain"],
                properties: [
                    new OA\Property(property: "domain", type: "string", example: "example.com", description: "Site domain (must be unique)"),
                    new OA\Property(property: "owner_id", type: "string", format: "uuid", example: "550e8400-e29b-41d4-a716-446655440000", description: "Owner user UUID"),
                    new OA\Property(property: "site_title", type: "string", example: "My Site", description: "Site title"),
                    new OA\Property(property: "logo", type: "string", example: "sites/logo.png", description: "Logo file path"),
                    new OA\Property(property: "primary_color", type: "string", example: "#FF5733", description: "Primary color in hex format"),
                    new OA\Property(property: "primary_complementary_color", type: "string", example: "#33FF57", description: "Primary complementary color in hex format"),
                    new OA\Property(property: "secondary_color", type: "string", example: "#3357FF", description: "Secondary color in hex format"),
                    new OA\Property(property: "secondary_complementary_color", type: "string", example: "#FF33F5", description: "Secondary complementary color in hex format"),
                    new OA\Property(property: "whatsapp_number", type: "string", example: "09123456789", description: "WhatsApp contact number"),
                    new OA\Property(property: "admin_mobile", type: "string", example: "09123456789", description: "Admin mobile number"),
                    new OA\Property(property: "is_main_domain", type: "boolean", example: false, description: "Whether this is the main domain"),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Success",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "status", type: "string", example: "success"),
                        new OA\Property(property: "code", type: "integer", example: 201),
                        new OA\Property(property: "message", type: "string", example: "سایت با موفقیت ایجاد شد."),
                        new OA\Property(
                            property: "data",
                            type: "object",
                            properties: [
                                new OA\Property(property: "site", ref: "#/components/schemas/Site"),
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(response: 422, description: "Validation error"),
            new OA\Response(response: 500, description: "Server error"),
        ]
    )]
    /**
     * Create a new site
     */
    public function store(StoreSiteRequest $request): JsonResponse
    {
        try {
            $siteData = $request->validated();
            
            $site = $this->siteRepository->createSite($siteData);
            
            return ApiResponseClass::sendResponse([
                'site' => new SiteResource($site),
            ], 'سایت با موفقیت ایجاد شد.', 201);
        } catch (\Exception $e) {
            return ApiResponseClass::sendError('خطا در ایجاد سایت: ' . $e->getMessage(), 500);
        }
    }

    #[OA\Put(
        path: "/system/v1/sites/{id}",
        summary: "Update an existing site",
        description: "Updates an existing site. Only accessible by system administrators.",
        tags: ["System: Sites"],
        security: [['SysAdminToken' => []]],
        operationId: "system-v1-sites-update",
        parameters: [
            new OA\Parameter(
                name: "id",
                description: "Site UUID",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "string", format: "uuid"),
            ),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "domain", type: "string", example: "example.com", description: "Site domain (must be unique)"),
                    new OA\Property(property: "owner_id", type: "string", format: "uuid", example: "550e8400-e29b-41d4-a716-446655440000", description: "Owner user UUID"),
                    new OA\Property(property: "site_title", type: "string", example: "My Site", description: "Site title"),
                    new OA\Property(property: "logo", type: "string", example: "sites/logo.png", description: "Logo file path"),
                    new OA\Property(property: "primary_color", type: "string", example: "#FF5733", description: "Primary color in hex format"),
                    new OA\Property(property: "primary_complementary_color", type: "string", example: "#33FF57", description: "Primary complementary color in hex format"),
                    new OA\Property(property: "secondary_color", type: "string", example: "#3357FF", description: "Secondary color in hex format"),
                    new OA\Property(property: "secondary_complementary_color", type: "string", example: "#FF33F5", description: "Secondary complementary color in hex format"),
                    new OA\Property(property: "whatsapp_number", type: "string", example: "09123456789", description: "WhatsApp contact number"),
                    new OA\Property(property: "admin_mobile", type: "string", example: "09123456789", description: "Admin mobile number"),
                    new OA\Property(property: "is_main_domain", type: "boolean", example: false, description: "Whether this is the main domain"),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Success",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "status", type: "string", example: "success"),
                        new OA\Property(property: "code", type: "integer", example: 200),
                        new OA\Property(property: "message", type: "string", example: "سایت با موفقیت به‌روزرسانی شد."),
                        new OA\Property(
                            property: "data",
                            type: "object",
                            properties: [
                                new OA\Property(property: "site", ref: "#/components/schemas/Site"),
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(response: 404, description: "Site not found"),
            new OA\Response(response: 422, description: "Validation error"),
            new OA\Response(response: 500, description: "Server error"),
        ]
    )]
    /**
     * Update an existing site
     */
    public function update(UpdateSiteRequest $request, string $id): JsonResponse
    {
        try {
            $siteData = $request->validated();
            
            $site = $this->siteRepository->updateSite($id, $siteData);
            
            return ApiResponseClass::sendResponse([
                'site' => new SiteResource($site),
            ], 'سایت با موفقیت به‌روزرسانی شد.', 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return ApiResponseClass::sendError('سایت یافت نشد.', 404);
        } catch (\Exception $e) {
            return ApiResponseClass::sendError('خطا در به‌روزرسانی سایت: ' . $e->getMessage(), 500);
        }
    }

    #[OA\Delete(
        path: "/system/v1/sites/{id}",
        summary: "Delete a site",
        description: "Deletes (soft delete) a site. Only accessible by system administrators.",
        tags: ["System: Sites"],
        security: [['SysAdminToken' => []]],
        operationId: "system-v1-sites-delete",
        parameters: [
            new OA\Parameter(
                name: "id",
                description: "Site UUID",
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
                    properties: [
                        new OA\Property(property: "status", type: "string", example: "success"),
                        new OA\Property(property: "code", type: "integer", example: 200),
                        new OA\Property(property: "message", type: "string", example: "سایت با موفقیت حذف شد."),
                        new OA\Property(property: "data", type: "object", example: "{}"),
                    ]
                )
            ),
            new OA\Response(response: 404, description: "Site not found"),
            new OA\Response(response: 500, description: "Server error"),
        ]
    )]
    /**
     * Delete a site (soft delete)
     */
    public function delete(string $id): JsonResponse
    {
        try {
            $this->siteRepository->deleteSite($id);
            
            return ApiResponseClass::sendResponse([], 'سایت با موفقیت حذف شد.', 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return ApiResponseClass::sendError('سایت یافت نشد.', 404);
        } catch (\Exception $e) {
            return ApiResponseClass::sendError('خطا در حذف سایت: ' . $e->getMessage(), 500);
        }
    }
}
