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
        Schema::create('wallet_transactions', function (Blueprint $table) {
            $table->id();
            // --- [B2B Wallet Top-Up] Columns folded in for migrate:fresh ---
            $table->foreignId('wallet_id')->nullable()->constrained('wallets')->nullOnDelete();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            // Use higher precision for monetary amounts
            $table->decimal('amount', 15, 2);
            $table->enum('type', ['topup', 'payment', 'refund']);
            // Include 'pending' while keeping default as 'success' for backward compatibility
            $table->enum('status', ['success', 'failed', 'pending'])->default('success');
            $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();
            // Idempotency and traceability
            $table->string('reference')->nullable()->unique();
            $table->json('meta')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wallet_transactions');
    }
};
