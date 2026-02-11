<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shop_timecards', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->uuid('staff_id')->index()->comment('شناسه کارمند');
            $table->dateTime('clock_in_at')->comment('زمان ورود');
            $table->dateTime('clock_out_at')->nullable()->comment('زمان خروج');
            $table->integer('break_duration')->default(0)->comment('مدت استراحت (دقیقه)');
            $table->decimal('total_hours', 8, 2)->nullable()->comment('مجموع ساعت');
            $table->string('status')->default('clocked_in')->index()->comment('وضعیت');
            $table->uuid('approved_by')->nullable()->index()->comment('تأیید توسط');
            $table->dateTime('approved_at')->nullable()->comment('تاریخ تأیید');
            $table->text('notes')->nullable()->comment('یادداشت‌ها');

            $table->timestamps();

            $table->index(['staff_id', 'clock_in_at']);

            $table->foreign('staff_id')
                ->references('id')
                ->on('shop_staff')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shop_timecards');
    }
};
