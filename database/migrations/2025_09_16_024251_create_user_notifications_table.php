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
    Schema::create('user_notifications', function (Blueprint $table) {
        $table->uuid('id')->primary();
        $table->foreignId('user_id')
              ->constrained()
              ->onDelete('cascade');
        $table->string('type');        // 'order', 'payment', 'system'
        $table->string('title');       // short title
        $table->text('message');       // detailed message
        $table->boolean('is_read')->default(false);
        $table->jsonb('data')->nullable(); // extra info (order_id, etc.)
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_notifications');
    }
};
