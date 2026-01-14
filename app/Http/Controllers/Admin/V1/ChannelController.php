<?php

namespace App\Http\Controllers\Admin\V1;

use App\Classes\ApiResponseClass;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Validation\Validator;
use App\Http\Resources\Admin\ChannelResource;
use App\Repositories\Contracts\ChannelRepositoryInterface;
use Illuminate\Support\Facades\Validator as ValidatorFacade;
use OpenApi\Attributes as OA;
use Exception;

class ChannelController extends Controller {

    private array $form = [];
    private ?string $channel_id = null;
    private bool $is_edit_mode = false;

    public function __construct(
        private readonly ChannelRepositoryInterface $channelRepository
    ) {
        //
    }

    #[OA\Get(
        path: "/admin/v1/channels",
        summary: "Get a paginated list of channels",
        description: "Retrieves a paginated list of channels with their details.",
        tags: ["Admin: Channels"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-channels-list",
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
                description: "Search query for filtering channels",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", example: "Channel"),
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
                                property: "channels",
                                type: "array",
                                items: new OA\Items(
                                    type: "object",
                                    properties: [
                                        new OA\Property(property: "id", type: "string", example: "uuid"),
                                        new OA\Property(property: "title", type: "string", example: "Channel Title"),
                                        new OA\Property(property: "slug", type: "string", example: "channel-title"),
                                        new OA\Property(property: "description", type: "string", example: "Channel Description"),
                                        new OA\Property(property: "image", type: "string", example: "image_url"),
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
            $channels = $this->channelRepository->getAllChannels($request);
            return ApiResponseClass::sendResponse(ChannelResource::collection($channels));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Get(
        path: "/admin/v1/channels/{channel_id}",
        summary: "Get details of a single channel",
        description: "Retrieves detailed information of a specific channel.",
        tags: ["Admin: Channels"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-channels-single",
        parameters: [
            new OA\Parameter(name: "channel_id", in: "path", required: true, schema: new OA\Schema(type: "string"), example: "uuid"),
        ],
        responses: [
            new OA\Response(response: 200, description: "Success", content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: 'status', type: 'string', example: 'success'),
                    new OA\Property(property: 'data', type: 'object', properties: [
                        new OA\Property(property: "id", type: "string", example: "uuid"),
                        new OA\Property(property: "title", type: "string", example: "Channel Title"),
                        new OA\Property(property: "slug", type: "string", example: "channel-title"),
                        new OA\Property(property: "description", type: "string", example: "Channel Description"),
                        new OA\Property(property: "image", type: "string", example: "image_url"),
                    ])
                ],
            )),
            new OA\Response(response: 404, description: "Channel not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function single(string $channel_id): JsonResponse {
        try {
            $channel = $this->channelRepository->getOrFailChannelById($channel_id);
            return ApiResponseClass::sendResponse(new ChannelResource($channel));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 404));
        }
    }

    #[OA\Post(
        path: "/admin/v1/channels",
        summary: "Create a new channel",
        description: "Creates a new channel with validation and data processing.",
        tags: ["Admin: Channels"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-channels-create",
        parameters: [
            new OA\Parameter(name: "title", in: "query", required: true, schema: new OA\Schema(type: "string"), example: "Channel Title"),
            new OA\Parameter(name: "slug", in: "query", required: true, schema: new OA\Schema(type: "string"), example: "channel-title"),
            new OA\Parameter(name: "description", in: "query", required: false, schema: new OA\Schema(type: "string"), example: "Channel Description"),
            new OA\Parameter(name: "image", in: "query", required: false, schema: new OA\Schema(type: "string"), example: "image_url"),
        ],
        responses: [
            new OA\Response(response: 200, description: "Channel created successfully"),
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
        path: "/admin/v1/channels/{channel_id}",
        summary: "Update an existing channel",
        description: "Updates a channel's details with validation and data processing.",
        tags: ["Admin: Channels"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-channels-update",
        parameters: [
            new OA\Parameter(name: "channel_id", in: "path", required: true, schema: new OA\Schema(type: "string"), example: "uuid"),
            new OA\Parameter(name: "title", in: "query", required: true, schema: new OA\Schema(type: "string"), example: "Channel Title"),
            new OA\Parameter(name: "slug", in: "query", required: true, schema: new OA\Schema(type: "string"), example: "channel-title"),
            new OA\Parameter(name: "description", in: "query", required: false, schema: new OA\Schema(type: "string"), example: "Channel Description"),
            new OA\Parameter(name: "image", in: "query", required: false, schema: new OA\Schema(type: "string"), example: "image_url"),
        ],
        responses: [
            new OA\Response(response: 200, description: "Channel updated successfully"),
            new OA\Response(response: 404, description: "Channel not found"),
            new OA\Response(response: 400, description: "Validation error"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function update(Request $request, string $channel_id): JsonResponse {
        try {
            $this->is_edit_mode = true;
            $this->channel_id = $channel_id;
            return $this->create_or_update($request);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Delete(
        path: "/admin/v1/channels/{channel_id}",
        summary: "Delete a channel",
        description: "Deletes a specific channel from the system.",
        tags: ["Admin: Channels"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-channels-delete",
        parameters: [
            new OA\Parameter(name: "channel_id", in: "path", required: true, schema: new OA\Schema(type: "string"), example: "uuid"),
        ],
        responses: [
            new OA\Response(response: 200, description: "Deleted"),
            new OA\Response(response: 404, description: "Channel not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]
    public function delete(string $channel_id): JsonResponse|Response {
        try {
            $this->channelRepository->deleteChannel($channel_id);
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
        $channel = $this->is_edit_mode
            ? $this->channelRepository->updateChannel($this->channel_id, $this->form)
            : $this->channelRepository->createChannel($this->form);
        return ApiResponseClass::sendResponse(new ChannelResource($channel));
    }

    private function prepare_form_data(Request $request): void {
        $this->form['title'] = $request->title;
        $this->form['slug'] = $request->slug;
        $this->form['description'] = $request->description;
        $this->form['image'] = $request->image;
    }

    private function validate_request(): Validator {
        return ValidatorFacade::make($this->form, [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:channels,slug,' . $this->channel_id],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'string', 'max:255'],
        ], [
            'slug.unique' => 'Slug already exists.',
        ]);
    }
}