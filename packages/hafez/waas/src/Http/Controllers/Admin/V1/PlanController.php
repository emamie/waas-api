<?php

namespace Hafez\Waas\Http\Controllers\Admin\V1;

use Hafez\Waas\Http\Controllers\Controller;
use Hafez\Waas\Classes\ApiResponseClass;
use Hafez\Waas\Repositories\Contracts\PlanRepositoryInterface;
use Hafez\Waas\Http\Resources\PlanResource;
use Hafez\Waas\Enums\PlanStatusEnum;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use OpenApi\Attributes as OA;
use Exception;

#[OA\Schema(
    schema: "Plan",
    type: "object",
    properties: [
        new OA\Property(property: "id", type: "string", format: "uuid", example: "f47ac10b-58cc-4372-a567-0e02b2c3d479"),
        new OA\Property(property: "title", type: "string", nullable: true, example: "پلن پایه"),
        new OA\Property(property: "description", type: "string", nullable: true),
        new OA\Property(property: "plan_name", type: "string", example: "basic-plan"),
        new OA\Property(property: "plan_logo", type: "string", example: "/uploads/plans/basic-logo.png"),
        new OA\Property(property: "price_30_days", type: "number", format: "float", nullable: true, example: 100000),
        new OA\Property(property: "price_90_days", type: "number", format: "float", nullable: true, example: 270000),
        new OA\Property(property: "price_180_days", type: "number", format: "float", nullable: true, example: 500000),
        new OA\Property(property: "price_365_days", type: "number", format: "float", nullable: true, example: 900000),
        new OA\Property(property: "status", type: "integer", example: 1),
        new OA\Property(property: "status_title", type: "string", example: "فعال"),
        new OA\Property(property: "created_at", type: "string", format: "date-time"),
        new OA\Property(property: "updated_at", type: "string", format: "date-time"),
    ]
)]
class PlanController extends Controller
{
    private array $form = [];
    private ?string $plan_id = null;
    private bool $is_edit_mode = false;

    public function __construct(
        private readonly PlanRepositoryInterface $planRepository
    ) {
        //
    }

