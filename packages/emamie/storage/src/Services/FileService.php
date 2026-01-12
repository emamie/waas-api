<?php

namespace Emamie\Storage\Services;

use Emamie\Storage\Models\File;
use Emamie\Storage\Repositories\Contracts\FileRepositoryInterface;
use Emamie\Storage\Services\Contracts\FileServiceInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FileService implements FileServiceInterface
{
    public function __construct(
        protected FileRepositoryInterface $fileRepository
    ) {
    }

    /**
     * Upload a single file
     */
    public function uploadFile(
        UploadedFile $file,
        ?string $fileableType = null,
        ?string $fileableId = null,
        ?string $category = null,
        ?array $metadata = null
    ): File {
        $uploadedBy = Auth::id() ?? Auth::guard('admin')->id();

        return $this->fileRepository->uploadFile(
            $file,
            $fileableType,
            $fileableId,
            $category,
            null, // disk - use default
            null, // directory - use default
            $metadata,
            $uploadedBy
        );
    }

    /**
     * Upload multiple files (bulk upload)
     */
    public function uploadFiles(
        array $files,
        ?string $fileableType = null,
        ?string $fileableId = null,
        ?string $category = null,
        ?array $metadata = null
    ): Collection {
        $uploadedBy = Auth::id() ?? Auth::guard('admin')->id();

        return $this->fileRepository->uploadFiles(
            $files,
            $fileableType,
            $fileableId,
            $category,
            null, // disk - use default
            null, // directory - use default
            $metadata,
            $uploadedBy
        );
    }

    /**
     * Update file metadata
     */
    public function updateFile(string $id, array $data): File
    {
        return $this->fileRepository->updateFile($id, $data);
    }

    /**
     * Update multiple files (bulk update)
     */
    public function updateFiles(array $updates): Collection
    {
        return $this->fileRepository->updateFiles($updates);
    }

    /**
     * Delete a file
     */
    public function deleteFile(string $id, bool $force = false): bool
    {
        return $this->fileRepository->deleteFile($id, $force);
    }

    /**
     * Delete multiple files (bulk delete)
     */
    public function deleteFiles(array $ids, bool $force = false): int
    {
        return $this->fileRepository->deleteFiles($ids, $force);
    }

    /**
     * Update fileable relationship and update entity field if specified
     */
    public function attachFileToEntity(string $fileId, string $fileableType, string $fileableId, ?string $fieldName = null): File
    {
        return DB::transaction(function () use ($fileId, $fileableType, $fileableId, $fieldName) {
            // Update file relationship
            $file = $this->fileRepository->updateFileable($fileId, $fileableType, $fileableId);

            // If field name is specified, update the entity's field with file ID or URL
            if ($fieldName && class_exists($fileableType)) {
                $entity = $fileableType::find($fileableId);
                if ($entity && in_array($fieldName, $entity->getFillable())) {
                    // Store file ID or URL based on configuration
                    $value = config('storage.store_file_id_in_entity', true) ? $fileId : $file->url;
                    $entity->update([$fieldName => $value]);
                }
            }

            return $file;
        });
    }
}
