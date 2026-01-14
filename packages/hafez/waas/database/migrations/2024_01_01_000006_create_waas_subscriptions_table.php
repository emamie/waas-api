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
        if (!Schema::hasTable('waas_subscriptions')) {
            Schema::create('waas_subscriptions', function (Blueprint $table) {
                $table->uuid('id')->primary();
                
                // Title
                $table->string('title')->nullable()->comment('عنوان');
                
                // Description
                $table->text('description')->nullable()->comment('توضیحات');
                
                // Customer (Foreign Key)
                $table->uuid('customer_id')->nullable()->index()->comment('مشتری');
                
                // Plan (Foreign Key)
                $table->uuid('plan_id')->nullable()->index()->comment('پلن');
                
                // Duration in Days (Required)
                $table->integer('duration_days')->comment('مدت (روز)');
                
                // Site (Foreign Key) - nullable initially, can be set after site creation
                $table->uuid('site_id')->nullable()->index()->comment('سایت');
                
                // Start Date
                $table->date('start_date')->nullable()->comment('تاریخ شروع');
                
                // End Date
                $table->date('end_date')->nullable()->comment('تاریخ پایان');
                
                // Amount
                $table->decimal('amount', 15, 2)->nullable()->comment('مبلغ');
                
                // Payment Status
                $table->tinyInteger('payment_status')->default(1)->index()->comment('1: Pending (در انتظار پرداخت), 2: Paid (پرداخت شده), 3: Failed (ناموفق), 4: Refunded (بازگشت وجه)');
                
                // Active/Inactive
                $table->boolean('is_active')->default(true)->index()->comment('فعال/غیرفعال');
                
                $table->timestamps();
                $table->softDeletes();
                
                // Foreign Keys
                $table->foreign('customer_id')
                    ->references('id')
                    ->on('waas_customers')
                    ->onDelete('set null');
                
                $table->foreign('plan_id')
                    ->references('id')
                    ->on('waas_plans')
                    ->onDelete('set null');
                
                // Note: site_id foreign key constraint will be added after sites table exists
                // It's nullable and can be set after site creation
                
                // Indexes
                $table->index(['customer_id', 'is_active']);
                $table->index(['plan_id', 'is_active']);
                $table->index(['site_id', 'is_active']);
                $table->index(['payment_status', 'is_active']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('waas_subscriptions');
    }
};