    #[OA\Get(
        path: "/api/waas/admin/v1/plans",
        summary: "Get a paginated list of plans",
        description: "Retrieves a paginated list of plans with their details. Supports text search and filtering by status.",
        tags: ["WAAS Admin: Plans"],
        security: [['AdminToken' => []]],
        operationId: "waas-admin-v1-plans-list",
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
                description: "Text search query for filtering plans. Searches in: title, plan_name, description",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", example: "basic"),
            ),
            new OA\Parameter(
                name: "status",
                description: "Filter by plan status. 1: Active (فعال), 2: InActive (غیرفعال)",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "integer", enum: [1, 2], example: 1),
            ),
            new OA\Parameter(
                name: "plan_name",
                description: "Filter by plan name",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", example: "basic-plan"),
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
                                property: "plans",
                                type: "array",
                                items: new OA\Items(ref: "#/components/schemas/Plan")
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
            $plans = $this->planRepository->getAllPlans($request);
            return ApiResponseClass::sendResponse([
                'plans' => PlanResource::collection($plans->items()),
                'pagination' => [
                    'current_page' => $plans->currentPage(),
                    'per_page' => $plans->perPage(),
                    'total' => $plans->total(),
                    'last_page' => $plans->lastPage(),
                ],
            ]);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Get(
        path: "/api/waas/admin/v1/plans/{plan_id}",
        summary: "Get details of a single plan",
        description: "Retrieves detailed information of a specific plan.",
        tags: ["WAAS Admin: Plans"],
        security: [['AdminToken' => []]],
        operationId: "waas-admin-v1-plans-single",
        parameters: [
            new OA\Parameter(name: "plan_id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid"), example: "f47ac10b-58cc-4372-a567-0e02b2c3d479"),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Success",
                content: new OA\JsonContent(
                    type: "object",
                    properties: [
                        new OA\Property(property: 'status', type: 'string', example: 'success'),
                        new OA\Property(property: 'data', ref: "#/components/schemas/Plan"),
                    ],
                )
            ),
            new OA\Response(response: 404, description: "Plan not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function single(string $plan_id): JsonResponse
    {
        try {
            $plan = $this->planRepository->getOrFailPlanById($plan_id);
            return ApiResponseClass::sendResponse(new PlanResource($plan));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 404));
        }
    }

    #[OA\Post(
        path: "/api/waas/admin/v1/plans",
        summary: "Create a new plan",
        description: "Creates a new plan with validation and data processing.",
        tags: ["WAAS Admin: Plans"],
        security: [['AdminToken' => []]],
        operationId: "waas-admin-v1-plans-create",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                required: ["plan_name", "plan_logo"],
                properties: [
                    new OA\Property(property: "title", type: "string", nullable: true),
                    new OA\Property(property: "description", type: "string", nullable: true),
                    new OA\Property(property: "plan_name", type: "string", example: "basic-plan", description: "نام پلن (required)"),
                    new OA\Property(property: "plan_logo", type: "string", example: "/uploads/plans/basic-logo.png", description: "لوگو پلن (required)"),
                    new OA\Property(property: "price_30_days", type: "number", format: "float", nullable: true),
                    new OA\Property(property: "price_90_days", type: "number", format: "float", nullable: true),
                    new OA\Property(property: "price_180_days", type: "number", format: "float", nullable: true),
                    new OA\Property(property: "price_365_days", type: "number", format: "float", nullable: true),
                    new OA\Property(property: "status", type: "integer", example: 1, nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Plan created successfully"),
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
        path: "/api/waas/admin/v1/plans/{plan_id}",
        summary: "Update an existing plan",
        description: "Updates a plan's details with validation and data processing.",
        tags: ["WAAS Admin: Plans"],
        security: [['AdminToken' => []]],
        operationId: "waas-admin-v1-plans-update",
        parameters: [
            new OA\Parameter(name: "plan_id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid"), example: "f47ac10b-58cc-4372-a567-0e02b2c3d479"),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "title", type: "string", nullable: true),
                    new OA\Property(property: "description", type: "string", nullable: true),
                    new OA\Property(property: "plan_name", type: "string", nullable: true),
                    new OA\Property(property: "plan_logo", type: "string", nullable: true),
                    new OA\Property(property: "price_30_days", type: "number", format: "float", nullable: true),
                    new OA\Property(property: "price_90_days", type: "number", format: "float", nullable: true),
                    new OA\Property(property: "price_180_days", type: "number", format: "float", nullable: true),
                    new OA\Property(property: "price_365_days", type: "number", format: "float", nullable: true),
                    new OA\Property(property: "status", type: "integer", example: 1, nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Plan updated successfully"),
            new OA\Response(response: 404, description: "Plan not found"),
            new OA\Response(response: 400, description: "Validation error"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function update(Request $request, string $plan_id): JsonResponse
    {
        try {
            $this->is_edit_mode = true;
            $this->plan_id = $plan_id;
            return $this->create_or_update($request);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Delete(
        path: "/api/waas/admin/v1/plans/{plan_id}",
        summary: "Delete a plan",
        description: "Deletes a specific plan from the system.",
        tags: ["WAAS Admin: Plans"],
        security: [['AdminToken' => []]],
        operationId: "waas-admin-v1-plans-delete",
        parameters: [
            new OA\Parameter(name: "plan_id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid"), example: "f47ac10b-58cc-4372-a567-0e02b2c3d479"),
        ],
        responses: [
            new OA\Response(response: 200, description: "Deleted"),
            new OA\Response(response: 404, description: "Plan not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function delete(string $plan_id): JsonResponse
    {
        try {
            $this->planRepository->deletePlan($plan_id);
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
        $plan = $this->is_edit_mode
            ? $this->planRepository->updatePlan($this->plan_id, $this->form)
            : $this->planRepository->createPlan($this->form);
        return ApiResponseClass::sendResponse(new PlanResource($plan));
    }

    private function prepare_form_data(Request $request): void
    {
        $this->form['title'] = $request->title;
        $this->form['description'] = $request->description;
        $this->form['plan_name'] = $request->plan_name;
        $this->form['plan_logo'] = $request->plan_logo;
        $this->form['price_30_days'] = $request->price_30_days;
        $this->form['price_90_days'] = $request->price_90_days;
        $this->form['price_180_days'] = $request->price_180_days;
        $this->form['price_365_days'] = $request->price_365_days;
        $this->form['status'] = $request->status ?? PlanStatusEnum::Active->value;
    }

    private function validate_request(): \Illuminate\Validation\Validator
    {
        $rules = [
            'title' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'plan_name' => [$this->is_edit_mode ? 'nullable' : 'required', 'string', 'max:255'],
            'plan_logo' => [$this->is_edit_mode ? 'nullable' : 'required', 'string', 'max:255'],
            'price_30_days' => ['nullable', 'numeric', 'min:0'],
            'price_90_days' => ['nullable', 'numeric', 'min:0'],
            'price_180_days' => ['nullable', 'numeric', 'min:0'],
            'price_365_days' => ['nullable', 'numeric', 'min:0'],
            'status' => ['nullable', 'integer', 'in:1,2'],
        ];

        return Validator::make($this->form, $rules);
    }
}
