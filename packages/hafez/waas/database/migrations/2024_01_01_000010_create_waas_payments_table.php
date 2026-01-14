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
        Schema::create('waas_payments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // Subscription (Foreign Key) - Required
            $table->uuid('subscription_id')->index()->comment('اشتراک');
            
            // Customer (Foreign Key) - Optional, can be derived from subscription
            $table->uuid('customer_id')->nullable()->index()->comment('مشتری');
            
            // Payment Method
            $table->tinyInteger('payment_method')->default(1)->index()->comment('روش پرداخت: 1: نقدی, 2: کارت به کارت, 3: زرین‌پال, 4: سامان, 5: ملت, 6: پارسیان, 7: پی‌آی‌آر, 8: آی‌دی پی, 9: نکست پی');
            
            // Amount
            $table->decimal('amount', 15, 2)->comment('مبلغ پرداخت');
            
            // Payment Status
            $table->tinyInteger('status')->default(1)->index()->comment('وضعیت پرداخت: 1: در انتظار پرداخت, 2: پرداخت شده, 3: ناموفق, 4: بازگشت وجه');
            
            // Transaction Reference (for gateways)
            $table->string('transaction_ref')->nullable()->index()->comment('شماره تراکنش / کد پیگیری');
            
            // Gateway Response (JSONB for storing gateway response data)
            $table->text('gateway_response')->nullable()->comment('پاسخ درگاه پرداخت');
            
            // Payment Date
            $table->timestamp('paid_at')->nullable()->comment('تاریخ و زمان پرداخت');
            
            // Description
            $table->text('description')->nullable()->comment('توضیحات');
            
            // Additional payment data (JSONB for flexible storage)
            // For cash: receipt number, payer name, etc.
            // For card_to_card: source card, destination card, tracking code, etc.
            $table->text('payment_data')->nullable()->comment('اطلاعات اضافی پرداخت');
            
            $table->timestamps();
            $table->softDeletes();
            
            // Foreign Keys
            $table->foreign('subscription_id')
                ->references('id')
                ->on('waas_subscriptions')
                ->onDelete('cascade');
            
            $table->foreign('customer_id')
                ->references('id')
                ->on('waas_customers')
                ->onDelete('set null');
            
            // Indexes
            $table->index(['subscription_id', 'status']);
            $table->index(['customer_id', 'status']);
            $table->index(['payment_method', 'status']);
            $table->index(['paid_at']);
        });
        
        // Convert text to JSONB and create GIN indexes for PostgreSQL
        if (config('database.default') === 'pgsql') {
            // Convert text columns to jsonb
            DB::statement('ALTER TABLE waas_payments ALTER COLUMN gateway_response TYPE jsonb USING gateway_response::jsonb');
            DB::statement('ALTER TABLE waas_payments ALTER COLUMN payment_data TYPE jsonb USING payment_data::jsonb');
            
            // Create GIN indexes for JSONB fields
            DB::statement('CREATE INDEX waas_payments_gateway_response_gin ON waas_payments USING GIN (gateway_response)');
            DB::statement('CREATE INDEX waas_payments_payment_data_gin ON waas_payments USING GIN (payment_data)');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('waas_payments');
    }
};
