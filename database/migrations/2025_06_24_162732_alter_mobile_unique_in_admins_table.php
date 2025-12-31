<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterMobileUniqueInAdminsTable extends Migration
{
    public function up()
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->dropIndex(['mobile']); // Drop existing index if present
            $table->string('mobile', 15)->unique()->nullable()->change(); // Make it unique
        });
    }

    public function down()
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->dropUnique(['mobile']);
            $table->string('mobile', 15)->index()->nullable()->change();
        });
    }
}

