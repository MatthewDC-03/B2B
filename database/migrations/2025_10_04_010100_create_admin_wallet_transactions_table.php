<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin_wallet_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('admin_wallet_id');
            $table->decimal('amount', 15, 2);
            $table->decimal('old_balance', 15, 2);
            $table->decimal('new_balance', 15, 2);
            $table->string('type', 32)->default('fee_credit'); // only fee credits are logged
            $table->string('status', 32)->default('success');
            $table->unsignedBigInteger('order_id')->nullable();
            $table->unsignedBigInteger('invoice_id')->nullable();
            $table->string('reference')->unique();
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->foreign('admin_wallet_id')->references('id')->on('admin_wallets')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_wallet_transactions');
    }
};
