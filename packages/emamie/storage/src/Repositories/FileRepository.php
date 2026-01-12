<?php

namespace Emamie\Storage\Repositories;

use Emamie\Storage\Models\File;
use Emamie\Storage\Repositories\Contracts\FileRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileRepository implements FileRepositoryInterface
{
    /**
     * Get all files with pagination
     */
    public function getAllFiles(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = File::query();

        // Filter by fileable type
        if (isset($filters['fileable_type'])) {
            $query->where('fileable_type', $filters['fileable_type']);
        }

        // Filter by fileable ID
        if (isset($filters['fileable_id'])) {
            $query->where('fileable_id', $filters['fileable_id']);
        }

        // Filter by category
        if (isset($filters['category'])) {
            $query->where('category', $filters['category']);
        }

        // Filter by uploaded_by
        if (isset($filters['uploaded_by'])) {
            $query->where('uploaded_by', $filters['uploaded_by']);
        }

        // Search by name
        if (isset($filters['search'])) {
            $query->where('name', 'ilike', '%' . $filters['search'] . '%');
        }

        // Filter by mime type
        if (isset($filters['mime_type'])) {
            $query->where('mime_type', $filters['mime_type']);
        }

        // Order by
        $orderBy = $filters['order_by'] ?? 'created_at';
        $orderDirection = $filters['order_direction'] ?? 'desc';
        $query->orderBy($orderBy, $orderDirection);

        return $query->paginate($perPage);
    }

    /**
     * Get file by ID
     */
    public function getFileById(string $id): ?File
    {
        return File::find($id);
    }

    /**
     * Get files by fileable (polymorphic)
     */
    public function getFilesByFileable(string $fileableType, string $fileableId, ?string $category = null): Collection
    {
        $query = File::where('fileable_type', $fileableType)
            ->where('fileable_id', $fileableId);

        if ($category) {
            $query->where('category', $category);
        }

        return $query->orderBy('order')->orderBy('created_at')->get();
    }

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
    ): File {
        $disk = $disk ?? config('storage.disk', 'public');
        $directory = $directory ?? config('storage.directory', 'files');
        
        // Generate unique filename
        $extension = $file->getClientOriginalExtension();
        $filename = Str::uuid() . '.' . $extension;
        $path = trim($directory . '/' . $filename, '/');

        // Store file
        $storedPath = $file->storeAs($directory, $filename, $disk);

        // Create file record
        return File::create([
            'name' => $file->getClientOriginalName(),
            'filename' => $filename,
            'path' => $storedPath,
            'disk' => $disk,
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
            'extension' => $extension,
            'fileable_type' => $fileableType,
            'fileable_id' => $fileableId,
            'category' => $category,
            'metadata' => $metadata,
            'uploaded_by' => $uploadedBy,
        ]);
    }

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
    ): Collection {
        $uploadedFiles = collect();

        DB::transaction(function () use ($files, $fileableType, $fileableId, $category, $disk, $directory, $metadata, $uploadedBy, &$uploadedFiles) {
            foreach ($files as $index => $file) {
                if ($file instanceof UploadedFile) {
                    $fileMetadata = $metadata;
                    if (isset($metadata['order'])) {
                        $fileMetadata['order'] = $metadata['order'] + $index;
                    }
                    
                    $uploadedFile = $this->uploadFile(
                        $file,
                        $fileableType,
                        $fileableId,
                        $category,
                        $disk,
                        $directory,
                        $fileMetadata,
                        $uploadedBy
                    );
                    
                    $uploadedFiles->push($uploadedFile);
                }
            }
        });

        return $uploadedFiles;
    }

    /**
     * Update file metadata
     */
    public function updateFile(string $id, array $data): File
    {
        $file = $this->getFileById($id);
        
        if (!$file) {
            throw new \Exception("File not found");
        }

        $file->update($data);

        return $file->fresh();
    }

    /**
     * Update multiple files (bulk update)
     */
    public function updateFiles(array $updates): Collection
    {
        $updatedFiles = collect();

        DB::transaction(function () use ($updates, &$updatedFiles) {
            foreach ($updates as $update) {
                if (isset($update['id'])) {
                    $file = $this->getFileById($update['id']);
                    if ($file) {
                        unset($update['id']);
                        $file->update($update);
                        $updatedFiles->push($file->fresh());
                    }
                }
            }
        });

        return $updatedFiles;
    }

    /**
     * Delete a file (soft delete by default)
     */
    public function deleteFile(string $id, bool $force = false): bool
    {
        $file = $this->getFileById($id);
        
        if (!$file) {
            return false;
        }

        if ($force) {
            // Delete physical file
            Storage::disk($file->disk)->delete($file->path);
            return $file->forceDelete();
        }

        return $file->delete();
    }

    /**
     * Delete multiple files (bulk delete)
     */
    public function deleteFiles(array $ids, bool $force = false): int
    {
        $deletedCount = 0;

        DB::transaction(function () use ($ids, $force, &$deletedCount) {
            foreach ($ids as $id) {
                if ($this->deleteFile($id, $force)) {
                    $deletedCount++;
                }
            }
        });

        return $deletedCount;
    }

    /**
     * Delete files by fileable (polymorphic)
     */
    public function deleteFilesByFileable(string $fileableType, string $fileableId, ?string $category = null, bool $force = false): int
    {
        $query = File::where('fileable_type', $fileableType)
            ->where('fileable_id', $fileableId);

        if ($category) {
            $query->where('category', $category);
        }

        $files = $query->get();

        if ($force) {
            foreach ($files as $file) {
                Storage::disk($file->disk)->delete($file->path);
            }
            return $query->forceDelete();
        }

        return $query->delete();
    }

    /**
     * Restore a soft-deleted file
     */
    public function restoreFile(string $id): bool
    {
        $file = File::withTrashed()->find($id);
        
        if (!$file) {
            return false;
        }

        return $file->restore();
    }

    /**
     * Update fileable relationship
     */
    public function updateFileable(string $id, string $fileableType, string $fileableId): File
    {
        $file = $this->getFileById($id);
        
        if (!$file) {
            throw new \Exception("File not found");
        }

        $file->update([
            'fileable_type' => $fileableType,
            'fileable_id' => $fileableId,
        ]);

        return $file->fresh();
    }
}
