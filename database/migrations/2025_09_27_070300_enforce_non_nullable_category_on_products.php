<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Ensure an 'Uncategorized' category exists and backfill NULL category_id
        $uncatId = DB::table('categories')->where('name', 'Uncategorized')->value('id');
        if (!$uncatId) {
            $uncatId = DB::table('categories')->insertGetId([
                'name' => 'Uncategorized',
                'parent_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        DB::table('products')->whereNull('category_id')->update(['category_id' => $uncatId]);

        // Now enforce NOT NULL on products.category_id
        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('category_id')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        // Revert to nullable category_id
        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('category_id')->nullable()->change();
        });
        // Do not delete the 'Uncategorized' category for safety
    }
};
