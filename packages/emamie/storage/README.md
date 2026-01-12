# Emamie Storage Package

A comprehensive Laravel 12 package for shared file upload and storage management with support for single and bulk operations, polymorphic relationships, and entity field updates.

## Features

- ✅ Single file upload
- ✅ Bulk file upload
- ✅ File metadata updates (single and bulk)
- ✅ File deletion (single and bulk, soft delete support)
- ✅ Polymorphic relationships to any entity
- ✅ Automatic entity field updates when files are attached
- ✅ File categorization
- ✅ Metadata storage (JSONB)
- ✅ UUID primary keys
- ✅ Soft deletes
- ✅ OpenAPI/Swagger documentation
- ✅ Repository pattern
- ✅ Service layer architecture
- ✅ HasFiles trait for easy file management

## Installation

### Step 1: Install via Composer

The package is already registered in the main `composer.json` as a path repository. Run:

```bash
composer install
```

### Step 2: Publish Configuration (Optional)

```bash
php artisan vendor:publish --tag=storage-config
```

### Step 3: Run Migrations

```bash
php artisan migrate
```

## Configuration

After publishing the configuration file, you can customize settings in `config/storage.php`:

```php
return [
    'disk' => env('STORAGE_DISK', 'public'),
    'directory' => env('STORAGE_DIRECTORY', 'files'),
    'max_file_size' => env('STORAGE_MAX_FILE_SIZE', 10240), // KB
    'max_bulk_files' => env('STORAGE_MAX_BULK_FILES', 10),
    'allowed_mimes' => [...],
    'store_file_id_in_entity' => env('STORAGE_STORE_FILE_ID_IN_ENTITY', true),
];
```

## Usage

### API Endpoints

All endpoints are prefixed with `/api/storage/admin/v1/files`:

#### Upload Single File
```
POST /api/storage/admin/v1/files/upload
Content-Type: multipart/form-data

file: (file)
fileable_type: (optional) e.g., "App\Models\User"
fileable_id: (optional) UUID
category: (optional) e.g., "logo"
metadata: (optional) JSON object
field_name: (optional) Field name in entity to update
```

#### Bulk Upload Files
```
POST /api/storage/admin/v1/files/bulk-upload
Content-Type: multipart/form-data

files[]: (file)
files[]: (file)
fileable_type: (optional)
fileable_id: (optional)
category: (optional)
metadata: (optional)
```

#### Get Files List
```
GET /api/storage/admin/v1/files?page=1&per_page=15&fileable_type=App\Models\User&fileable_id={uuid}&category=logo
```

#### Get Single File
```
GET /api/storage/admin/v1/files/{id}
```

#### Update File
```
PUT /api/storage/admin/v1/files/{id}
Content-Type: application/json

{
    "name": "New File Name",
    "category": "logo",
    "metadata": {"key": "value"},
    "order": 1,
    "fileable_type": "App\Models\User",
    "fileable_id": "{uuid}",
    "field_name": "logo_id"
}
```

#### Bulk Update Files
```
POST /api/storage/admin/v1/files/bulk-update
Content-Type: application/json

{
    "files": [
        {
            "id": "{uuid}",
            "name": "File 1",
            "category": "gallery",
            "order": 1
        },
        {
            "id": "{uuid}",
            "name": "File 2",
            "order": 2
        }
    ]
}
```

#### Delete File
```
DELETE /api/storage/admin/v1/files/{id}?force=false
```

#### Bulk Delete Files
```
POST /api/storage/admin/v1/files/bulk-delete
Content-Type: application/json

{
    "ids": ["{uuid1}", "{uuid2}"],
    "force": false
}
```

#### Get Files by Entity
```
GET /api/storage/admin/v1/files/by-entity/{fileable_type}/{fileable_id}?category=logo
```

### Using the HasFiles Trait

Add the `HasFiles` trait to your models to easily manage files:

