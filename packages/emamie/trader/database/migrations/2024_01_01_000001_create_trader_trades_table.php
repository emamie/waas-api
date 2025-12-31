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
            $table->uuid('user_id')->index();
            $table->string('symbol', 50)->index();
            $table->smallInteger('type')->comment('1=Buy, 2=Sell');
            $table->smallInteger('status')->default(1)->index()->comment('1=Pending, 2=Active, 3=Completed, 4=Cancelled, 5=Failed');
            $table->decimal('quantity', 20, 8);
            $table->decimal('price', 20, 8);
            $table->decimal('total_amount', 20, 8);
            $table->decimal('fee', 20, 8)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Indexes for better query performance
            $table->index(['user_id', 'status']);
            $table->index(['symbol', 'type']);
            $table->index('created_at');
        });

        // Add foreign key constraint (optional, adjust based on your user model)
        // Schema::table('trader_trades', function (Blueprint $table) {
        //     $table->foreign('user_id')
        //           ->references('id')
        //           ->on('users')
        //           ->onDelete('cascade');
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trader_trades');
    }
};

