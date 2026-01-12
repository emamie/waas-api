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
        Schema::create('admins', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('iam_id')->nullable()->index();
            $table->string('username')->unique();
            $table->string('firstname')->nullable();
            $table->string('lastname')->nullable();
            $table->string('codemelli', 10)->nullable();
            $table->json('scope')->nullable(); // List of permissions (roles)
            $table->string('password')->nullable();
            $table->string('mobile', 15)->unique()->nullable();
            $table->boolean('can_login_with_mobile')->default(false);
            $table->boolean('can_login_with_username')->default(false);
            $table->boolean('can_login_with_sso')->default(false);
            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admins');
    }
};