```php
use Emamie\Storage\Traits\HasFiles;

class User extends Model
{
    use HasFiles;
    
    // Now you can use:
    // $user->files()
    // $user->filesByCategory('avatar')
    // $user->fileByCategory('avatar')
    // $user->attachFile($file, 'avatar')
    // $user->detachFile($fileId)
    // $user->deleteFiles('avatar', $force = false)
}
```

### Programmatic Usage

#### Upload a File

```php
use Emamie\Storage\Services\Contracts\FileServiceInterface;

$fileService = app(FileServiceInterface::class);

// Upload single file
$file = $fileService->uploadFile(
    $uploadedFile,
    'App\Models\User',
    $userId,
    'avatar',
    ['description' => 'User avatar']
);

// Upload multiple files
$files = $fileService->uploadFiles(
    [$file1, $file2, $file3],
    'App\Models\User',
    $userId,
    'gallery'
);
```

#### Attach File to Entity and Update Entity Field

```php
// This will attach the file to the entity AND update the entity's field
$file = $fileService->attachFileToEntity(
    $fileId,
    'App\Models\User',
    $userId,
    'avatar_id' // Field name in User model
);
```

#### Update File Metadata

```php
$file = $fileService->updateFile($fileId, [
    'name' => 'New Name',
    'category' => 'logo',
    'metadata' => ['key' => 'value'],
    'order' => 1,
]);
```

#### Delete Files

```php
// Soft delete
$fileService->deleteFile($fileId);

// Force delete (permanently removes file from disk)
$fileService->deleteFile($fileId, true);

// Bulk delete
$fileService->deleteFiles([$id1, $id2, $id3]);
```

## Database Schema

The `storage_files` table includes:

- `id` (UUID, primary key)
- `name` (original filename)
- `filename` (stored filename)
- `path` (storage path)
- `disk` (storage disk)
- `mime_type`
- `size` (bytes)
- `extension`
- `fileable_type` (polymorphic)
- `fileable_id` (polymorphic)
- `category`
- `metadata` (JSONB)
- `order`
- `uploaded_by` (UUID)
- `created_at`, `updated_at`, `deleted_at`

## Examples

### Example 1: Upload Logo for Site

```php
// Via API
POST /api/storage/admin/v1/files/upload
{
    "file": (file),
    "fileable_type": "Emamie\\Trader\\Models\\Site",
    "fileable_id": "{site-uuid}",
    "category": "logo",
    "field_name": "logo"
}

// This will:
// 1. Upload the file
// 2. Create a File record
// 3. Attach it to the Site
// 4. Update Site->logo field with file ID or URL
```

### Example 2: Upload Multiple Gallery Images

```php
// Via API
POST /api/storage/admin/v1/files/bulk-upload
{
    "files[]": (file1),
    "files[]": (file2),
    "files[]": (file3),
    "fileable_type": "App\\Models\\Product",
    "fileable_id": "{product-uuid}",
    "category": "gallery"
}
```

### Example 3: Update Entity Field After Upload

```php
// Upload file first
$file = $fileService->uploadFile($uploadedFile);

// Then attach to entity and update field
$fileService->attachFileToEntity(
    $file->id,
    'App\Models\User',
    $userId,
    'profile_image_id'
);
```

## Response Format

All endpoints return responses in this format:

```json
{
    "status": "success",
    "data": {
        "id": "uuid",
        "name": "original-name.jpg",
        "filename": "stored-filename.jpg",
        "url": "http://example.com/storage/files/...",
        "mime_type": "image/jpeg",
        "size": 102400,
        "human_readable_size": "100 KB",
        "extension": "jpg",
        "category": "logo",
        "metadata": {"key": "value"},
        "order": 0,
        "fileable_type": "App\\Models\\User",
        "fileable_id": "uuid",
        "uploaded_by": "uuid",
        "created_at": "2025-01-10T12:00:00Z",
        "updated_at": "2025-01-10T12:00:00Z"
    },
    "message": "File uploaded successfully"
}
```

## Security

- File uploads are validated by MIME type and size
- Files are stored with UUID filenames to prevent conflicts
- Soft deletes allow recovery of accidentally deleted files
- Force delete permanently removes files from disk

## License

MIT
