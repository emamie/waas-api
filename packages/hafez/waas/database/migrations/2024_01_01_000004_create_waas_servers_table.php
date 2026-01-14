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
        // Drop duplicate index if it exists (from previous partial migration)
        if (Schema::hasTable('waas_servers')) {
            $sm = Schema::getConnection()->getDoctrineSchemaManager();
            $doctrineTable = $sm->listTableDetails('waas_servers');
            if ($doctrineTable->hasIndex('waas_servers_ip_address_index')) {
                Schema::table('waas_servers', function (Blueprint $table) {
                    $table->dropIndex('waas_servers_ip_address_index');
                });
            }
        }
        
        if (!Schema::hasTable('waas_servers')) {
            Schema::create('waas_servers', function (Blueprint $table) {
                $table->uuid('id')->primary();
                
                // Title
                $table->string('title')->nullable()->comment('عنوان');
                
                // Description
                $table->text('description')->nullable()->comment('توضیحات');
                
                // Server Name (Required)
                $table->string('server_name')->comment('نام سرور');
                
                // IP Address (Required)
                $table->string('ip_address')->index()->comment('آی پی');
                
                // Datacenter (Required)
                $table->tinyInteger('datacenter')->comment('دیتاسنتر');
                
                // Connection Key (SSH key or similar)
                $table->text('connection_key')->nullable()->comment('کلید اتصال');
                
                // Upload File (File path)
                $table->string('upload_file')->nullable()->comment('آپلود فایل');
                
                // Status
                $table->tinyInteger('status')->default(1)->index()->comment('1: Active (فعال), 2: InActive (غیرفعال)');
                
                $table->timestamps();
                $table->softDeletes();
                
                // Indexes
                $table->index(['server_name']);
                $table->index(['datacenter', 'status']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('waas_servers');
    }
};
