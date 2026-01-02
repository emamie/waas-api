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
        Schema::table('trader_sites', function (Blueprint $table) {
            $table->string('primary_complementary_color', 20)->nullable()->after('primary_color');
            $table->string('secondary_complementary_color', 20)->nullable()->after('secondary_color');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trader_sites', function (Blueprint $table) {
            $table->dropColumn(['primary_complementary_color', 'secondary_complementary_color']);
        });
    }
};

