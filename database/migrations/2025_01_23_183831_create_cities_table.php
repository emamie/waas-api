<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {

    public function up() {
        Schema::create('cities', function (Blueprint $table) {

            $table->increments('id');
            $table->unsignedInteger('province_id')->nullable();
            $table->unsignedInteger('county_id')->nullable();
            $table->string('title');

            $table->foreign('province_id')->references('id')->on('provinces')->onUpdate('restrict')->onDelete('restrict');

        });
    }

    public function down() {
        Schema::dropIfExists('cities');
    }

};
