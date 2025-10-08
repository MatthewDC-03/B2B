<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * DEPRECATED: This migration creates the legacy 'logs' table.
 * 
 * This table has been replaced by 'admin_audit_logs' which provides:
 * - Unified logging for both admin and user activities
 * - Better change tracking (old_values/new_values)
 * - Entity-level tracking
 * - Observer-based automatic logging
 * 
 * Legacy data was migrated via: 2025_10_04_000004_migrate_legacy_logs_to_audit_logs.php
 * 
 * This migration is kept for rollback compatibility only.
 * New projects should use admin_audit_logs exclusively.
 */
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
