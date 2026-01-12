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
        Schema::create('waas_customer_tag', function (Blueprint $table) {
            $table->uuid('customer_id');
            $table->uuid('tag_id');
            $table->timestamps();
            
            $table->primary(['customer_id', 'tag_id']);
            $table->foreign('customer_id')->references('id')->on('waas_customers')->onDelete('cascade');
            $table->foreign('tag_id')->references('id')->on('waas_customer_tags')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('waas_customer_tag');
    }
};

