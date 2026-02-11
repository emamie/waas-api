<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shop_orders', function (Blueprint $table) {
            $table->foreign('customer_id')
                ->references('id')
                ->on('shop_customers')
                ->onDelete('set null');

            $table->foreign('staff_id')
                ->references('id')
                ->on('shop_staff')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('shop_orders', function (Blueprint $table) {
            $table->dropForeign(['customer_id']);
            $table->dropForeign(['staff_id']);
        });
    }
};
