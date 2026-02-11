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
        Schema::create('shop_order_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // Order reference
            $table->uuid('order_id')->index()->comment('شناسه سفارش');
            
            // Product references
            $table->uuid('product_id')->index()->comment('شناسه محصول');
            $table->uuid('product_variant_id')->nullable()->index()->comment('شناسه واریانت محصول');
            
            // Snapshot data (at time of order)
            $table->string('product_name')->comment('نام محصول (در زمان سفارش)');
            $table->string('variant_name')->nullable()->comment('نام واریانت (در زمان سفارش)');
            $table->string('sku')->nullable()->comment('کد کالا');
            
            // Quantities and prices
            $table->integer('quantity')->default(1)->comment('تعداد');
            $table->decimal('unit_price', 15, 2)->comment('قیمت واحد');
            $table->decimal('discount_amount', 15, 2)->default(0)->comment('مبلغ تخفیف');
            $table->decimal('tax_amount', 15, 2)->default(0)->comment('مبلغ مالیات');
            $table->decimal('total_price', 15, 2)->comment('قیمت کل');
            
            // Notes
            $table->text('notes')->nullable()->comment('یادداشت‌ها');
            
            $table->timestamps();
            
            // Foreign keys
            $table->foreign('order_id')
                ->references('id')
                ->on('shop_orders')
                ->onDelete('cascade');
                
            $table->foreign('product_id')
                ->references('id')
                ->on('shop_products')
                ->onDelete('cascade');
                
            $table->foreign('product_variant_id')
                ->references('id')
                ->on('shop_product_variants')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shop_order_items');
    }
};
