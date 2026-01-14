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
        // Drop duplicate indexes if they exist (from previous partial migration)
        if (Schema::hasTable('waas_plans')) {
            $sm = Schema::getConnection()->getDoctrineSchemaManager();
            $doctrineTable = $sm->listTableDetails('waas_plans');
            
            if ($doctrineTable->hasIndex('waas_plans_status_index')) {
                Schema::table('waas_plans', function (Blueprint $table) {
                    $table->dropIndex('waas_plans_status_index');
                });
            }
            if ($doctrineTable->hasIndex('waas_plans_plan_name_index')) {
                Schema::table('waas_plans', function (Blueprint $table) {
                    $table->dropIndex('waas_plans_plan_name_index');
                });
            }
        }
        
        if (!Schema::hasTable('waas_plans')) {
            Schema::create('waas_plans', function (Blueprint $table) {
                $table->uuid('id')->primary();
                
                // Title
                $table->string('title')->nullable()->comment('عنوان');
                
                // Description
                $table->text('description')->nullable()->comment('توضیحات');
                
                // Plan Name (Required)
                $table->string('plan_name')->comment('نام پلن');
                
                // Plan Logo (Required, File path)
                $table->string('plan_logo')->comment('لوگو پلن');
                
                // Prices
                $table->decimal('price_30_days', 15, 2)->nullable()->comment('قیمت ۳۰ روزه');
                $table->decimal('price_90_days', 15, 2)->nullable()->comment('قیمت ۹۰ روزه');
                $table->decimal('price_180_days', 15, 2)->nullable()->comment('قیمت ۱۸۰ روزه');
                $table->decimal('price_365_days', 15, 2)->nullable()->comment('قیمت ۳۶۵ روز');
                
                // Status
                $table->tinyInteger('status')->default(1)->comment('1: Active (فعال), 2: InActive (غیرفعال)');
                
                $table->timestamps();
                $table->softDeletes();
                
                // Indexes
                $table->index(['plan_name']);
                $table->index(['status']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('waas_plans');
    }
};
