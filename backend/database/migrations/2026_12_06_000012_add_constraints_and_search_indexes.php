<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Data integrity rules that belong in the database, not just in code:
 * status fields only take known values, stock never goes below zero,
 * and the indexes match the queries the app actually runs.
 */
return new class extends Migration {
    public function up(): void {
        // Fuzzy search on product titles uses this trigram index.
        DB::statement('CREATE INDEX IF NOT EXISTS products_title_trgm_index ON products USING gin (title gin_trgm_ops)');
        // Offer lookups by product, cheapest first.
        DB::statement('CREATE INDEX IF NOT EXISTS offers_product_price_index ON offers (product_id, price)');
        // Key allocation looks up available keys per offer.
        DB::statement('CREATE INDEX IF NOT EXISTS digital_keys_offer_status_index ON digital_keys (offer_id, status)');
        // Region filter on offers.
        DB::statement('CREATE INDEX IF NOT EXISTS offers_region_index ON offers (region)');

        // Status fields are constrained values, not free text.
        DB::statement("ALTER TABLE digital_keys ADD CONSTRAINT digital_keys_status_check CHECK (status IN ('available', 'reserved', 'sold'))");
        DB::statement("ALTER TABLE orders ADD CONSTRAINT orders_status_check CHECK (status IN ('pending', 'paid', 'failed', 'cancelled'))");
        // Stock can never go below zero, even if application code has a bug.
        DB::statement('ALTER TABLE offers ADD CONSTRAINT offers_stock_non_negative CHECK (stock_count >= 0)');
    }

    public function down(): void {
        DB::statement('ALTER TABLE offers DROP CONSTRAINT IF EXISTS offers_stock_non_negative');
        DB::statement('ALTER TABLE orders DROP CONSTRAINT IF EXISTS orders_status_check');
        DB::statement('ALTER TABLE digital_keys DROP CONSTRAINT IF EXISTS digital_keys_status_check');
        DB::statement('DROP INDEX IF EXISTS offers_region_index');
        DB::statement('DROP INDEX IF EXISTS digital_keys_offer_status_index');
        DB::statement('DROP INDEX IF EXISTS offers_product_price_index');
        DB::statement('DROP INDEX IF EXISTS products_title_trgm_index');
        Schema::getConnection();
    }
};
