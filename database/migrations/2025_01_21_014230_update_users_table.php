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
        Schema::table('users', function (Blueprint $table) {

            // Add new columns
            $table->unsignedBigInteger('noor_id')->nullable()->unique();
            $table->unsignedTinyInteger('gender')->nullable()->index();
            $table->unsignedTinyInteger('status')->nullable()->index();
            $table->boolean('is_authenticated')->default(0);
            $table->string('nationality', 255)->default('IR');
            $table->string('father_name', 255)->nullable();
            $table->string('national_code', 255)->nullable()->index();
            $table->string('shenasnameh_number', 255)->nullable()->index();
            $table->date('birth_date')->nullable()->index();
            $table->unsignedInteger('city_id')->nullable()->index();
            $table->string('postal_code', 255)->nullable();
            $table->text('address')->nullable();
            $table->timestamp('deleted_at')->nullable()->index();
        });

        Schema::create('groups', function (Blueprint $table) {
            $table->id();
            $table->string('title', 500);
            $table->uuid('owner_id');
            $table->unsignedTinyInteger('type')->index();
            $table->unsignedTinyInteger('status')->index();
            $table->timestamps();
            
            $table->foreign('owner_id')->references('id')->on('users')->onDelete('cascade');

            // Indexes
            $table->index('owner_id');
        });

        Schema::create('roles_in_group', function (Blueprint $table) {
            $table->tinyIncrements('id');
            $table->string('title', 255);
            $table->boolean('is_active')->default(1);
            $table->unsignedTinyInteger('order_index')->default(100);
            $table->timestamps();
        });

        Schema::create('group_user', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('group_id');
            $table->uuid('user_id');
            $table->unsignedTinyInteger('role_id')->nullable();
            $table->dateTime('verified_at')->nullable();
            $table->unsignedBigInteger('verified_by')->nullable();
            $table->timestamp('deleted_at')->nullable();
            $table->timestamps();
            
            // Indexes
            $table->unique(['group_id', 'user_id']);
            $table->index('user_id');
            $table->index('verified_by');
            $table->index('role_id');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

        Schema::dropIfExists('group_user');

        Schema::dropIfExists('groups');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'noor_id', 'gender', 'status', 'is_authenticated', 'nationality', 'father_name', 
                'national_code', 'shenasnameh_number', 'birth_date', 'city_id', 'postal_code', 
                'address', 'deleted_at'
            ]);
            $table->renameColumn('firstname', 'firstname');
            $table->renameColumn('lastname', 'lastname');
        });
    }
};
