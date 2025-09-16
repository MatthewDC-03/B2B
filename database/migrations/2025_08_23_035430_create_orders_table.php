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
    Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // Unique order number (human-friendly PO/SO number)
            $table->string('order_number')->unique();

            // Buyer & Seller (both are users)
            $table->foreignId('buyer_id')
                  ->constrained('users')
                  ->onDelete('cascade');
            $table->foreignId('seller_id')
                  ->constrained('users')
                  ->onDelete('cascade');

            // Totals & Status
            $table->decimal('total_amount', 10,2);
            $table->enum('status', [
                'pending',    // buyer created PO
                'confirmed',  // supplier confirmed
                'paid',       // payment done
                'shipped',
                'completed',
                'cancelled'
            ])->default('pending');

            // Optional fields
            $table->text('notes')->nullable();
            $table->timestamp('confirmed_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
