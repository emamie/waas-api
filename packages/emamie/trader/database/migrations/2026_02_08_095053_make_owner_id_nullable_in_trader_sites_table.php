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
        // Use raw SQL to alter column (works for PostgreSQL)
        \DB::statement('ALTER TABLE trader_sites ALTER COLUMN owner_id DROP NOT NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Use raw SQL to alter column back
        \DB::statement('ALTER TABLE trader_sites ALTER COLUMN owner_id SET NOT NULL');
    }
};
