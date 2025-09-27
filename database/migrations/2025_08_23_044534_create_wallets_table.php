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
        Schema::create('wallets', function (Blueprint $table) {
            $table->id();
            // --- [B2B Wallet Top-Up] Ensure one wallet per user and desired defaults ---
            $table->foreignId('user_id')
                  ->unique() // one wallet per user
                  ->constrained('users')
                  ->onDelete('cascade');
            // Use higher precision for money values
            $table->decimal('balance', 15, 2)->default(0);
            // Default currency code
            $table->string('currency', 10)->default('PHP');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wallets');
    }
};
