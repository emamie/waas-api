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
        Schema::create('admin_admin_role', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->text('description')->nullable();
            $table->uuid('admin_id');
            $table->uuid('admin_role_id');
            $table->uuid('department_id');
            $table->string('language_code', 2)->index();
            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
            $table->timestamps();

            $table->foreign('admin_id')->references('id')->on('admins')->onDelete('cascade');
            $table->foreign('admin_role_id')->references('id')->on('admin_roles')->onDelete('cascade');
            // Note: Foreign key to departments table will be added by the service package
            // $table->foreign('department_id')->references('id')->on('departments')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('admin_admin_role', function (Blueprint $table) {
            $table->dropForeign(['admin_id']);
            $table->dropForeign(['admin_role_id']);
        });
        Schema::dropIfExists('admin_admin_role');
    }
};
