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
        Schema::connection(config('trader.database.connection', 'pgsql'))
            ->table('trader_sites', function (Blueprint $table) {
                $table->text('main_slogan')->nullable()->after('site_title')->comment('شعار اصلی سایت');
                $table->text('sub_slogan')->nullable()->after('main_slogan')->comment('شعار فرعی سایت');
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection(config('trader.database.connection', 'pgsql'))
            ->table('trader_sites', function (Blueprint $table) {
                $table->dropColumn(['main_slogan', 'sub_slogan']);
            });
    }
};
