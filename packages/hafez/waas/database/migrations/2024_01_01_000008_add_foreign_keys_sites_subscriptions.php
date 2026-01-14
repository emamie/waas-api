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
        // Add foreign key constraint for site_id in subscriptions table
        if (Schema::hasTable('waas_subscriptions') && Schema::hasTable('waas_sites')) {
            try {
                Schema::table('waas_subscriptions', function (Blueprint $table) {
                    $table->foreign('site_id')
                        ->references('id')
                        ->on('waas_sites')
                        ->onDelete('set null');
                });
            } catch (\Exception $e) {
                // Foreign key might already exist, ignore
                if (strpos($e->getMessage(), 'already exists') === false) {
                    throw $e;
                }
            }
        }

        // Add foreign key constraint for subscription_id in sites table
        if (Schema::hasTable('waas_sites') && Schema::hasTable('waas_subscriptions')) {
            try {
                Schema::table('waas_sites', function (Blueprint $table) {
                    $table->foreign('subscription_id')
                        ->references('id')
                        ->on('waas_subscriptions')
                        ->onDelete('set null');
                });
            } catch (\Exception $e) {
                // Foreign key might already exist, ignore
                if (strpos($e->getMessage(), 'already exists') === false) {
                    throw $e;
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('waas_subscriptions')) {
            Schema::table('waas_subscriptions', function (Blueprint $table) {
                $table->dropForeign(['site_id']);
            });
        }

        if (Schema::hasTable('waas_sites')) {
            Schema::table('waas_sites', function (Blueprint $table) {
                $table->dropForeign(['subscription_id']);
            });
        }
    }
};
