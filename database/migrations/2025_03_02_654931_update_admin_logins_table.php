<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('admin_logins', function (Blueprint $table) {
            // Make iam_id nullable
            $table->string('iam_id')->nullable()->change();
            $table->uuid('admin_id')->nullable();

            $table->foreign('admin_id')->references('id')->on('admins')->onDelete('cascade');
            $table->enum('login_type', ['sso', 'mobile', 'username'])->default('sso')->index();
            // Drop columns
            $table->dropColumn(['username','firstname', 'lastname', 'codemelli', 'scope', 'grant_type']);
        });
    }

    public function down()
    {
        Schema::table('admin_logins', function (Blueprint $table) {
            // Revert iam_id to not nullable
            $table->dropForeign(['admin_id']);
            $table->dropColumn('admin_id');
            $table->dropColumn('login_type');
            $table->string('iam_id')->nullable(false)->change();

            // Recreate dropped columns
            $table->string('username')->index();
            $table->string('firstname');
            $table->string('lastname');
            $table->string('codemelli', 10)->nullable();
            $table->json('scope')->nullable();
            $table->enum('grant_type', ['authorization_code', 'refresh_token'])->default('authorization_code');
        });
    }

};
