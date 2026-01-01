<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * This migration enables Row Level Security (RLS) on trader_trades table
     * and creates policies for multi-tenant access control.
     */
    public function up(): void
    {
        // Enable RLS on trader_trades table
        DB::statement('ALTER TABLE trader_trades ENABLE ROW LEVEL SECURITY');

        // Drop existing policies if they exist (for idempotency)
        DB::statement('DROP POLICY IF EXISTS trader_trades_main_domain_policy ON trader_trades');
        DB::statement('DROP POLICY IF EXISTS trader_trades_tenant_policy ON trader_trades');

        // Policy for main domain: Allow all operations (no restrictions)
        // This policy allows users from the main domain to see ALL rows regardless of site_id
        // It checks if the current domain is the main domain
        DB::statement("
            CREATE POLICY trader_trades_main_domain_policy ON trader_trades
            FOR ALL
            USING (
                EXISTS (
                    SELECT 1 FROM trader_sites 
                    WHERE trader_sites.is_main_domain = true
                    AND trader_sites.domain = current_setting('app.current_domain', true)
                )
            )
            WITH CHECK (
                EXISTS (
                    SELECT 1 FROM trader_sites 
                    WHERE trader_sites.is_main_domain = true
                    AND trader_sites.domain = current_setting('app.current_domain', true)
                )
            )
        ");

        // Policy for tenant domains: Users can only see their own rows
        // This policy restricts access to rows where user_id matches the current user
        DB::statement("
            CREATE POLICY trader_trades_tenant_policy ON trader_trades
            FOR ALL
            USING (
                EXISTS (
                    SELECT 1 FROM trader_sites 
                    WHERE trader_sites.id = trader_trades.site_id 
                    AND trader_sites.is_main_domain = false
                    AND trader_sites.domain = current_setting('app.current_domain', true)
                    AND trader_trades.user_id::text = current_setting('app.current_user_id', true)
                )
            )
            WITH CHECK (
                EXISTS (
                    SELECT 1 FROM trader_sites 
                    WHERE trader_sites.id = trader_trades.site_id 
                    AND trader_sites.is_main_domain = false
                    AND trader_sites.domain = current_setting('app.current_domain', true)
                    AND trader_trades.user_id::text = current_setting('app.current_user_id', true)
                )
            )
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop policies
        DB::statement('DROP POLICY IF EXISTS trader_trades_main_domain_policy ON trader_trades');
        DB::statement('DROP POLICY IF EXISTS trader_trades_tenant_policy ON trader_trades');

        // Disable RLS
        DB::statement('ALTER TABLE trader_trades DISABLE ROW LEVEL SECURITY');
    }
};

