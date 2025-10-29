<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * This migration removes the foreign key constraint on user_id
     * to allow logging even when users are deleted or don't exist yet.
     */
    public function up(): void
    {
        // Check if the foreign key exists and drop it
        $foreignKeyExists = DB::select("
            SELECT constraint_name 
            FROM information_schema.table_constraints 
            WHERE table_name = 'admin_audit_logs' 
            AND constraint_type = 'FOREIGN KEY' 
            AND constraint_name = 'admin_audit_logs_user_id_foreign'
        ");

        if (!empty($foreignKeyExists)) {
            Schema::table('admin_audit_logs', function (Blueprint $table) {
                $table->dropForeign(['user_id']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Optionally re-add the foreign key (not recommended for audit logs)
        // Schema::table('admin_audit_logs', function (Blueprint $table) {
        //     $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        // });
    }
};
