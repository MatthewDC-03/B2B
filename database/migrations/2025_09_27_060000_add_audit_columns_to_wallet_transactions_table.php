<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wallet_transactions', function (Blueprint $table) {
            // Auditing balances
            $table->decimal('old_balance', 15, 2)->nullable()->after('amount');
            $table->decimal('new_balance', 15, 2)->nullable()->after('old_balance');
            // Actor (admin who processed, if any)
            if (Schema::hasTable('admins')) {
                $table->foreignId('action_by_admin_id')->nullable()->after('status')
                    ->constrained('admins')->nullOnDelete();
            } else {
                $table->unsignedBigInteger('action_by_admin_id')->nullable()->after('status');
            }
            // Optional remarks/notes
            $table->text('remarks')->nullable()->after('reference');

            // Helpful indexes
            $table->index(['user_id', 'type']);
            $table->index(['type', 'status']);
            $table->index(['created_at']);
        });
    }

    public function down(): void
    {
        Schema::table('wallet_transactions', function (Blueprint $table) {
            if (Schema::hasColumn('wallet_transactions', 'action_by_admin_id')) {
                // Drop FK if exists (safe for PostgreSQL/Laravel managed)
                try { $table->dropConstrainedForeignId('action_by_admin_id'); } catch (\Throwable $e) { $table->dropColumn('action_by_admin_id'); }
            }
            $table->dropColumn(['old_balance', 'new_balance']);
            if (Schema::hasColumn('wallet_transactions', 'remarks')) {
                $table->dropColumn('remarks');
            }
            // Drop indexes if present
            try { $table->dropIndex(['wallet_transactions_user_id_type_index']); } catch (\Throwable $e) {}
            try { $table->dropIndex(['wallet_transactions_type_status_index']); } catch (\Throwable $e) {}
            try { $table->dropIndex(['wallet_transactions_created_at_index']); } catch (\Throwable $e) {}
        });
    }
};
