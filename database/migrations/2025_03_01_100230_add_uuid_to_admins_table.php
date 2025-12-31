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
            $table->uuid('uuid')->after('id')->nullable(); // Make it nullable temporarily
        });

        // Generate UUIDs for existing records
        DB::table('admins')->get()->each(function ($row) {
            DB::table('admins')
                ->where('id', $row->id)
                ->update(['uuid' => (string) Str::uuid()]);
        });

        Schema::table('admins', function (Blueprint $table) {
            // Make UUID a unique primary identifier
            $table->integer('id')->change();
            $table->dropPrimary('id'); // Drop old primary key
            $table->uuid('uuid')->unique()->change(); // Change to unique, non-nullable
            $table->primary('uuid'); // Set as primary key
            $table->dropColumn('id'); // Drop the old `id` column if you no longer need it
        });

        Schema::table('admins', function (Blueprint $table) {
            $table->renameColumn('uuid', 'id');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->dropPrimary('id');
            $table->dropColumn('id');
            
        });

        Schema::table('admins', function (Blueprint $table) {
            $table->increments('id')->first();
        });
    }
};
