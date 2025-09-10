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
        DB::statement('CREATE EXTENSION IF NOT EXISTS "uuid-ossp";');

        Schema::create('users', callback: function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->default(DB::raw('uuid_generate_v4()'));
            $table->string('industry');
            $table->string('role')->default('buyer');
            $table->string('companyname');
            $table->string('phone')->unique();
            $table->string('email')->unique();
            $table->string('password');
            $table->boolean('is_activated')->default(0);
            $table->timestamp('email_verified_at')->nullable();
            $table->boolean('is_approved')->default(false);
            //for Company Profile

            // $table->string('address')->nullable();
            $table->foreignId('country_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('state_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('city_id')->nullable()->constrained()->onDelete('set null');
            $table->string('street_address')->nullable(); // e.g. "123 Main St, Suite 200"
            $table->string('postal_code')->nullable();
            $table->integer('company_id')->unique()->nullable();
            // $table->rememberToken();
            $table->timestamps();
        });

        Schema::table('users', function(Blueprint $table){
              if (!Schema::hasColumn('users', 'logo_path')) {
                $table->string('logo_path')->nullable();
            }
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
{
    // First, drop column if it exists
    if (Schema::hasTable('users')) {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'logo_path')) {
                $table->dropColumn('logo_path');
            }
        });
    }

    // Then drop the table
    Schema::dropIfExists('users');

    // Drop extension
    DB::statement('DROP EXTENSION IF EXISTS citext');
}

};
