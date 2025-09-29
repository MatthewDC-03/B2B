<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Products table alterations
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'slug')) {
                $table->string('slug')->nullable()->unique()->after('name');
            }
            if (!Schema::hasColumn('products', 'status')) {
                $table->string('status')->default('draft')->after('description');
            }
            if (!Schema::hasColumn('products', 'deleted_at')) {
                $table->softDeletes();
            }
            // Make stock nullable to support variant-only products
            $table->integer('stock')->nullable()->change();
        });

        // Add CHECK constraints for status, price, stock, moq (PostgreSQL)
        // Use IF NOT EXISTS patterns via exception handling for idempotency
        DB::statement("DO $$ BEGIN IF NOT EXISTS (SELECT 1 FROM pg_constraint WHERE conname = 'products_status_check') THEN ALTER TABLE products ADD CONSTRAINT products_status_check CHECK (status IN ('draft','published','archived')); END IF; END $$;");
        DB::statement("DO $$ BEGIN IF NOT EXISTS (SELECT 1 FROM pg_constraint WHERE conname = 'products_price_check') THEN ALTER TABLE products ADD CONSTRAINT products_price_check CHECK (price IS NULL OR price > 0); END IF; END $$;");
        DB::statement("DO $$ BEGIN IF NOT EXISTS (SELECT 1 FROM pg_constraint WHERE conname = 'products_stock_check') THEN ALTER TABLE products ADD CONSTRAINT products_stock_check CHECK (stock IS NULL OR stock >= 0); END IF; END $$;");
        DB::statement("DO $$ BEGIN IF NOT EXISTS (SELECT 1 FROM pg_constraint WHERE conname = 'products_moq_check') THEN ALTER TABLE products ADD CONSTRAINT products_moq_check CHECK (moq >= 1); END IF; END $$;");

        // Product variants table alterations
        Schema::table('product_variants', function (Blueprint $table) {
            if (!Schema::hasColumn('product_variants', 'option_key')) {
                $table->string('option_key')->nullable()->after('sku');
            }
            if (!Schema::hasColumn('product_variants', 'deleted_at')) {
                $table->softDeletes();
            }
        });

        // CHECK constraints for variants
        DB::statement("DO $$ BEGIN IF NOT EXISTS (SELECT 1 FROM pg_constraint WHERE conname = 'product_variants_stock_check') THEN ALTER TABLE product_variants ADD CONSTRAINT product_variants_stock_check CHECK (stock >= 0); END IF; END $$;");
        DB::statement("DO $$ BEGIN IF NOT EXISTS (SELECT 1 FROM pg_constraint WHERE conname = 'product_variants_price_adj_check') THEN ALTER TABLE product_variants ADD CONSTRAINT product_variants_price_adj_check CHECK (price_adjustment >= 0); END IF; END $$;");

        // Unique prevention for duplicate attribute combinations via (product_id, option_key) unique partial index
        DB::statement("CREATE UNIQUE INDEX IF NOT EXISTS product_variants_product_id_option_key_unique ON product_variants (product_id, option_key) WHERE option_key IS NOT NULL;");

        // Ensure unique per attribute within a variant
        DB::statement("CREATE UNIQUE INDEX IF NOT EXISTS product_variant_attributes_unique_variant_attribute ON product_variant_attributes (product_variant_id, attribute_id);");
    }

    public function down(): void
    {
        // Drop partial index and checks (where possible)
        DB::statement("DROP INDEX IF EXISTS product_variants_product_id_option_key_unique;");
        DB::statement("DROP INDEX IF EXISTS product_variant_attributes_unique_variant_attribute;");

        // Remove constraints (PostgreSQL only)
        DB::statement("DO $$ BEGIN IF EXISTS (SELECT 1 FROM pg_constraint WHERE conname = 'products_status_check') THEN ALTER TABLE products DROP CONSTRAINT products_status_check; END IF; END $$;");
        DB::statement("DO $$ BEGIN IF EXISTS (SELECT 1 FROM pg_constraint WHERE conname = 'products_price_check') THEN ALTER TABLE products DROP CONSTRAINT products_price_check; END IF; END $$;");
        DB::statement("DO $$ BEGIN IF EXISTS (SELECT 1 FROM pg_constraint WHERE conname = 'products_stock_check') THEN ALTER TABLE products DROP CONSTRAINT products_stock_check; END IF; END $$;");
        DB::statement("DO $$ BEGIN IF EXISTS (SELECT 1 FROM pg_constraint WHERE conname = 'products_moq_check') THEN ALTER TABLE products DROP CONSTRAINT products_moq_check; END IF; END $$;");
        DB::statement("DO $$ BEGIN IF EXISTS (SELECT 1 FROM pg_constraint WHERE conname = 'product_variants_stock_check') THEN ALTER TABLE product_variants DROP CONSTRAINT product_variants_stock_check; END IF; END $$;");
        DB::statement("DO $$ BEGIN IF EXISTS (SELECT 1 FROM pg_constraint WHERE conname = 'product_variants_price_adj_check') THEN ALTER TABLE product_variants DROP CONSTRAINT product_variants_price_adj_check; END IF; END $$;");

        Schema::table('product_variants', function (Blueprint $table) {
            if (Schema::hasColumn('product_variants', 'option_key')) {
                $table->dropColumn('option_key');
            }
            if (Schema::hasColumn('product_variants', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
        });

        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'slug')) {
                $table->dropUnique('products_slug_unique');
                $table->dropColumn('slug');
            }
            if (Schema::hasColumn('products', 'status')) {
                $table->dropColumn('status');
            }
            if (Schema::hasColumn('products', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
            // Revert stock to not null with default 0 if needed
            $table->integer('stock')->default(0)->change();
        });
    }
};
