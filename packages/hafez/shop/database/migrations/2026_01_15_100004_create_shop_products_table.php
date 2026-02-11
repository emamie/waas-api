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
        Schema::create('shop_products', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->string('name')->comment('نام محصول');
            $table->text('description')->nullable()->comment('توضیحات');
            $table->string('sku')->nullable()->index()->comment('کد کالا');
            $table->uuid('category_id')->nullable()->index()->comment('شناسه دسته‌بندی');
            $table->uuid('unit_id')->nullable()->index()->comment('شناسه واحد');
            $table->decimal('tax_rate', 5, 2)->default(0)->comment('نرخ مالیات');
            $table->string('image_url')->nullable()->comment('آدرس تصویر');
            $table->boolean('track_inventory')->default(true)->comment('ردیابی موجودی');

            $table->timestamps();
            $table->softDeletes();

            $table->index(['name']);
            $table->index(['category_id', 'deleted_at']);

            $table->foreign('category_id')
                ->references('id')
                ->on('shop_categories')
                ->onDelete('set null');

            $table->foreign('unit_id')
                ->references('id')
                ->on('shop_units')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shop_products');
    }
};
