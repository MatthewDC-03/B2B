<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('logs', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id')->nullable();  // Actor ID
            $table->string('actor_type')->nullable();          // user, admin, api, etc.
            $table->string('actor_name')->nullable();          // Optional human-readable name

            $table->enum('action', [
                'login',
                'logout',
                'failed_login',
                'create',
                'update',
                'delete',
                'approve_user',
                'disapprove_user'
            ]);

            $table->text('description')->nullable();          // Extra info
            $table->ipAddress('ip_address')->nullable();       // Client IP
            $table->string('user_agent')->nullable();         // Browser/device
            $table->string('source')->default('web');         // web, api, mobile

            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('logs');
    }
};
