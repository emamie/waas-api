<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('storage_files', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name'); // Original filename
            $table->string('filename'); // Stored filename
            $table->string('path'); // Storage path
            $table->string('disk')->default('public'); // Storage disk
            $table->string('mime_type'); // MIME type
            $table->unsignedBigInteger('size'); // File size in bytes
            $table->string('extension'); // File extension
            
            // Polymorphic relationship to any entity
            $table->nullableMorphs('fileable'); // fileable_type, fileable_id
            
            // Additional metadata
            $table->string('category')->nullable(); // e.g., 'logo', 'avatar', 'document', 'image'
            $table->jsonb('metadata')->nullable(); // Additional metadata (JSONB for PostgreSQL)
            $table->integer('order')->default(0); // For ordering files
            
            // User tracking
            $table->uuid('uploaded_by')->nullable(); // User who uploaded
            
            $table->softDeletes();
            $table->timestamps();
            
            // Indexes
            // Note: nullableMorphs() already creates an index on fileable_type and fileable_id
            $table->index('category');
            $table->index('uploaded_by');
            $table->index('created_at');
            
            // GIN index for JSONB metadata (PostgreSQL)
            if (config('database.default') === 'pgsql') {
                $table->index('metadata', null, 'gin');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('storage_files');
    }
};
