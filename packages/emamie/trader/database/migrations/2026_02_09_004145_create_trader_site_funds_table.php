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
        Schema::create('trader_site_funds', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('site_id');
            $table->integer('etf_id');
            $table->string('title');
            $table->smallInteger('type'); // 1: Tether, 2: Gold, 3: Bitcoin
            $table->smallInteger('status')->default(1); // 1: Active, 2: Inactive, 3: ComingSoon
            $table->smallInteger('display_order');
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('site_id')
                ->references('id')
                ->on('trader_sites')
                ->onDelete('cascade');

            // Indexes
            $table->index('site_id');
            $table->index('display_order');
            $table->index(['site_id', 'status']);
            $table->index(['site_id', 'type']);

            // Unique constraint: display_order must be unique per site
            $table->unique(['site_id', 'display_order']);
        });

        // Add check constraint to limit max 4 funds per site
        // Note: PostgreSQL check constraints can't directly count rows, so we'll handle this in application logic
        // But we can add a constraint to ensure display_order is between 1 and 4
        DB::statement('ALTER TABLE trader_site_funds ADD CONSTRAINT check_display_order_range CHECK (display_order >= 1 AND display_order <= 4)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trader_site_funds');
    }
};
