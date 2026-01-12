<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('waas_customers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // Customer Type (Natural/Legal)
            $table->tinyInteger('type')->default(1)->comment('1: Natural (حقیقی), 2: Legal (حقوقی)');
            
            // Description
            $table->text('description')->nullable();
            
            // Names (Shared: نام for Natural, نام نماینده for Legal)
            $table->string('firstname')->nullable()->comment('نام / نام نماینده');
            
            // Names (Shared: نام خانوادگی for Natural, نام خانوادگی نماینده for Legal)
            $table->string('lastname')->nullable()->comment('نام خانوادگی / نام خانوادگی نماینده');
            
            // Business Name (For Legal persons: نام کسب و کار)
            $table->string('business_name')->nullable()->comment('نام کسب و کار');
            
            // Display Name (Required)
            $table->string('display_name')->comment('نام نمایشی');
            
            // Mobile Number (Shared: شماره موبایل for Natural, شماره موبایل نماینده for Legal)
            $table->string('mobile')->nullable()->index()->comment('شماره موبایل / شماره موبایل نماینده');
            
            // Authentication Methods (JSONB for PostgreSQL)
            // Note: Using text first, then altering to jsonb for PostgreSQL compatibility
            $table->text('authentication_methods')->nullable()->comment('روشهای احراز هویت');
            
            // Access Levels (JSONB for PostgreSQL)
            $table->text('access_levels')->nullable()->comment('سطوح دسترسی');
            
            // Password
            $table->string('password')->nullable();
            
            // Images
            $table->string('profile_image')->nullable()->comment('تصویر پروفایل / لوگو شرکت');
            
            // Identification Numbers
            $table->string('national_code')->nullable()->index()->comment('کدملی / شناسه ملی');
            $table->string('economic_code')->nullable()->comment('کد اقتصادی');
            $table->string('birth_certificate_number')->nullable()->comment('شماره شناسنامه / شماره ثبت');
            
            // Location
            $table->string('country')->nullable()->comment('کشور');
            $table->unsignedBigInteger('province_id')->nullable()->index()->comment('استان');
            $table->unsignedBigInteger('city_id')->nullable()->index()->comment('شهر');
            $table->text('address')->nullable()->comment('آدرس');
            $table->string('postal_code')->nullable()->comment('کدپستی');
            
            // Contact Information
            $table->string('phone')->nullable()->comment('شماره تلفن');
            $table->string('email')->nullable()->index()->comment('ایمیل');
            $table->string('website')->nullable()->comment('وب سایت');
            
            // Dates
            $table->date('birth_date')->nullable()->comment('تاریخ تولد / تاریخ تاسیس شرکت');
            $table->date('membership_date')->nullable()->comment('تاریخ عضویت');
            
            // Status
            $table->tinyInteger('status')->default(1)->index()->comment('1: Active, 2: InActive');
            
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index(['type', 'status']);
            $table->index(['display_name']);
        });
        
        // Convert text to JSONB and create GIN indexes for PostgreSQL
        if (config('database.default') === 'pgsql') {
            // Convert text columns to jsonb
            DB::statement('ALTER TABLE waas_customers ALTER COLUMN authentication_methods TYPE jsonb USING authentication_methods::jsonb');
            DB::statement('ALTER TABLE waas_customers ALTER COLUMN access_levels TYPE jsonb USING access_levels::jsonb');
            
            // Create GIN indexes for JSONB fields
            DB::statement('CREATE INDEX waas_customers_authentication_methods_gin ON waas_customers USING GIN (authentication_methods)');
            DB::statement('CREATE INDEX waas_customers_access_levels_gin ON waas_customers USING GIN (access_levels)');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('waas_customers');
    }
};

