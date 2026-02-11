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
        Schema::create('shop_invoices', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->string('invoice_number')->unique()->index()->comment('شماره فاکتور');
            $table->uuid('order_id')->unique()->index()->comment('شناسه سفارش');
            $table->string('status')->default('draft')->index()->comment('وضعیت');
            $table->date('due_date')->nullable()->comment('تاریخ سررسید');
            $table->dateTime('issued_at')->comment('تاریخ صدور');
            $table->dateTime('paid_at')->nullable()->comment('تاریخ پرداخت');
            $table->text('notes')->nullable()->comment('یادداشت‌ها');

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('order_id')
                ->references('id')
                ->on('shop_orders')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shop_invoices');
    }
};
