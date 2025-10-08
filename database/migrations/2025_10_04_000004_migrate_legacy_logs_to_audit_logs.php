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
        // Migrate existing logs to admin_audit_logs
        $logs = DB::table('logs')->orderBy('created_at')->get();
        
        foreach ($logs as $log) {
            DB::table('admin_audit_logs')->insert([
                'admin_id' => $log->actor_type === 'admin' ? $log->user_id : null,
                'user_id' => $log->actor_type === 'user' ? $log->user_id : null,
                'actor_type' => $log->actor_type ?? 'user',
                'action' => $log->action,
                'entity_type' => null, // Legacy logs don't have entity_type
                'entity_id' => null,   // Legacy logs don't have entity_id
                'old_values' => null,
                'new_values' => $log->description ? json_encode(['message' => $log->description]) : null,
                'description' => $log->description,
                'ip_address' => $log->ip_address,
                'user_agent' => $log->user_agent,
                'source' => $log->source ?? 'web',
                'created_at' => $log->created_at,
                'updated_at' => $log->created_at,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove migrated logs (those with description but no entity_type)
        DB::table('admin_audit_logs')
            ->whereNotNull('description')
            ->whereNull('entity_type')
            ->delete();
    }
};
