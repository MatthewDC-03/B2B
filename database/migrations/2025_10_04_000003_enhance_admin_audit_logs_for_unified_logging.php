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
        Schema::table('admin_audit_logs', function (Blueprint $table) {
            // Add user_id for user activity logging
            $table->unsignedBigInteger('user_id')->nullable()->after('admin_id');
            
            // Add actor_type to distinguish between admin and user actions
            $table->string('actor_type')->default('admin')->after('user_id');
            
            // Add description for free-form text (migrated from legacy logs)
            $table->text('description')->nullable()->after('new_values');
            
            // Add source to track where the action came from
            $table->string('source')->default('web')->after('user_agent');
            
            // Add index for user_id (no foreign key to allow orphaned logs)
            $table->index('user_id');
            
            // Add composite index for actor queries
            $table->index(['actor_type', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('admin_audit_logs', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
            $table->dropIndex(['actor_type', 'created_at']);
            $table->dropColumn(['user_id', 'actor_type', 'description', 'source']);
        });
    }
};
