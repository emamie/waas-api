<?php

namespace Hafez\Waas\Http\Controllers\Admin\V1;

use Hafez\Waas\Http\Controllers\Controller;
use Hafez\Waas\Classes\ApiResponseClass;
use Hafez\Waas\Repositories\Contracts\SiteRepositoryInterface;
use Hafez\Waas\Http\Resources\SiteResource;
use Hafez\Waas\Http\Requests\StoreSiteRequest;
use Hafez\Waas\Http\Requests\UpdateSiteRequest;
use Hafez\Waas\Enums\SiteStatusEnum;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;
use Exception;

#[OA\Schema(
    schema: "Site",
    type: "object",
    properties: [
        new OA\Property(property: "id", type: "string", format: "uuid", example: "f47ac10b-58cc-4372-a567-0e02b2c3d479"),
        new OA\Property(property: "title", type: "string", nullable: true, example: "سایت اصلی"),
        new OA\Property(property: "description", type: "string", nullable: true),
        new OA\Property(property: "site_title", type: "string", example: "سایت من"),
        new OA\Property(property: "subdomain", type: "string", example: "mysite"),
        new OA\Property(property: "domain", type: "string", nullable: true, example: "example.com"),
        new OA\Property(property: "customer_id", type: "string", format: "uuid", nullable: true),
        new OA\Property(property: "subscription_id", type: "string", format: "uuid", nullable: true),
        new OA\Property(property: "status", type: "integer", example: 1),
        new OA\Property(property: "status_title", type: "string", example: "فعال"),
        new OA\Property(property: "created_at", type: "string", format: "date-time"),
        new OA\Property(property: "updated_at", type: "string", format: "date-time"),
    ]
)]
class SiteController extends Controller
{
    public function __construct(
        private readonly SiteRepositoryInterface $siteRepository
    ) {
        //
    }

