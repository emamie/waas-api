<?php

namespace Emamie\Storage\Repositories\Contracts;

use Emamie\Storage\Models\File;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;

interface FileRepositoryInterface
{
    /**
     * Get all files with pagination
     */
    public function getAllFiles(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    /**
     * Get file by ID
     */
    public function getFileById(string $id): ?File;

    /**
     * Get files by fileable (polymorphic)
     */
    public function getFilesByFileable(string $fileableType, string $fileableId, ?string $category = null): Collection;

    /**
     * Upload a single file
     */
    public function uploadFile(
        UploadedFile $file,
        ?string $fileableType = null,
        ?string $fileableId = null,
        ?string $category = null,
        ?string $disk = null,
        ?string $directory = null,
        ?array $metadata = null,
        ?string $uploadedBy = null
    ): File;

    /**
     * Upload multiple files (bulk upload)
     */
    public function uploadFiles(
        array $files,
        ?string $fileableType = null,
        ?string $fileableId = null,
        ?string $category = null,
        ?string $disk = null,
        ?string $directory = null,
        ?array $metadata = null,
        ?string $uploadedBy = null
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
     * Delete a file (soft delete by default)
     */
    public function deleteFile(string $id, bool $force = false): bool;

    /**
     * Delete multiple files (bulk delete)
     */
    public function deleteFiles(array $ids, bool $force = false): int;

    /**
     * Delete files by fileable (polymorphic)
     */
    public function deleteFilesByFileable(string $fileableType, string $fileableId, ?string $category = null, bool $force = false): int;

    /**
     * Restore a soft-deleted file
     */
    public function restoreFile(string $id): bool;

    /**
     * Update fileable relationship
     */
    public function updateFileable(string $id, string $fileableType, string $fileableId): File;
}
