<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Storage Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for file storage and upload management
    |
    */

    'database' => [
        'connection' => env('STORAGE_DB_CONNECTION', 'pgsql'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Default Storage Disk
    |--------------------------------------------------------------------------
    |
    | The default disk to use for file storage
    |
    */
    'disk' => env('STORAGE_DISK', 'public'),

    /*
    |--------------------------------------------------------------------------
    | Default Storage Directory
    |--------------------------------------------------------------------------
    |
    | The default directory within the disk to store files
    |
    */
    'directory' => env('STORAGE_DIRECTORY', 'files'),

    /*
    |--------------------------------------------------------------------------
    | Maximum File Size
    |--------------------------------------------------------------------------
    |
    | Maximum file size in kilobytes (KB)
    | Default: 10240 KB (10 MB)
    |
    */
    'max_file_size' => env('STORAGE_MAX_FILE_SIZE', 10240),

    /*
    |--------------------------------------------------------------------------
    | Maximum Bulk Files
    |--------------------------------------------------------------------------
    |
    | Maximum number of files that can be uploaded in a single bulk upload
    |
    */
    'max_bulk_files' => env('STORAGE_MAX_BULK_FILES', 10),

    /*
    |--------------------------------------------------------------------------
    | Allowed MIME Types
    |--------------------------------------------------------------------------
    |
    | List of allowed MIME types for file uploads
    |
    */
    'allowed_mimes' => [
        'image/jpeg',
        'image/png',
        'image/gif',
        'image/webp',
        'image/svg+xml',
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/vnd.ms-excel',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'text/plain',
        'text/csv',
    ],

    /*
    |--------------------------------------------------------------------------
    | User Model
    |--------------------------------------------------------------------------
    |
    | The user model class to use for tracking uploads
    |
    */
    'user_model' => env('STORAGE_USER_MODEL', 'App\Models\User'),

    /*
    |--------------------------------------------------------------------------
    | Store File ID in Entity
    |--------------------------------------------------------------------------
    |
    | When attaching files to entities, store file ID (true) or file URL (false)
    | in the entity's field
    |
    */
    'store_file_id_in_entity' => env('STORAGE_STORE_FILE_ID_IN_ENTITY', true),
];
