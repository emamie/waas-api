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
        Schema::create('shop_categories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // Parent category (for multi-level categories)
            $table->uuid('parent_id')->nullable()->index()->comment('دسته بندی والد');
            
            // Category name
            $table->string('name')->comment('نام دسته بندی');
            
            // Slug for URL
            $table->string('slug')->unique()->comment('نامک (لینک صفحه)');
            
            // Description
            $table->text('description')->nullable()->comment('توضیحات');
            
            // Image
            $table->string('image')->nullable()->comment('تصویر دسته بندی');
            
            // Sort order
            $table->integer('sort_order')->default(0)->index()->comment('ترتیب نمایش');
            
            // Status
            $table->boolean('is_active')->default(true)->index()->comment('فعال/غیرفعال');
            
            // SEO fields
            $table->string('seo_title')->nullable()->comment('عنوان سئو');
            $table->text('seo_description')->nullable()->comment('توضیحات سئو');
            $table->string('seo_keywords')->nullable()->comment('کلمات کلیدی سئو');
            
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index(['name']);
            $table->index(['parent_id', 'is_active']);
        });
        
        // Add foreign key constraint after table creation (self-referential)
        Schema::table('shop_categories', function (Blueprint $table) {
            $table->foreign('parent_id')
                ->references('id')
                ->on('shop_categories')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shop_categories');
    }
};
