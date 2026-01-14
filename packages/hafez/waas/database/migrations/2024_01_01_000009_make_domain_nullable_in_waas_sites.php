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
        // Drop the existing unique constraint
        Schema::table('waas_sites', function (Blueprint $table) {
            $table->dropUnique(['subdomain', 'domain']);
        });

        // Make domain nullable using raw SQL
        DB::statement('ALTER TABLE waas_sites ALTER COLUMN domain DROP NOT NULL');

        // Create partial unique indexes
        // For sites with domain: subdomain + domain must be unique
        DB::statement('CREATE UNIQUE INDEX waas_sites_subdomain_domain_unique ON waas_sites (subdomain, domain) WHERE domain IS NOT NULL');
        
        // For sites without domain: subdomain must be unique among null domains
        DB::statement('CREATE UNIQUE INDEX waas_sites_subdomain_unique_null_domain ON waas_sites (subdomain) WHERE domain IS NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop partial indexes
        DB::statement('DROP INDEX IF EXISTS waas_sites_subdomain_domain_unique');
        DB::statement('DROP INDEX IF EXISTS waas_sites_subdomain_unique_null_domain');

        // Make domain not nullable again using raw SQL
        // First, set any null values to empty string or a default value
        DB::statement("UPDATE waas_sites SET domain = '' WHERE domain IS NULL");
        DB::statement('ALTER TABLE waas_sites ALTER COLUMN domain SET NOT NULL');
        
        // Restore the original unique constraint
        Schema::table('waas_sites', function (Blueprint $table) {
            $table->unique(['subdomain', 'domain']);
        });
    }
};
