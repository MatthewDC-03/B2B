<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Trigger function to enforce attribute_value belongs to attribute
        DB::unprepared(<<<'SQL'
        CREATE OR REPLACE FUNCTION enforce_attribute_value_belongs()
        RETURNS TRIGGER AS $$
        DECLARE
            v_attr_id BIGINT;
        BEGIN
            SELECT attribute_id INTO v_attr_id FROM attribute_values WHERE id = NEW.attribute_value_id;
            IF v_attr_id IS NULL OR v_attr_id <> NEW.attribute_id THEN
                RAISE EXCEPTION 'attribute_value_id % does not belong to attribute_id %', NEW.attribute_value_id, NEW.attribute_id;
            END IF;
            RETURN NEW;
        END;
        $$ LANGUAGE plpgsql;

        DROP TRIGGER IF EXISTS trg_enforce_attr_value_belongs_ins ON product_variant_attributes;
        CREATE TRIGGER trg_enforce_attr_value_belongs_ins
        BEFORE INSERT ON product_variant_attributes
        FOR EACH ROW EXECUTE FUNCTION enforce_attribute_value_belongs();

        DROP TRIGGER IF EXISTS trg_enforce_attr_value_belongs_upd ON product_variant_attributes;
        CREATE TRIGGER trg_enforce_attr_value_belongs_upd
        BEFORE UPDATE ON product_variant_attributes
        FOR EACH ROW EXECUTE FUNCTION enforce_attribute_value_belongs();
        SQL);

        // Trigger function to nullify product stock when variants exist and re-enable when none exist
        DB::unprepared(<<<'SQL'
        CREATE OR REPLACE FUNCTION sync_product_stock_with_variants()
        RETURNS TRIGGER AS $$
        DECLARE
            v_product_id BIGINT;
            v_cnt BIGINT;
        BEGIN
            IF TG_OP = 'INSERT' THEN
                v_product_id := NEW.product_id;
            ELSIF TG_OP = 'DELETE' THEN
                v_product_id := OLD.product_id;
            ELSE
                RETURN NULL;
            END IF;

            SELECT COUNT(*) INTO v_cnt FROM product_variants WHERE product_id = v_product_id AND deleted_at IS NULL;
            IF v_cnt > 0 THEN
                UPDATE products SET stock = NULL WHERE id = v_product_id;
            ELSE
                -- Re-enable stock as non-null by setting to 0 if currently NULL
                UPDATE products SET stock = COALESCE(stock, 0) WHERE id = v_product_id;
            END IF;
            RETURN NULL;
        END;
        $$ LANGUAGE plpgsql;

        DROP TRIGGER IF EXISTS trg_sync_product_stock_ins ON product_variants;
        CREATE TRIGGER trg_sync_product_stock_ins
        AFTER INSERT ON product_variants
        FOR EACH ROW EXECUTE FUNCTION sync_product_stock_with_variants();

        DROP TRIGGER IF EXISTS trg_sync_product_stock_del ON product_variants;
        CREATE TRIGGER trg_sync_product_stock_del
        AFTER DELETE ON product_variants
        FOR EACH ROW EXECUTE FUNCTION sync_product_stock_with_variants();
        SQL);
    }

    public function down(): void
    {
        DB::unprepared(<<<'SQL'
        DROP TRIGGER IF EXISTS trg_enforce_attr_value_belongs_ins ON product_variant_attributes;
        DROP TRIGGER IF EXISTS trg_enforce_attr_value_belongs_upd ON product_variant_attributes;
        DROP FUNCTION IF EXISTS enforce_attribute_value_belongs();

        DROP TRIGGER IF EXISTS trg_sync_product_stock_ins ON product_variants;
        DROP TRIGGER IF EXISTS trg_sync_product_stock_del ON product_variants;
        DROP FUNCTION IF EXISTS sync_product_stock_with_variants();
        SQL);
    }
};
