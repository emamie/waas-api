<?php

namespace Emamie\Storage\Http\Controllers\Admin\V1;

use App\Classes\ApiResponseClass;
use Emamie\Storage\Http\Controllers\Controller;
use Emamie\Storage\Http\Requests\Admin\V1\BulkDeleteFilesRequest;
use Emamie\Storage\Http\Requests\Admin\V1\BulkUpdateFilesRequest;
use Emamie\Storage\Http\Requests\Admin\V1\BulkUploadFilesRequest;
use Emamie\Storage\Http\Requests\Admin\V1\UpdateFileRequest;
use Emamie\Storage\Http\Requests\Admin\V1\UploadFileRequest;
use Emamie\Storage\Http\Resources\FileResource;
use Emamie\Storage\Repositories\Contracts\FileRepositoryInterface;
use Emamie\Storage\Services\Contracts\FileServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Storage: Admin Files", description: "File upload and management endpoints for admin")]
class FileController extends Controller
{
    public function __construct(
        protected FileServiceInterface $fileService,
        protected FileRepositoryInterface $fileRepository
    ) {
    }

    #[OA\Get(
        path: "/api/storage/admin/v1/files",
        summary: "Get a paginated list of files",
        description: "Retrieves a paginated list of files with optional filters.",
        tags: ["Storage: Admin Files"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-files-list",
        parameters: [
            new OA\Parameter(name: "page", in: "query", schema: new OA\Schema(type: "integer", example: 1)),
            new OA\Parameter(name: "per_page", in: "query", schema: new OA\Schema(type: "integer", example: 15)),
            new OA\Parameter(name: "fileable_type", in: "query", schema: new OA\Schema(type: "string", example: "App\\Models\\User")),
            new OA\Parameter(name: "fileable_id", in: "query", schema: new OA\Schema(type: "string", format: "uuid")),
            new OA\Parameter(name: "category", in: "query", schema: new OA\Schema(type: "string", example: "logo")),
            new OA\Parameter(name: "search", in: "query", schema: new OA\Schema(type: "string", example: "image")),
        ],
        responses: [
            new OA\Response(response: 200, description: "Success"),
            new OA\Response(response: 500, description: "Server error"),
        ]
    )]
    public function list(Request $request): JsonResponse
    {
        try {
            $filters = $request->only(['fileable_type', 'fileable_id', 'category', 'search', 'mime_type', 'uploaded_by', 'order_by', 'order_direction']);
            $perPage = $request->get('per_page', 15);
            
            $files = $this->fileRepository->getAllFiles($filters, $perPage);
            
            return ApiResponseClass::sendResponse([
                'data' => FileResource::collection($files->items()),
                'pagination' => [
                    'current_page' => $files->currentPage(),
                    'last_page' => $files->lastPage(),
                    'per_page' => $files->perPage(),
                    'total' => $files->total(),
                ],
            ], 'Files retrieved successfully');
        } catch (\Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    #[OA\Post(
        path: "/api/storage/admin/v1/files/upload",
        summary: "Upload a single file",
        description: "Uploads a single file and optionally associates it with an entity.",
        tags: ["Storage: Admin Files"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-files-upload",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: "multipart/form-data",
                schema: new OA\Schema(
                    required: ["file"],
                    properties: [
                        new OA\Property(property: "file", type: "string", format: "binary"),
                        new OA\Property(property: "fileable_type", type: "string", example: "App\\Models\\User"),
                        new OA\Property(property: "fileable_id", type: "string", format: "uuid"),
                        new OA\Property(property: "category", type: "string", example: "logo"),
                        new OA\Property(property: "metadata", type: "object", example: ["key" => "value"]),
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "File uploaded successfully"),
            new OA\Response(response: 422, description: "Validation error"),
            new OA\Response(response: 500, description: "Server error"),
        ]
    )]
    public function upload(UploadFileRequest $request): JsonResponse
    {
        try {
            $file = $this->fileService->uploadFile(
                $request->file('file'),
                $request->input('fileable_type'),
                $request->input('fileable_id'),
                $request->input('category'),
                $request->input('metadata')
            );

            // If fileable_type and fileable_id are provided, update entity field
            if ($request->input('fileable_type') && $request->input('fileable_id') && $request->input('field_name')) {
                $this->fileService->attachFileToEntity(
                    $file->id,
                    $request->input('fileable_type'),
                    $request->input('fileable_id'),
                    $request->input('field_name')
                );
            }

            return ApiResponseClass::sendResponse(new FileResource($file), 'File uploaded successfully');
        } catch (\Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    #[OA\Post(
        path: "/api/storage/admin/v1/files/bulk-upload",
        summary: "Upload multiple files (bulk upload)",
        description: "Uploads multiple files at once and optionally associates them with an entity.",
        tags: ["Storage: Admin Files"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-files-bulk-upload",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: "multipart/form-data",
                schema: new OA\Schema(
                    required: ["files"],
                    properties: [
                        new OA\Property(property: "files", type: "array", items: new OA\Items(type: "string", format: "binary")),
                        new OA\Property(property: "fileable_type", type: "string", example: "App\\Models\\User"),
                        new OA\Property(property: "fileable_id", type: "string", format: "uuid"),
                        new OA\Property(property: "category", type: "string", example: "gallery"),
                        new OA\Property(property: "metadata", type: "object", example: ["key" => "value"]),
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Files uploaded successfully"),
            new OA\Response(response: 422, description: "Validation error"),
            new OA\Response(response: 500, description: "Server error"),
        ]
    )]
    public function bulkUpload(BulkUploadFilesRequest $request): JsonResponse
    {
        try {
            $files = $this->fileService->uploadFiles(
                $request->file('files'),
                $request->input('fileable_type'),
                $request->input('fileable_id'),
                $request->input('category'),
                $request->input('metadata')
            );

            return ApiResponseClass::sendResponse(FileResource::collection($files), 'Files uploaded successfully');
        } catch (\Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    #[OA\Get(
        path: "/api/storage/admin/v1/files/{id}",
        summary: "Get a specific file",
        description: "Retrieves details of a specific file by ID.",
        tags: ["Storage: Admin Files"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-files-show",
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid")),
        ],
        responses: [
            new OA\Response(response: 200, description: "Success"),
            new OA\Response(response: 404, description: "File not found"),
            new OA\Response(response: 500, description: "Server error"),
        ]
    )]
    public function single(string $id): JsonResponse
    {
        try {
            $file = $this->fileRepository->getFileById($id);
            
            if (!$file) {
                return ApiResponseClass::sendResponse([], 'File not found', 404);
            }

            return ApiResponseClass::sendResponse(new FileResource($file), 'File retrieved successfully');
        } catch (\Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    #[OA\Put(
        path: "/api/storage/admin/v1/files/{id}",
        summary: "Update file metadata",
        description: "Updates file metadata such as name, category, order, etc.",
        tags: ["Storage: Admin Files"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-files-update",
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid")),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: "application/json",
                schema: new OA\Schema(
                    properties: [
                        new OA\Property(property: "name", type: "string", example: "New File Name"),
                        new OA\Property(property: "category", type: "string", example: "logo"),
                        new OA\Property(property: "metadata", type: "object", example: ["key" => "value"]),
                        new OA\Property(property: "order", type: "integer", example: 1),
                        new OA\Property(property: "fileable_type", type: "string", example: "App\\Models\\User"),
                        new OA\Property(property: "fileable_id", type: "string", format: "uuid"),
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "File updated successfully"),
            new OA\Response(response: 404, description: "File not found"),
            new OA\Response(response: 422, description: "Validation error"),
            new OA\Response(response: 500, description: "Server error"),
        ]
    )]
    public function update(UpdateFileRequest $request, string $id): JsonResponse
    {
        try {
            $file = $this->fileService->updateFile($id, $request->validated());

            // If fileable_type and fileable_id are provided, update entity field
            if ($request->input('fileable_type') && $request->input('fileable_id') && $request->input('field_name')) {
                $this->fileService->attachFileToEntity(
                    $file->id,
                    $request->input('fileable_type'),
                    $request->input('fileable_id'),
                    $request->input('field_name')
                );
            }

            return ApiResponseClass::sendResponse(new FileResource($file), 'File updated successfully');
        } catch (\Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    #[OA\Post(
        path: "/api/storage/admin/v1/files/bulk-update",
        summary: "Update multiple files (bulk update)",
        description: "Updates metadata for multiple files at once.",
        tags: ["Storage: Admin Files"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-files-bulk-update",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: "application/json",
                schema: new OA\Schema(
                    required: ["files"],
                    properties: [
                        new OA\Property(
                            property: "files",
                            type: "array",
                            items: new OA\Items(
                                type: "object",
                                properties: [
                                    new OA\Property(property: "id", type: "string", format: "uuid"),
                                    new OA\Property(property: "name", type: "string"),
                                    new OA\Property(property: "category", type: "string"),
                                    new OA\Property(property: "metadata", type: "object"),
                                    new OA\Property(property: "order", type: "integer"),
                                ]
                            )
                        ),
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Files updated successfully"),
            new OA\Response(response: 422, description: "Validation error"),
            new OA\Response(response: 500, description: "Server error"),
        ]
    )]
    public function bulkUpdate(BulkUpdateFilesRequest $request): JsonResponse
    {
        try {
            $files = $this->fileService->updateFiles($request->input('files'));

            return ApiResponseClass::sendResponse(FileResource::collection($files), 'Files updated successfully');
        } catch (\Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    #[OA\Delete(
        path: "/api/storage/admin/v1/files/{id}",
        summary: "Delete a file",
        description: "Deletes a file (soft delete by default). Use force=true to permanently delete.",
        tags: ["Storage: Admin Files"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-files-delete",
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid")),
            new OA\Parameter(name: "force", in: "query", schema: new OA\Schema(type: "boolean", example: false)),
        ],
        responses: [
            new OA\Response(response: 200, description: "File deleted successfully"),
            new OA\Response(response: 404, description: "File not found"),
            new OA\Response(response: 500, description: "Server error"),
        ]
    )]
    public function delete(Request $request, string $id): JsonResponse
    {
        try {
            $force = $request->boolean('force', false);
            $deleted = $this->fileService->deleteFile($id, $force);

            if (!$deleted) {
                return ApiResponseClass::sendResponse([], 'File not found', 404);
            }

            return ApiResponseClass::sendResponse([], 'File deleted successfully');
        } catch (\Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    #[OA\Post(
        path: "/api/storage/admin/v1/files/bulk-delete",
        summary: "Delete multiple files (bulk delete)",
        description: "Deletes multiple files at once (soft delete by default).",
        tags: ["Storage: Admin Files"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-files-bulk-delete",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: "application/json",
                schema: new OA\Schema(
                    required: ["ids"],
                    properties: [
                        new OA\Property(property: "ids", type: "array", items: new OA\Items(type: "string", format: "uuid")),
                        new OA\Property(property: "force", type: "boolean", example: false),
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Files deleted successfully"),
            new OA\Response(response: 422, description: "Validation error"),
            new OA\Response(response: 500, description: "Server error"),
        ]
    )]
    public function bulkDelete(BulkDeleteFilesRequest $request): JsonResponse
    {
        try {
            $force = $request->boolean('force', false);
            $deletedCount = $this->fileService->deleteFiles($request->input('ids'), $force);

            return ApiResponseClass::sendResponse(['deleted_count' => $deletedCount], 'Files deleted successfully');
        } catch (\Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    #[OA\Get(
        path: "/api/storage/admin/v1/files/by-entity/{fileable_type}/{fileable_id}",
        summary: "Get files by entity",
        description: "Retrieves all files associated with a specific entity.",
        tags: ["Storage: Admin Files"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-files-by-entity",
        parameters: [
            new OA\Parameter(name: "fileable_type", in: "path", required: true, schema: new OA\Schema(type: "string", example: "App\\Models\\User")),
            new OA\Parameter(name: "fileable_id", in: "path", required: true, schema: new OA\Schema(type: "string", format: "uuid")),
            new OA\Parameter(name: "category", in: "query", schema: new OA\Schema(type: "string", example: "logo")),
        ],
        responses: [
            new OA\Response(response: 200, description: "Success"),
            new OA\Response(response: 500, description: "Server error"),
        ]
    )]
    public function getByEntity(Request $request, string $fileableType, string $fileableId): JsonResponse
    {
        try {
            $category = $request->input('category');
            $files = $this->fileRepository->getFilesByFileable($fileableType, $fileableId, $category);

            return ApiResponseClass::sendResponse(FileResource::collection($files), 'Files retrieved successfully');
        } catch (\Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }
}
