<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->string('user')->nullable();
            $table->string('role');
            $table->string('email')->unique();
            $table->string('password');
            $table->timestamps();
        });

         DB::table('admins')->insert([
        'email' => 'admin@b2b.com',
        'password' => Hash::make('SuperSecurePassword'),
        'role' => 'super_admin',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admins');
    }
};
