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
        Schema::create('trader_sites', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('domain')->unique()->index();
            $table->uuid('owner_id')->index();
            $table->string('site_title');
            $table->boolean('is_main_domain')->default(false)->index();
            $table->timestamps();
            $table->softDeletes();

            // Index for main domain lookup
            $table->index(['is_main_domain', 'domain']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trader_sites');
    }
};

