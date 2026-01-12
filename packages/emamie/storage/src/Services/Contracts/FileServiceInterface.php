<?php

namespace Emamie\Storage\Services\Contracts;

use Emamie\Storage\Models\File;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;

interface FileServiceInterface
{
    /**
     * Upload a single file
     */
    public function uploadFile(
        UploadedFile $file,
        ?string $fileableType = null,
        ?string $fileableId = null,
        ?string $category = null,
        ?array $metadata = null
    ): File;

    /**
     * Upload multiple files (bulk upload)
     */
    public function uploadFiles(
        array $files,
        ?string $fileableType = null,
        ?string $fileableId = null,
        ?string $category = null,
        ?array $metadata = null
    ): Collection;

    /**
     * Update file metadata
     */
    public function updateFile(string $id, array $data): File;

    /**
     * Update multiple files (bulk update)
     */
    public function updateFiles(array $updates): Collection;

    /**
     * Delete a file
     */
    public function deleteFile(string $id, bool $force = false): bool;

    /**
     * Delete multiple files (bulk delete)
     */
    public function deleteFiles(array $ids, bool $force = false): int;

    /**
     * Update fileable relationship and update entity
     */
    public function attachFileToEntity(string $fileId, string $fileableType, string $fileableId, ?string $fieldName = null): File;
}
