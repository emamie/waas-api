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
        Schema::create('trader_trades', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('site_id');
            $table->uuid('user_id');
            $table->string('symbol');
            $table->smallInteger('type'); // 1: Buy, 2: Sell
            $table->smallInteger('status')->default(1); // 1: Pending, 2: Active, 3: Completed, 4: Cancelled, 5: Failed
            $table->decimal('quantity', 18, 8);
            $table->decimal('price', 18, 8);
            $table->decimal('total_amount', 18, 8);
            $table->decimal('fee', 18, 8)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('site_id')
                ->references('id')
                ->on('trader_sites')
                ->onDelete('cascade');

            $table->index(['site_id', 'user_id']);
            $table->index('symbol');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trader_trades');
    }
};
