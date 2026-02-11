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
        Schema::create('shop_transactions', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->string('transaction_number')->unique()->index()->comment('شماره تراکنش');
            $table->uuid('order_id')->index()->comment('شناسه سفارش');
            $table->string('payment_method')->comment('روش پرداخت');
            $table->decimal('amount', 15, 2)->comment('مبلغ');
            $table->string('status')->default('pending')->index()->comment('وضعیت');
            $table->string('transaction_reference')->nullable()->index()->comment('مرجع تراکنش');
            $table->text('gateway_response')->nullable()->comment('پاسخ درگاه (JSONB)');
            $table->dateTime('processed_at')->nullable()->comment('تاریخ پردازش');
            $table->dateTime('refunded_at')->nullable()->comment('تاریخ بازگشت وجه');
            $table->text('refund_reason')->nullable()->comment('دلیل بازگشت');
            $table->text('notes')->nullable()->comment('یادداشت‌ها');

            $table->timestamps();
            $table->softDeletes();

            $table->index(['order_id', 'status']);

            $table->foreign('order_id')
                ->references('id')
                ->on('shop_orders')
                ->onDelete('cascade');
        });

        if (config('database.default') === 'pgsql') {
            DB::statement('ALTER TABLE shop_transactions ALTER COLUMN gateway_response TYPE jsonb USING gateway_response::jsonb');
            DB::statement('CREATE INDEX shop_transactions_gateway_response_gin ON shop_transactions USING GIN (gateway_response)');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shop_transactions');
    }
};
