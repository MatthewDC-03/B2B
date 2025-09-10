<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table){
            $table->id();
            $table->string('name');
            $table->foreignId('parent_id')->nullable()->constrained('categories')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seller_id')
                  ->constrained('users')
                  ->onDelete('cascade');

            $table->foreignId('category_id')
                ->nullable()
                ->constrained('categories')
                ->onDelete('set null');

            $table->string('sku')->unique();
            $table->string('name');
            $table->text('description')->nullable();

            $table->enum('pricing_type', ['base', 'tiered'])->default('base'); // NEW
            $table->decimal('price', 10, 2)->nullable();
            $table->integer('stock')->default(0);
            $table->unsignedInteger('units_sold')->default(0); // track sales
            $table->decimal('average_rating', 3, 2)->default(0); // e.g. 4.25 stars

            $table->string('unit_of_measure')->default('pcs');
            $table->unsignedInteger('moq')->default(1);

             // $table->unsignedInteger('lead_time_days')->nullable();

            $table->timestamps();
        });


        Schema::create('product_prices', function(Blueprint $table){
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->unsignedInteger('min_qty');
            $table->unsignedInteger('max_qty')->nullable();
            $table->decimal('price', 10, 2);
            $table->timestamps();
        });

        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->string('sku')->unique();
            $table->unsignedInteger('stock')->default(0);
            $table->decimal('price_adjustment', 10, 2)->default(0);
            $table->timestamps();
        });

      Schema::create('product_variant_attributes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_variant_id')->constrained()->onDelete('cascade');
            $table->foreignId('attribute_id')->constrained()->onDelete('cascade');
            $table->foreignId('attribute_value_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
