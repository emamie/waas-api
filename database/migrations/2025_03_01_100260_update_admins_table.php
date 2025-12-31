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
        Schema::table('admins', function (Blueprint $table) {
            $table->string('iam_id')->nullable()->change();
            $table->string('firstname')->nullable()->change();
            $table->string('lastname')->nullable()->change();

            $table->string('password')->nullable();
            $table->string('mobile', 15)->index()->nullable();
            $table->boolean('can_login_with_mobile')->default(false);
            $table->boolean('can_login_with_username')->default(false);
            $table->boolean('can_login_with_sso')->default(false);
            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
            $table->boolean('is_active')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->dropColumn('can_login_with_mobile');
            $table->dropColumn('can_login_with_username');
            $table->dropColumn('can_login_with_sso');
            $table->dropColumn('password');
            $table->dropColumn('mobile');
            $table->dropColumn('created_by');
            $table->dropColumn('updated_by');
            $table->dropColumn('is_active');
        });
    }
};
