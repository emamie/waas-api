<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Makes the unique constraint deferrable so reordering can update multiple rows
     * without violating the constraint during the update.
     */
    public function up(): void
    {
        $connection = config('trader.database.connection', 'pgsql');

        DB::connection($connection)->statement(
            'ALTER TABLE trader_site_funds DROP CONSTRAINT IF EXISTS trader_site_funds_site_id_display_order_unique'
        );

        DB::connection($connection)->statement(
            'ALTER TABLE trader_site_funds ADD CONSTRAINT trader_site_funds_site_id_display_order_unique ' .
            'UNIQUE (site_id, display_order) DEFERRABLE INITIALLY DEFERRED'
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $connection = config('trader.database.connection', 'pgsql');

        DB::connection($connection)->statement(
            'ALTER TABLE trader_site_funds DROP CONSTRAINT IF EXISTS trader_site_funds_site_id_display_order_unique'
        );

        DB::connection($connection)->statement(
            'ALTER TABLE trader_site_funds ADD CONSTRAINT trader_site_funds_site_id_display_order_unique ' .
            'UNIQUE (site_id, display_order)'
        );
    }
};
