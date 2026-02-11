<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shop_roles', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->string('name')->unique()->comment('نام نقش');
            $table->string('display_name')->comment('نام نمایشی');
            $table->text('description')->nullable()->comment('توضیحات');
            $table->text('permissions')->nullable()->comment('دسترسی‌ها (JSONB)');
            $table->boolean('is_system')->default(false)->comment('نقش سیستمی');
            $table->boolean('is_active')->default(true)->comment('فعال');

            $table->timestamps();
            $table->softDeletes();

            $table->index(['name', 'is_active']);
        });

        if (config('database.default') === 'pgsql') {
            DB::statement('ALTER TABLE shop_roles ALTER COLUMN permissions TYPE jsonb USING permissions::jsonb');
            DB::statement('CREATE INDEX shop_roles_permissions_gin ON shop_roles USING GIN (permissions)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('shop_roles');
    }
};
