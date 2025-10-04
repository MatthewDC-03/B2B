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
        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('type')->default('string'); // string, boolean, integer, json
            $table->string('group')->default('general'); // general, branding, email, storage
            $table->text('description')->nullable();
            $table->timestamps();

            $table->index('group');
        });

        // Insert default settings
        DB::table('system_settings')->insert([
            [
                'key' => 'site_name',
                'value' => 'B2B Platform',
                'type' => 'string',
                'group' => 'branding',
                'description' => 'Platform name displayed across the site',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'site_description',
                'value' => 'Your trusted B2B e-commerce platform',
                'type' => 'string',
                'group' => 'branding',
                'description' => 'Short description of the platform',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'admin_email',
                'value' => 'admin@b2b.com',
                'type' => 'string',
                'group' => 'general',
                'description' => 'Primary admin contact email',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'user_approval_required',
                'value' => 'true',
                'type' => 'boolean',
                'group' => 'general',
                'description' => 'Require admin approval for new user registrations',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'product_approval_required',
                'value' => 'false',
                'type' => 'boolean',
                'group' => 'general',
                'description' => 'Require admin approval for new product listings',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'max_product_images',
                'value' => '10',
                'type' => 'integer',
                'group' => 'storage',
                'description' => 'Maximum number of images per product',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('system_settings');
    }
};
