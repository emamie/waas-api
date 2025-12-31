<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('admin_logins', function (Blueprint $table) {
            $table->enum('login_type', ['sso', 'mobile', 'username', 'refresh_token'])->default('sso')->change();
        });
    }

    public function down()
    {
        Schema::table('admin_logins', function (Blueprint $table) {
            $table->enum('login_type', ['sso', 'mobile', 'username'])->default('sso')->change();
        });
    }
};

