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
            $table->enum('industry', [
                'Manufacturing',
                'Technology',
                'Retail',
                'Wholesale',
                'Construction',
                'Healthcare',
                'Agriculture',
                'Transportation',
                'Food and Beverage',
                'Energy',
                'Financial Services',
                'Consulting',
                'Real Estate',
                'Telecommunications',
                'Other'
            ]);
            $table->string('role')->default('buyer');
            $table->string('companyname');
            $table->string('phone')->unique;
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('email')->unique();
            $table->string('password');
            $table->boolean('is_activated')->default(0);
            $table->timestamp('email_verified_at')->nullable();
            $table->boolean('is_approved')->default(false);
            $table->string('employee_code')->nullable()->unique();
            $table->foreignId('company_id')->nullable()->constrained('companies');
            // $table->rememberToken();
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        DB::statement('DROP EXTENSION IF EXISTS citext');

    }
};
