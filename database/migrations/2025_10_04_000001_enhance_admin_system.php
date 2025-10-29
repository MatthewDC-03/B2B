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
        // Add permissions column to admins table
        Schema::table('admins', function (Blueprint $table) {
            if (!Schema::hasColumn('admins', 'permissions')) {
                $table->json('permissions')->nullable()->after('role');
            }
            if (!Schema::hasColumn('admins', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('password');
            }
            if (!Schema::hasColumn('admins', 'last_login_at')) {
                $table->timestamp('last_login_at')->nullable()->after('is_active');
            }
        });

        // Create audit logs table for tracking admin actions
        if (!Schema::hasTable('admin_audit_logs')) {
            Schema::create('admin_audit_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('admin_id')->nullable()->constrained('admins')->onDelete('set null');
                $table->string('action'); // e.g., 'user.approved', 'product.deleted'
                $table->string('entity_type')->nullable(); // e.g., 'User', 'Product'
                $table->unsignedBigInteger('entity_id')->nullable();
                $table->json('old_values')->nullable();
                $table->json('new_values')->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->timestamps();

                // Indexes for performance
                $table->index(['admin_id', 'created_at']);
                $table->index(['entity_type', 'entity_id']);
                $table->index('action');
            });
        }

        // Add indexes to users table for admin queries
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasIndex('users', ['is_approved', 'created_at'])) {
                $table->index(['is_approved', 'created_at']);
            }
            if (!Schema::hasIndex('users', ['role', 'is_activated'])) {
                $table->index(['role', 'is_activated']);
            }
            if (!Schema::hasIndex('users', 'industry')) {
                $table->index('industry');
            }
        });

        // Add indexes to products table for admin queries
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasIndex('products', ['seller_id', 'created_at'])) {
                $table->index(['seller_id', 'created_at']);
            }
            if (!Schema::hasIndex('products', ['category_id', 'created_at'])) {
                $table->index(['category_id', 'created_at']);
            }
        });

        // Add indexes to orders table for admin queries
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasIndex('orders', ['status', 'created_at'])) {
                $table->index(['status', 'created_at']);
            }
            if (!Schema::hasIndex('orders', ['buyer_id', 'created_at'])) {
                $table->index(['buyer_id', 'created_at']);
            }
            if (!Schema::hasIndex('orders', ['seller_id', 'created_at'])) {
                $table->index(['seller_id', 'created_at']);
            }
        });

        // Add indexes to invoices table for admin queries
        Schema::table('invoices', function (Blueprint $table) {
            if (!Schema::hasIndex('invoices', ['status', 'created_at'])) {
                $table->index(['status', 'created_at']);
            }
        });

        // Add status column to users for deactivation
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'status')) {
                $table->enum('status', ['active', 'inactive', 'suspended'])->default('active')->after('is_approved');
            }
        });

        // Add moderation fields to products
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'is_approved')) {
                $table->boolean('is_approved')->default(true)->after('moq');
            }
            if (!Schema::hasColumn('products', 'moderation_notes')) {
                $table->text('moderation_notes')->nullable()->after('is_approved');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'moderation_notes')) {
                $table->dropColumn('moderation_notes');
            }
            if (Schema::hasColumn('products', 'is_approved')) {
                $table->dropColumn('is_approved');
            }
        });

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'status')) {
                $table->dropColumn('status');
            }
        });

        Schema::dropIfExists('admin_audit_logs');

        Schema::table('admins', function (Blueprint $table) {
            if (Schema::hasColumn('admins', 'last_login_at')) {
                $table->dropColumn('last_login_at');
            }
            if (Schema::hasColumn('admins', 'is_active')) {
                $table->dropColumn('is_active');
            }
            if (Schema::hasColumn('admins', 'permissions')) {
                $table->dropColumn('permissions');
            }
        });
    }
};
