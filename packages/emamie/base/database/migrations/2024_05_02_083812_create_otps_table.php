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
        Schema::create('otps', function (Blueprint $table) {
            $table->id();
            $table->string('mobile', length: 20)->index();
            $table->string('code', length: 6)->index();
            $table->boolean('is_verify')->default(0)->index();
            $table->string('project')->nullable();
            $table->string('device')->nullable();
            $table->string('ip', length: 45)->index(); // The correct maximum IPv6 string length, therefore, is 45 --> ABCD:ABCD:ABCD:ABCD:ABCD:ABCD:192.168.158.190
            $table->unsignedSmallInteger('hit')->default(0);
            $table->timestamp('expire_at', precision: 0)->nullable()->index();
            $table->timestamps();

            $table->index(['mobile', 'code']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('otps');
    }
};
