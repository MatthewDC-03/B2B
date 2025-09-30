<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'address_json')) {
                $table->json('address_json')->nullable()->after('postal_code');
            }
        });
        // Create a GIN index for jsonb on PostgreSQL (json maps to jsonb on PG)
        try {
            DB::statement('CREATE INDEX IF NOT EXISTS users_address_json_gin ON users USING GIN (address_json)');
        } catch (\Throwable $e) {
            // Ignore if not supported (e.g., non-Postgres env)
        }
    }

    public function down(): void
    {
        // Drop index first (if exists)
        try {
            DB::statement('DROP INDEX IF EXISTS users_address_json_gin');
        } catch (\Throwable $e) {}

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'address_json')) {
                $table->dropColumn('address_json');
            }
        });
    }
};
