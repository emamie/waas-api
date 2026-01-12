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
        Schema::create('admin_logins', function (Blueprint $table) {
            $table->id();
            $table->string('iam_id')->nullable()->index();
            $table->uuid('admin_id')->nullable();
            $table->enum('login_type', ['sso', 'mobile', 'username', 'refresh_token'])->default('sso')->index();
            $table->string('ip_address', 45)->nullable(); // IP address of the admin (IPv4 or IPv6)
            $table->timestamps();

            $table->foreign('admin_id')->references('id')->on('admins')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('admin_logins', function (Blueprint $table) {
            $table->dropForeign(['admin_id']);
        });
        Schema::dropIfExists('admin_logins');
    }
};
