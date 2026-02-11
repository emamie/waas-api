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
        Schema::create('shop_units', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->string('name')->comment('نام واحد');
            $table->string('symbol')->comment('نماد (مثلاً ea, kg)');
            $table->integer('precision')->default(2)->comment('تعداد رقم اعشار');

            $table->timestamps();
            $table->softDeletes();

            $table->index(['name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shop_units');
    }
};
