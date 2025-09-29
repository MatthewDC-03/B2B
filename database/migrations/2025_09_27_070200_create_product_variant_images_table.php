<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_variant_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_variant_id')->constrained('product_variants')->onDelete('cascade');
            $table->string('image_url');
            $table->boolean('is_primary')->default(false);
            $table->timestamps();
        });

        // Ensure only one primary image per variant (partial unique index)
        DB::statement("CREATE UNIQUE INDEX IF NOT EXISTS product_variant_images_primary_unique ON product_variant_images (product_variant_id) WHERE is_primary = true;");
    }

    public function down(): void
    {
        DB::statement("DROP INDEX IF EXISTS product_variant_images_primary_unique;");
        Schema::dropIfExists('product_variant_images');
    }
};
