<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {

    public function up() {
        Schema::create('provinces', function (Blueprint $table) {

            $table->increments('id');
            $table->string('title');

        });
    }

    public function down() {
        Schema::dropIfExists('provinces');
    }

};
