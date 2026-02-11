<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('shop_payrolls');
        Schema::dropIfExists('shop_marketing_campaigns');
        Schema::dropIfExists('shop_loyalty_programs');
    }

    public function down(): void
    {
        // Tables are permanently removed - no rollback
    }
};
