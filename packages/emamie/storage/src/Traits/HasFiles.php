<?php

namespace Emamie\Storage\Traits;

use Emamie\Storage\Models\File;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait HasFiles
{
    /**
     * Get all files for this model
     */
    public function files(): MorphMany
    {
        return $this->morphMany(File::class, 'fileable');
    }

    /**
     * Get files by category
     */
    public function filesByCategory(string $category): MorphMany
    {
        return $this->morphMany(File::class, 'fileable')
            ->where('category', $category);
    }

    /**
     * Get a single file by category (first one)
     */
    public function fileByCategory(string $category): ?File
    {
        return $this->filesByCategory($category)->first();
    }

    /**
     * Attach a file to this model
     */
    public function attachFile(File $file, ?string $category = null): File
    {
        $file->update([
            'fileable_type' => static::class,
            'fileable_id' => $this->getKey(),
            'category' => $category ?? $file->category,
        ]);

        return $file->fresh();
    }

    /**
     * Detach a file from this model
     */
    public function detachFile(string $fileId): bool
    {
        $file = File::find($fileId);
        
        if ($file && $file->fileable_type === static::class && $file->fileable_id === $this->getKey()) {
            $file->update([
                'fileable_type' => null,
                'fileable_id' => null,
            ]);
            return true;
        }

        return false;
    }

    /**
     * Delete all files for this model
     */
    public function deleteFiles(?string $category = null, bool $force = false): int
    {
        $query = $this->files();
        
        if ($category) {
            $query->where('category', $category);
        }

        if ($force) {
            foreach ($query->get() as $file) {
                \Illuminate\Support\Facades\Storage::disk($file->disk)->delete($file->path);
            }
            return $query->forceDelete();
        }

        return $query->delete();
    }
}
