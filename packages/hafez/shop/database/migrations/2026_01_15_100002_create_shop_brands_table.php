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
        Schema::create('shop_brands', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->string('name')->comment('نام برند');
            $table->string('slug')->unique()->comment('نامک (لینک صفحه)');
            $table->text('description')->nullable()->comment('توضیحات');
            $table->string('logo')->nullable()->comment('لوگو');
            $table->integer('sort_order')->default(0)->index()->comment('ترتیب نمایش');
            $table->boolean('is_active')->default(true)->index()->comment('فعال/غیرفعال');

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
        Schema::dropIfExists('shop_brands');
    }
};
