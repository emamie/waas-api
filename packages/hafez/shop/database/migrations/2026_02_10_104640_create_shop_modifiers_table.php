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
        Schema::create('shop_modifiers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // Modifier name
            $table->string('name')->comment('نام مودفایر');
            
            // Display name
            $table->string('display_name')->nullable()->comment('نام نمایشی');
            
            // Description
            $table->text('description')->nullable()->comment('توضیحات');
            
            // Type (addon, optional)
            $table->string('type')->default('addon')->comment('نوع: addon یا optional');
            
            // Price
            $table->decimal('price', 15, 2)->default(0)->comment('قیمت');
            
            // Status
            $table->boolean('is_active')->default(true)->index()->comment('فعال/غیرفعال');
            
            // Sort order
            $table->integer('sort_order')->default(0)->index()->comment('ترتیب نمایش');
            
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index(['name']);
            $table->index(['type', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shop_modifiers');
    }
};
