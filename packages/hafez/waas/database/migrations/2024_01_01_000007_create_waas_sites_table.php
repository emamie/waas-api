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
        if (!Schema::hasTable('waas_sites')) {
            Schema::create('waas_sites', function (Blueprint $table) {
                $table->uuid('id')->primary();
                
                // Title
                $table->string('title')->nullable()->comment('عنوان');
                
                // Description
                $table->text('description')->nullable()->comment('توضیحات');
                
                // Site Title (Required)
                $table->string('site_title')->comment('عنوان سایت');
                
                // Subdomain (Required)
                $table->string('subdomain')->index()->comment('زیردامنه');
                
                // Domain (Required)
                $table->string('domain')->index()->comment('دامنه');
                
                // Customer (Foreign Key)
                $table->uuid('customer_id')->nullable()->index()->comment('مشتری');
                
                // Subscription (Foreign Key, Readonly)
                $table->uuid('subscription_id')->nullable()->index()->comment('اشتراک');
                
                // Status
                $table->tinyInteger('status')->default(1)->index()->comment('1: Under Construction (در حال ساخت), 2: Active (فعال), 3: Suspended (معلق)');
                
                $table->timestamps();
                $table->softDeletes();
                
                // Foreign Keys
                $table->foreign('customer_id')
                    ->references('id')
                    ->on('waas_customers')
                    ->onDelete('set null');
                
                // Note: subscription_id foreign key constraint will be added after subscriptions table exists
                // It's readonly and set by the system, so we'll add it in a separate migration if needed
                
                // Indexes
                $table->index(['customer_id', 'status']);
                $table->index(['subdomain', 'domain']);
                $table->unique(['subdomain', 'domain']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('waas_sites');
    }
};
