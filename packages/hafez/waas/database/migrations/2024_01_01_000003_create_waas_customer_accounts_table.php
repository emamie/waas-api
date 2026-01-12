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
        Schema::create('waas_customer_accounts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('customer_id')->index();
            $table->string('account_number')->unique()->comment('شماره حساب');
            $table->string('account_type')->nullable()->comment('نوع حساب');
            $table->string('bank_name')->nullable()->comment('نام بانک');
            $table->string('iban')->nullable()->comment('شماره شبا');
            $table->string('card_number')->nullable()->comment('شماره کارت');
            $table->boolean('is_default')->default(false)->comment('حساب پیش‌فرض');
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('customer_id')->references('id')->on('waas_customers')->onDelete('cascade');
            $table->index(['customer_id', 'is_default']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('waas_customer_accounts');
    }
};

