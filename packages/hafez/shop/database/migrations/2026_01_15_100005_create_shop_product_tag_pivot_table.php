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
        Schema::create('shop_product_tag_pivot', function (Blueprint $table) {
            $table->uuid('product_id');
            $table->uuid('product_tag_id');

            $table->foreign('product_id')
                ->references('id')
                ->on('shop_products')
                ->onDelete('cascade');

            $table->foreign('product_tag_id')
                ->references('id')
                ->on('shop_product_tags')
                ->onDelete('cascade');

            $table->primary(['product_id', 'product_tag_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shop_product_tag_pivot');
    }
};
