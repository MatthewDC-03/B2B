<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // Unique order number
            $table->string('order_number')->unique();

            // Buyer & Seller (both are users)
            $table->foreignId('buyer_id')
                  ->constrained('users')
                  ->onDelete('cascade');
            $table->foreignId('seller_id')
                  ->constrained('users')
                  ->onDelete('cascade');


            $table->decimal('total_amount', 10, 2);

            $table->enum('status', ['pending', 'confirmed', 'rejected', 'cancelled'])->default('pending');

            // Optional fields
            $table->text('notes')->nullable();
            $table->timestamp('confirmed_at')->nullable();

            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
