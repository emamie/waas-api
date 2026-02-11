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
        Schema::create('shop_product_variants', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->uuid('product_id')->index()->comment('شناسه محصول');
            $table->string('name')->comment('نام (مثلاً Small, Large)');
            $table->decimal('price', 15, 2)->default(0)->comment('قیمت');
            $table->integer('stock_quantity')->default(0)->comment('موجودی انبار');
            $table->string('sku')->nullable()->index()->comment('کد کالا');

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('product_id')
                ->references('id')
                ->on('shop_products')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shop_product_variants');
    }
};
