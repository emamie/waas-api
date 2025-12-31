<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdminLoginsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('admin_logins', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->string('iam_id')->index();
            $table->string('username')->index();
            $table->string('firstname');
            $table->string('lastname');
            $table->string('codemelli', 10)->nullable();
            $table->json('scope')->nullable(); // List of permissions (roles)
            $table->enum('grant_type', ['authorization_code', 'refresh_token'])->default('authorization_code');
            $table->string('ip_address', 45)->nullable(); // IP address of the admin (IPv4 or IPv6)
            $table->timestamps(); // Laravel's created_at and updated_at fields
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('admin_logins');
    }
}
