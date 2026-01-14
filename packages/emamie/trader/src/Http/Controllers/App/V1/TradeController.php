<?php

namespace Emamie\Trader\Http\Controllers\App\V1;

use Emamie\Trader\Classes\ApiResponseClass;
use Emamie\Trader\Http\Controllers\Controller;
use Emamie\Trader\Http\Resources\TradeResource;
use Emamie\Trader\Services\Contracts\TraderServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Validator;
use Illuminate\Support\Facades\Validator as ValidatorFacade;
use OpenApi\Attributes as OA;
use Exception;

class TradeController extends Controller
{
    private array $form = [];
    private ?string $trade_id = null;
    private bool $is_edit_mode = false;

    public function __construct(
        private readonly TraderServiceInterface $traderService
    ) {
    }

    #[OA\Get(
        path: "/api/trader/v1/trades",
        summary: "Get a paginated list of trades",
        description: "Retrieves a paginated list of trades for the authenticated user.",
        tags: ["App: Trades"],
        security: [['AppToken' => []]],
        operationId: "app-v1-trades-list",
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
                description: "Filter by trade status",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "integer", example: 1),
            ),
            new OA\Parameter(
                name: "type",
                description: "Filter by trade type (1=Buy, 2=Sell)",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "integer", example: 1),
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Success",
                ref: "#/components/responses/trade-list-response"
            ),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function index(Request $request): JsonResponse
    {
        try {
            // Add user_id filter for authenticated user
            $request->merge(['user_id' => auth()->id()]);

            $result = $this->traderService->getAllTrades($request);

            return ApiResponseClass::sendResponse($result, 'Trades retrieved successfully');
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    #[OA\Get(
        path: "/api/trader/v1/trades/{id}",
        summary: "Get a specific trade",
        description: "Retrieves details of a specific trade by ID.",
        tags: ["App: Trades"],
        security: [['AppToken' => []]],
        operationId: "app-v1-trades-show",
        parameters: [
            new OA\Parameter(
                name: "id",
                description: "Trade UUID",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "string", format: "uuid"),
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Success",
                ref: "#/components/responses/trade-response"
            ),
            new OA\Response(response: 404, description: "Trade not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function show(string $id): JsonResponse
    {
        try {
            $trade = $this->traderService->getTradeById($id);

            // Verify ownership
            if ($trade->user_id !== auth()->id()) {
                return ApiResponseClass::sendResponse([], 'Unauthorized', 403);
            }

            return ApiResponseClass::sendResponse(
                new TradeResource($trade),
                'Trade retrieved successfully'
            );
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    #[OA\Post(
        path: "/api/trader/v1/trades",
        summary: "Create a new trade",
        description: "Creates a new trade for the authenticated user.",
        tags: ["App: Trades"],
        security: [['AppToken' => []]],
        operationId: "app-v1-trades-create",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["symbol", "type", "quantity", "price"],
                properties: [
                    new OA\Property(property: "symbol", type: "string", example: "BTC/USD"),
                    new OA\Property(property: "type", type: "integer", example: 1, description: "1=Buy, 2=Sell"),
                    new OA\Property(property: "quantity", type: "number", format: "float", example: 0.5),
                    new OA\Property(property: "price", type: "number", format: "float", example: 50000.00),
                    new OA\Property(property: "fee", type: "number", format: "float", example: 10.00),
                    new OA\Property(property: "notes", type: "string", example: "Optional notes"),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Success",
                ref: "#/components/responses/trade-response"
            ),
            new OA\Response(response: 422, description: "Validation error"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function store(Request $request): JsonResponse
    {
        try {
            $this->prepareFormData($request);
            $validator = $this->validateRequest();

            if ($validator->fails()) {
                $errors = [];
                foreach ($validator->errors()->all() as $error) {
                    $errors[] = $error;
                }
                return ApiResponseClass::sendError('خطا در اعتبارسنجی داده‌ها', 422, $errors);
            }

            $this->form['user_id'] = auth()->id();
            $this->form['status'] = 1; // Pending
            
            // site_id will be automatically set by TraderService from middleware context

            $trade = $this->traderService->createTrade($this->form);

            return ApiResponseClass::sendResponse(
                new TradeResource($trade),
                'Trade created successfully'
            );
        } catch (Exception $e) {
            return ApiResponseClass::sendError($e->getMessage(), 500);
        }
    }

    #[OA\Put(
        path: "/api/trader/v1/trades/{id}",
        summary: "Update a trade",
        description: "Updates an existing trade.",
        tags: ["App: Trades"],
        security: [['AppToken' => []]],
        operationId: "app-v1-trades-update",
        parameters: [
            new OA\Parameter(
                name: "id",
                description: "Trade UUID",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "string", format: "uuid"),
            ),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "quantity", type: "number", format: "float", example: 0.5),
                    new OA\Property(property: "price", type: "number", format: "float", example: 50000.00),
                    new OA\Property(property: "fee", type: "number", format: "float", example: 10.00),
                    new OA\Property(property: "notes", type: "string", example: "Updated notes"),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Success",
                ref: "#/components/responses/trade-response"
            ),
            new OA\Response(response: 404, description: "Trade not found"),
            new OA\Response(response: 422, description: "Validation error"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $this->trade_id = $id;
            $this->is_edit_mode = true;

            $trade = $this->traderService->getTradeById($id);

            // Verify ownership
            if ($trade->user_id !== auth()->id()) {
                return ApiResponseClass::sendResponse([], 'Unauthorized', 403);
            }

            $this->prepareFormData($request);
            $validator = $this->validateRequest();

            if ($validator->fails()) {
                return ApiResponseClass::sendResponse(
                    $validator->errors(),
                    'Validation failed',
                    422
                );
            }

            $trade = $this->traderService->updateTrade($id, $this->form);

            return ApiResponseClass::sendResponse(
                new TradeResource($trade),
                'Trade updated successfully'
            );
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    #[OA\Delete(
        path: "/api/trader/v1/trades/{id}",
        summary: "Delete a trade",
        description: "Soft deletes a trade.",
        tags: ["App: Trades"],
        security: [['AppToken' => []]],
        operationId: "app-v1-trades-delete",
        parameters: [
            new OA\Parameter(
                name: "id",
                description: "Trade UUID",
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
                        new OA\Property(property: "message", type: "string", example: "Trade deleted successfully"),
                    ]
                )
            ),
            new OA\Response(response: 404, description: "Trade not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function destroy(string $id): JsonResponse
    {
        try {
            $trade = $this->traderService->getTradeById($id);

            // Verify ownership
            if ($trade->user_id !== auth()->id()) {
                return ApiResponseClass::sendResponse([], 'Unauthorized', 403);
            }

            $this->traderService->deleteTrade($id);

            return ApiResponseClass::sendResponse([], 'Trade deleted successfully');
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Prepare form data from request
     */
    private function prepareFormData(Request $request): void
    {
        $this->form = $request->only([
            'symbol',
            'type',
            'quantity',
            'price',
            'fee',
            'notes',
        ]);
    }

    /**
     * Validate request
     */
    private function validateRequest(): Validator
    {
        $rules = [
            'symbol' => ['required', 'string', 'max:50'],
            'type' => ['required', 'integer', 'in:1,2'],
            'quantity' => ['required', 'numeric', 'min:0.00000001'],
            'price' => ['required', 'numeric', 'min:0'],
            'fee' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];

        if ($this->is_edit_mode) {
            // Make fields optional for update
            $rules = array_map(function ($rule) {
                return array_merge(['sometimes'], $rule);
            }, $rules);
        }

        return ValidatorFacade::make($this->form, $rules);
    }
}

