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
          Schema::create('invoice_items', function (Blueprint $table) {
        $table->id();
        $table->foreignId('invoice_id')->constrained('invoices')->onDelete('cascade');
        $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
        $table->string('description')->nullable();
        $table->decimal('unit_price', 10, 2);
        $table->integer('quantity');
        $table->decimal('total_price', 12, 2);
        $table->timestamps();

        // $table->id();
        //     $table->foreignId('invoice_id')->constrained()->onDelete('cascade');
        //     $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
        //     $table->string('description');
        //     $table->decimal('unit_price', 10, 2);
        //     $table->integer('quantity');
        //     $table->decimal('total_price', 10, 2);
        //     $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoice_items');
    }
};
