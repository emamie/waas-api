<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('shop_discounts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // Discount name
            $table->string('name')->comment('نام تخفیف');
            
            // Description
            $table->text('description')->nullable()->comment('توضیحات');
            
            // Type (percentage, fixed)
            $table->string('type')->default('percentage')->comment('نوع: percentage یا fixed');
            
            // Value
            $table->decimal('value', 15, 2)->comment('مقدار تخفیف');
            
            // Min purchase amount
            $table->decimal('min_purchase_amount', 15, 2)->nullable()->comment('حداقل مبلغ خرید');
            
            // Max discount amount
            $table->decimal('max_discount_amount', 15, 2)->nullable()->comment('حداکثر مبلغ تخفیف');
            
            // Start date
            $table->dateTime('start_date')->comment('تاریخ شروع');
            
            // End date
            $table->dateTime('end_date')->nullable()->comment('تاریخ پایان');
            
            // Status
            $table->boolean('is_active')->default(true)->index()->comment('فعال/غیرفعال');
            
            // Usage limit
            $table->integer('usage_limit')->nullable()->comment('حد مجاز استفاده');
            
            // Usage count
            $table->integer('usage_count')->default(0)->comment('تعداد استفاده شده');
            
            // Applicable to (all, categories, products)
            $table->string('applicable_to')->default('all')->comment('قابل اعمال بر: all, categories, products');
            
            // Applicable items (JSONB - array of IDs)
            $table->text('applicable_items')->nullable()->comment('آیتم‌های قابل اعمال (JSONB)');
            
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index(['name']);
            $table->index(['type', 'is_active']);
            $table->index(['start_date', 'end_date']);
        });
        
        // Convert text to JSONB and create GIN indexes for PostgreSQL
        if (config('database.default') === 'pgsql') {
            // Convert text column to jsonb
            DB::statement('ALTER TABLE shop_discounts ALTER COLUMN applicable_items TYPE jsonb USING applicable_items::jsonb');
            
            // Create GIN index for JSONB field
            DB::statement('CREATE INDEX shop_discounts_applicable_items_gin ON shop_discounts USING GIN (applicable_items)');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shop_discounts');
    }
};
