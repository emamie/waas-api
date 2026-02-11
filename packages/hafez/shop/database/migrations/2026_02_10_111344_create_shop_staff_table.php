<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shop_staff', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->string('first_name')->comment('نام');
            $table->string('last_name')->comment('نام خانوادگی');
            $table->string('email')->unique()->comment('ایمیل');
            $table->string('phone')->nullable()->comment('تلفن');
            $table->uuid('role_id')->index()->comment('شناسه نقش');
            $table->decimal('hourly_rate', 15, 2)->nullable()->comment('نرخ ساعتی');
            $table->string('status')->default('active')->index()->comment('وضعیت');
            $table->date('hire_date')->nullable()->comment('تاریخ استخدام');
            $table->date('termination_date')->nullable()->comment('تاریخ ترک کار');
            $table->string('employee_id')->unique()->nullable()->comment('کد پرسنلی');
            $table->text('address')->nullable()->comment('آدرس');
            $table->text('emergency_contact')->nullable()->comment('اطلاعات تماس اضطراری (JSONB)');
            $table->text('notes')->nullable()->comment('یادداشت‌ها');

            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'role_id']);

            $table->foreign('role_id')
                ->references('id')
                ->on('shop_roles')
                ->onDelete('restrict');
        });

        if (config('database.default') === 'pgsql') {
            DB::statement('ALTER TABLE shop_staff ALTER COLUMN emergency_contact TYPE jsonb USING emergency_contact::jsonb');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('shop_staff');
    }
};
