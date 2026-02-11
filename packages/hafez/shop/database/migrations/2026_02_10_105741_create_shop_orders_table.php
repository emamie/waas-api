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
        Schema::create('shop_orders', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // Order number (unique)
            $table->string('order_number')->unique()->index()->comment('شماره سفارش');
            
            // Customer and Staff
            $table->uuid('customer_id')->nullable()->index()->comment('شناسه مشتری');
            $table->uuid('staff_id')->nullable()->index()->comment('شناسه کارمند');
            
            // Status
            $table->string('status')->default('pending')->index()->comment('وضعیت سفارش');
            
            // Fulfillment type
            $table->string('fulfillment_type')->default('in_store')->comment('نوع تحویل');
            
            // Amounts
            $table->decimal('subtotal', 15, 2)->default(0)->comment('جمع کل');
            $table->decimal('tax_amount', 15, 2)->default(0)->comment('مبلغ مالیات');
            $table->decimal('discount_amount', 15, 2)->default(0)->comment('مبلغ تخفیف');
            $table->decimal('shipping_amount', 15, 2)->default(0)->comment('هزینه ارسال');
            $table->decimal('total_amount', 15, 2)->default(0)->comment('مبلغ کل');
            
            // Payment status
            $table->string('payment_status')->default('pending')->index()->comment('وضعیت پرداخت');
            
            // Addresses (JSONB)
            $table->text('shipping_address')->nullable()->comment('آدرس ارسال (JSONB)');
            $table->text('billing_address')->nullable()->comment('آدرس صورتحساب (JSONB)');
            
            // Notes
            $table->text('notes')->nullable()->comment('یادداشت‌ها');
            
            // Cancellation
            $table->dateTime('cancelled_at')->nullable()->comment('تاریخ لغو');
            $table->text('cancellation_reason')->nullable()->comment('دلیل لغو');
            
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index(['status', 'payment_status']);
            $table->index(['customer_id', 'status']);
            $table->index(['created_at']);
        });
        
        // Convert text to JSONB for PostgreSQL
        if (config('database.default') === 'pgsql') {
            DB::statement('ALTER TABLE shop_orders ALTER COLUMN shipping_address TYPE jsonb USING shipping_address::jsonb');
            DB::statement('ALTER TABLE shop_orders ALTER COLUMN billing_address TYPE jsonb USING billing_address::jsonb');
            
            DB::statement('CREATE INDEX shop_orders_shipping_address_gin ON shop_orders USING GIN (shipping_address)');
            DB::statement('CREATE INDEX shop_orders_billing_address_gin ON shop_orders USING GIN (billing_address)');
        }
        
        // Foreign keys (will be added after staff table is created)
        // Schema::table('shop_orders', function (Blueprint $table) {
        //     $table->foreign('customer_id')->references('id')->on('shop_customers')->onDelete('set null');
        //     $table->foreign('staff_id')->references('id')->on('shop_staff')->onDelete('set null');
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shop_orders');
    }
};