    #[OA\Get(
        path: "/api/waas/admin/v1/sites",
        summary: "Get a paginated list of sites",
        description: "Retrieves a paginated list of sites with their details. Supports text search and filtering by customer, status, subdomain, and domain.",
        tags: ["WAAS Admin: Sites"],
        security: [['AdminToken' => []]],
        operationId: "waas-admin-v1-sites-list",
        parameters: [
            new OA\Parameter(name: "page", in: "query", required: false, schema: new OA\Schema(type: "integer", example: 1), description: "Page number for pagination"),
            new OA\Parameter(name: "per_page", in: "query", required: false, schema: new OA\Schema(type: "integer", example: 10), description: "Number of items per page"),
            new OA\Parameter(name: "search", in: "query", required: false, schema: new OA\Schema(type: "string", example: "mysite"), description: "Text search query for filtering sites. Searches in: title, site_title, subdomain, domain, description"),
            new OA\Parameter(name: "customer_id", in: "query", required: false, schema: new OA\Schema(type: "string", format: "uuid"), description: "Filter by customer ID (UUID)"),
            new OA\Parameter(name: "status", in: "query", required: false, schema: new OA\Schema(type: "integer", enum: [1, 2, 3], example: 1), description: "Filter by site status. 1: Under Construction (در حال ساخت), 2: Active (فعال), 3: InActive (غیرفعال)"),
            new OA\Parameter(name: "subdomain", in: "query", required: false, schema: new OA\Schema(type: "string"), description: "Filter by subdomain (partial match)"),
            new OA\Parameter(name: "domain", in: "query", required: false, schema: new OA\Schema(type: "string"), description: "Filter by domain (partial match)"),
            new OA\Parameter(name: "sort_by", in: "query", required: false, schema: new OA\Schema(type: "string", example: "created_at"), description: "Sort field"),
            new OA\Parameter(name: "sort_order", in: "query", required: false, schema: new OA\Schema(type: "string", example: "desc"), description: "Sort order (asc, desc)"),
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
                            new OA\Property(property: "sites", type: "array", items: new OA\Items(ref: "#/components/schemas/Site")),
                            new OA\Property(property: 'pagination', type: 'object'),
                        ]),
                    ],
                )
            ),
        ]
    )]
    public function list(Request $request): JsonResponse
    {
        try {
            $sites = $this->siteRepository->getAllSites($request);
            return ApiResponseClass::sendResponse([
                'sites' => SiteResource::collection($sites->items()),
                'pagination' => [
                    'current_page' => $sites->currentPage(),
                    'per_page' => $sites->perPage(),
                    'total' => $sites->total(),
                    'last_page' => $sites->lastPage(),
                ],
            ]);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Get(
        path: "/api/waas/admin/v1/sites/{site_id}",
        summary: "Get details of a single site",
        tags: ["WAAS Admin: Sites"],
        security: [['AdminToken' => []]],
        operationId: "waas-admin-v1-sites-single",
        parameters: [
            new OA\Parameter(name: "site_id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid")),
        ],
        responses: [
            new OA\Response(response: 200, description: "Success", content: new OA\JsonContent(type: "object", properties: [
                new OA\Property(property: 'status', type: 'string', example: 'success'),
                new OA\Property(property: 'data', ref: "#/components/schemas/Site"),
            ])),
        ]
    )]
    public function single(string $site_id): JsonResponse
    {
        try {
            $site = $this->siteRepository->getOrFailSiteById($site_id);
            return ApiResponseClass::sendResponse(new SiteResource($site));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 404));
        }
    }

    #[OA\Post(
        path: "/api/waas/admin/v1/sites",
        summary: "Create a new site",
        tags: ["WAAS Admin: Sites"],
        security: [['AdminToken' => []]],
        operationId: "waas-admin-v1-sites-create",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                required: ["site_title", "subdomain"],
                properties: [
                    new OA\Property(property: "title", type: "string", nullable: true),
                    new OA\Property(property: "description", type: "string", nullable: true),
                    new OA\Property(property: "site_title", type: "string", example: "سایت من"),
                    new OA\Property(property: "subdomain", type: "string", example: "mysite"),
                    new OA\Property(property: "domain", type: "string", nullable: true, example: "example.com"),
                    new OA\Property(property: "customer_id", type: "string", format: "uuid", nullable: true),
                    new OA\Property(property: "status", type: "integer", enum: [1, 2, 3], nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Site created successfully"),
            new OA\Response(response: 422, description: "Validation error"),
        ]
    )]
    public function store(StoreSiteRequest $request): JsonResponse
    {
        try {
            $validated = $request->validated();
            $validated['status'] = $validated['status'] ?? SiteStatusEnum::UnderConstruction->value;
            
            $site = $this->siteRepository->createSite($validated);
            return ApiResponseClass::sendResponse(new SiteResource($site));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Put(
        path: "/api/waas/admin/v1/sites/{site_id}",
        summary: "Update an existing site",
        tags: ["WAAS Admin: Sites"],
        security: [['AdminToken' => []]],
        operationId: "waas-admin-v1-sites-update",
        parameters: [
            new OA\Parameter(name: "site_id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid")),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "title", type: "string", nullable: true),
                    new OA\Property(property: "description", type: "string", nullable: true),
                    new OA\Property(property: "site_title", type: "string", nullable: true),
                    new OA\Property(property: "subdomain", type: "string", nullable: true),
                    new OA\Property(property: "domain", type: "string", nullable: true),
                    new OA\Property(property: "customer_id", type: "string", format: "uuid", nullable: true),
                    new OA\Property(property: "status", type: "integer", enum: [1, 2, 3], nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Site updated successfully"),
            new OA\Response(response: 404, description: "Site not found"),
            new OA\Response(response: 422, description: "Validation error"),
        ]
    )]
    public function update(UpdateSiteRequest $request, string $site_id): JsonResponse
    {
        try {
            $validated = $request->validated();
            $site = $this->siteRepository->updateSite($site_id, $validated);
            return ApiResponseClass::sendResponse(new SiteResource($site));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Delete(
        path: "/api/waas/admin/v1/sites/{site_id}",
        summary: "Delete a site",
        tags: ["WAAS Admin: Sites"],
        security: [['AdminToken' => []]],
        operationId: "waas-admin-v1-sites-delete",
        parameters: [
            new OA\Parameter(name: "site_id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid")),
        ],
        responses: [
            new OA\Response(response: 200, description: "Deleted"),
            new OA\Response(response: 404, description: "Site not found"),
        ]
    )]
    public function delete(string $site_id): JsonResponse
    {
        try {
            $this->siteRepository->deleteSite($site_id);
            return ApiResponseClass::sendResponse([], '', 200);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 404));
        }
    }
}
