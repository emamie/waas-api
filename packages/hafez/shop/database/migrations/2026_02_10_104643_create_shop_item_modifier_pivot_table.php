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
        Schema::create('shop_item_modifier_pivot', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // Foreign keys
            $table->uuid('product_id')->index()->comment('شناسه محصول');
            $table->uuid('modifier_id')->index()->comment('شناسه مودفایر');
            
            // Is required
            $table->boolean('is_required')->default(false)->comment('اجباری است یا خیر');
            
            // Sort order
            $table->integer('sort_order')->default(0)->comment('ترتیب نمایش');
            
            $table->timestamps();
            
            // Unique constraint
            $table->unique(['product_id', 'modifier_id']);
            
            // Foreign key constraints
            $table->foreign('product_id')
                ->references('id')
                ->on('shop_products')
                ->onDelete('cascade');
                
            $table->foreign('modifier_id')
                ->references('id')
                ->on('shop_modifiers')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shop_item_modifier_pivot');
    }
};
