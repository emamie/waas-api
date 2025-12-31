<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Step 1: Add admin-specific columns to users table (only if they don't exist)
        Schema::table('users', function (Blueprint $table) {
            // Admin-specific fields - check if they exist first
            if (!Schema::hasColumn('users', 'iam_id')) {
                $table->string('iam_id')->nullable()->index()->after('id');
            }
            if (!Schema::hasColumn('users', 'username')) {
                $table->string('username')->nullable()->unique()->index()->after('iam_id');
            }
            if (!Schema::hasColumn('users', 'codemelli')) {
                $table->string('codemelli', 10)->nullable()->after('lastname');
            }
            if (!Schema::hasColumn('users', 'scope')) {
                $table->json('scope')->nullable()->after('codemelli');
            }
            if (!Schema::hasColumn('users', 'can_login_with_mobile')) {
                $table->boolean('can_login_with_mobile')->default(false)->after('scope');
            }
            if (!Schema::hasColumn('users', 'can_login_with_username')) {
                $table->boolean('can_login_with_username')->default(false)->after('can_login_with_mobile');
            }
            if (!Schema::hasColumn('users', 'can_login_with_sso')) {
                $table->boolean('can_login_with_sso')->default(true)->after('can_login_with_username');
            }
            if (!Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('can_login_with_sso');
            }
            if (!Schema::hasColumn('users', 'created_by')) {
                $table->uuid('created_by')->nullable()->after('is_active');
            }
            if (!Schema::hasColumn('users', 'updated_by')) {
                $table->uuid('updated_by')->nullable()->after('created_by');
            }
            if (!Schema::hasColumn('users', 'user_type')) {
                $table->enum('user_type', ['user', 'admin'])->default('user')->index()->after('updated_by');
            }
        });

        // Step 2: Update admin mobile numbers with the provided data
        $this->updateAdminMobileNumbers();

        // Step 3: Migrate existing admin data to users table
        $this->migrateAdminData();

        // Step 4: Verify admin data exists in users table before updating foreign keys
        // Note: This step is optional and can be run separately if needed
        // $this->verifyAdminDataExists();

        // Step 5: Update foreign key references to point to users table but keep admin_id column names
        // Note: This step is optional and can be run separately if needed
        $this->updateForeignKeys();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop the added columns
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'iam_id', 'username', 'codemelli', 'scope', 'can_login_with_mobile',
                'can_login_with_username', 'can_login_with_sso', 'is_active',
                'created_by', 'updated_by', 'user_type'
            ]);
        });

        // Revert foreign key changes
        $this->revertForeignKeys();
    }

    /**
     * Migrate admin data to users table
     */
    private function migrateAdminData(): void
    {
        // Check if admins table exists and has data
        if (!Schema::hasTable('admins')) {
            // No admins table, nothing to migrate
            return;
        }
        
        // Get all admins from the admins table
        $admins = DB::table('admins')->get();
        
        if ($admins->isEmpty()) {
            // No admins to migrate
            return;
        }
        
        // Debug: Log the migration process
        \Log::info("Starting admin migration. Found {$admins->count()} admins to migrate.");
        
        foreach ($admins as $admin) {
            // Debug: Log each admin being processed
            \Log::info("Processing admin: ID={$admin->id}, Username={$admin->username}, Mobile={$admin->mobile}");
            
            // Check if user already exists with same ID, username, or mobile
            $existingUser = DB::table('users')
                ->where('id', $admin->id)
                ->orWhere('username', $admin->username)
                ->orWhere('mobile', $admin->mobile)
                ->first();

            if ($existingUser) {
                // Update existing user with admin data
                \Log::info("Updating existing user: ID={$existingUser->id}");
                DB::table('users')
                    ->where('id', $existingUser->id)
                    ->update([
                        'iam_id' => $admin->iam_id,
                        'username' => $admin->username,
                        'firstname' => $admin->firstname,
                        'lastname' => $admin->lastname,
                        'national_code' => $admin->codemelli,
                        'scope' => $admin->scope,
                        'can_login_with_mobile' => $admin->can_login_with_mobile,
                        'can_login_with_username' => $admin->can_login_with_username,
                        'can_login_with_sso' => $admin->can_login_with_sso,
                        'is_active' => $admin->is_active,
                        'user_type' => 'admin',
                        'created_by' => $admin->created_by,
                        'updated_by' => $admin->updated_by,
                        'updated_at' => now(),
                    ]);
            } else {
                \Log::info("Creating new user for admin: ID={$admin->id}");
                // Create new user from admin data
                // Ensure admin ID is a valid UUID
                $userId = $admin->id;
                if (is_numeric($userId) || !preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $userId)) {
                    // Generate a new UUID if the admin ID is not valid
                    $userId = (string) Str::uuid();
                }
                
                DB::table('users')->insert([
                    'id' => $userId,
                    'iam_id' => $admin->iam_id,
                    'username' => $admin->username,
                    'firstname' => $admin->firstname,
                    'lastname' => $admin->lastname,
                    'mobile' => $admin->mobile ?: null, // Handle empty mobile
                    'national_code' => $admin->codemelli,
                    'scope' => $admin->scope,
                    'password' => $admin->password,
                    'can_login_with_mobile' => $admin->can_login_with_mobile,
                    'can_login_with_username' => $admin->can_login_with_username,
                    'can_login_with_sso' => $admin->can_login_with_sso,
                    'is_active' => $admin->is_active,
                    'user_type' => 'admin',
                    'created_by' => $admin->created_by,
                    'updated_by' => $admin->updated_by,
                    'created_at' => $admin->created_at,
                    'updated_at' => $admin->updated_at,
                ]);
            }
        }
        
        // Debug: Log the completion of migration
        $finalCount = DB::table('users')->where('user_type', 'admin')->count();
        \Log::info("Admin migration completed. Final admin user count: {$finalCount}");
    }

    /**
     * Update admin mobile numbers with the provided data
     */
    private function updateAdminMobileNumbers(): void
    {
        // Check if admins table exists
        if (!Schema::hasTable('admins')) {
            return;
        }

        // Admin mobile number mapping
        $adminMobileMapping = [
            '0945859155' => '09223468425', // Amin Amanpour
            '0921288875' => '09150325254', // حسین مصلی
            '0921526563' => '09104964383', // صادق محمدنیا
            '0923448012' => '09386602935', // سید مهدی اکبری
            '0922623619' => '09105007035', // محمد حسین یگانه
            '5229882409' => '09156497884', // سید عبدالله محمودزاده
            '0944869076' => '09155053583', // Alireza Taghvaee Abrishami
            '0946116105' => '09151089133', // Hasan SHabrangi Emamie
        ];

        \Log::info("Starting admin mobile number update. Found " . count($adminMobileMapping) . " admins to update.");

        foreach ($adminMobileMapping as $username => $mobile) {
            $admin = DB::table('admins')->where('username', $username)->first();
            
            if ($admin) {
                DB::table('admins')
                    ->where('username', $username)
                    ->update(['mobile' => $mobile]);
                
                \Log::info("Updated admin {$username} with mobile: " . ($mobile ?: 'null'));
            } else {
                \Log::warning("Admin with username {$username} not found in admins table");
            }
        }

        \Log::info("Admin mobile number update completed.");
    }

    /**
     * Verify that admin data exists in users table before updating foreign keys
     */
    private function verifyAdminDataExists(): void
    {
        // Check if admins table exists
        if (!Schema::hasTable('admins')) {
            // No admins table, nothing to verify
            return;
        }
        
        $adminCount = DB::table('admins')->count();
        
        if ($adminCount === 0) {
            // No admins to verify
            return;
        }
        
        $adminUserCount = DB::table('users')->where('user_type', 'admin')->count();
        
        if ($adminCount !== $adminUserCount) {
            throw new Exception("Admin data migration failed. Expected {$adminCount} admin users, but found {$adminUserCount}.");
        }
        
        // Also verify that all admin_id values in related tables exist in users table
        $this->verifyForeignKeyData();
    }

    /**
     * Verify that all admin_id values in related tables exist in users table
     */
    private function verifyForeignKeyData(): void
    {
        if (Schema::hasTable('service_super_admins')) {
            $count = DB::table('service_super_admins')->count();
            if ($count > 0) {
                $invalidIds = DB::table('service_super_admins as ssa')
                    ->leftJoin('users as u', 'ssa.admin_id', '=', 'u.id')
                    ->whereNull('u.id')
                    ->pluck('ssa.admin_id');
                
                if ($invalidIds->isNotEmpty()) {
                    throw new Exception("Found invalid admin_id values in service_super_admins: " . $invalidIds->implode(', '));
                }
            }
        }

        if (Schema::hasTable('admin_admin_role')) {
            $count = DB::table('admin_admin_role')->count();
            if ($count > 0) {
                $invalidIds = DB::table('admin_admin_role as aar')
                    ->leftJoin('users as u', 'aar.admin_id', '=', 'u.id')
                    ->whereNull('u.id')
                    ->pluck('aar.admin_id');
                
                if ($invalidIds->isNotEmpty()) {
                    throw new Exception("Found invalid admin_id values in admin_admin_role: " . $invalidIds->implode(', '));
                }
            }
        }

        if (Schema::hasTable('admin_logins')) {
            $count = DB::table('admin_logins')->count();
            if ($count > 0) {
                // Only check records that have non-empty admin_id values
                $invalidIds = DB::table('admin_logins as al')
                    ->leftJoin('users as u', 'al.admin_id', '=', 'u.id')
                    ->whereNotNull('al.admin_id')
                    ->where('al.admin_id', '!=', '')
                    ->whereNull('u.id')
                    ->pluck('al.admin_id');
                
                if ($invalidIds->isNotEmpty()) {
                    throw new Exception("Found invalid admin_id values in admin_logins: " . $invalidIds->implode(', '));
                }
            }
        }
    }

    /**
     * Update foreign key references to point to users table but keep admin_id column names
     */
    private function updateForeignKeys(): void
    {
        // Temporarily disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        // Update service_super_admins table - keep admin_id column but point to users table
        if (Schema::hasTable('service_super_admins')) {
            $this->updateTableForeignKey('service_super_admins', 'admin_id');
        }

        // Update admin_admin_role table - keep admin_id column but point to users table
        if (Schema::hasTable('admin_admin_role')) {
            $this->updateTableForeignKey('admin_admin_role', 'admin_id');
        }

        // Update admin_logins table - keep admin_id column but point to users table
        if (Schema::hasTable('admin_logins')) {
            $this->updateTableForeignKey('admin_logins', 'admin_id');
        }

        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }

    /**
     * Helper method to safely update foreign key constraints
     */
    private function updateTableForeignKey(string $tableName, string $columnName): void
    {
        try {
            // Get the current foreign key constraint name
            $foreignKeys = $this->getTableForeignKeys($tableName, $columnName);
            
            if (!empty($foreignKeys)) {
                // Drop existing foreign key if it exists
                Schema::table($tableName, function (Blueprint $table) use ($foreignKeys) {
                    foreach ($foreignKeys as $foreignKey) {
                        $table->dropForeign($foreignKey);
                    }
                });
            }
            
            // Add new foreign key constraint
            Schema::table($tableName, function (Blueprint $table) use ($columnName) {
                $table->foreign($columnName)->references('id')->on('users')->onDelete('cascade');
            });
            
            \Log::info("Successfully updated foreign key for table {$tableName}.{$columnName}");
        } catch (Exception $e) {
            \Log::warning("Could not update foreign key for table {$tableName}.{$columnName}: " . $e->getMessage());
        }
    }

    /**
     * Get foreign key constraint names for a table and column
     */
    private function getTableForeignKeys(string $tableName, string $columnName): array
    {
        $foreignKeys = [];
        
        try {
            $constraints = DB::select("
                SELECT CONSTRAINT_NAME 
                FROM information_schema.KEY_COLUMN_USAGE 
                WHERE TABLE_SCHEMA = DATABASE() 
                AND TABLE_NAME = ? 
                AND COLUMN_NAME = ? 
                AND REFERENCED_TABLE_NAME IS NOT NULL
            ", [$tableName, $columnName]);
            
            foreach ($constraints as $constraint) {
                $foreignKeys[] = $constraint->CONSTRAINT_NAME;
            }
        } catch (Exception $e) {
            \Log::warning("Could not get foreign key constraints for {$tableName}.{$columnName}: " . $e->getMessage());
        }
        
        return $foreignKeys;
    }

    /**
     * Revert foreign key changes back to admins table
     */
    private function revertForeignKeys(): void
    {
        // Revert service_super_admins table back to admins table
        if (Schema::hasTable('service_super_admins')) {
            Schema::table('service_super_admins', function (Blueprint $table) {
                $table->dropForeign(['admin_id']);
                $table->foreign('admin_id')->references('id')->on('users')->onDelete('cascade');
            });
        }

        // Revert admin_admin_role table back to admins table
        if (Schema::hasTable('admin_admin_role')) {
            Schema::table('admin_admin_role', function (Blueprint $table) {
                $table->dropForeign(['admin_id']);
                $table->foreign('admin_id')->references('id')->on('users')->onDelete('cascade');
            });
        }

        // Revert admin_logins table back to admins table
        if (Schema::hasTable('admin_logins')) {
            Schema::table('admin_logins', function (Blueprint $table) {
                $table->dropForeign(['admin_id']);
                $table->foreign('admin_id')->references('id')->on('users')->onDelete('cascade');
            });
        }
    }
};
