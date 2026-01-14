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
        // Change enum values for payment_method column
        DB::statement("ALTER TABLE orders MODIFY COLUMN payment_method ENUM('bank_transfer', 'e_wallet', 'credit_card', 'qris', 'virtual_account', 'cod')");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to original enum values
        DB::statement("ALTER TABLE orders MODIFY COLUMN payment_method ENUM('transfer', 'credit_card', 'e_wallet', 'cod')");
    }
};
