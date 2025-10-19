<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Services\SettingsService;

class SettingsSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        /** @var SettingsService $settings */
        $settings = app(SettingsService::class);

        // Only seed if values are not present yet
        if ($settings->get('transaction_buyer_type') === null) {
            $settings->set('transaction_buyer_type', 'percentage');
        }
        if ($settings->get('transaction_buyer_value') === null) {
            // Migrate from ENV config fallback if available
            $settings->set('transaction_buyer_value', (string) config('wallet.buyer_fee_rate', 0.00));
        }

        if ($settings->get('transaction_supplier_type') === null) {
            $settings->set('transaction_supplier_type', 'percentage');
        }
        if ($settings->get('transaction_supplier_value') === null) {
            // Migrate from ENV config fallback if available
            $settings->set('transaction_supplier_value', (string) config('wallet.supplier_fee_rate', 0.00));
        }

        // Branding defaults
        if ($settings->get('site_title') === null) {
            $settings->set('site_title', 'B2B SYSTEM');
        }
    }
}
