<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WalletTopup;
use Illuminate\Database\Seeder;

class WalletTopupSeeder extends Seeder
{
    /**
     * Seed a sample pending wallet top-up for development/testing.
     */
    public function run(): void
    {
        $user = User::first();
        if (!$user) {
            return; // No users to seed for
        }

        // Create a sample pending top-up
        WalletTopup::firstOrCreate(
            ['reference' => 'WTU-SEED-'.date('YmdHis')],
            [
                'user_id' => $user->id,
                'wallet_id' => optional($user->wallet)->id,
                'reference_number' => 'SEED-REF-'.date('YmdHis'),
                'amount' => 1500.00,
                'currency' => 'PHP',
                'mode' => 'bank_transfer',
                'status' => WalletTopup::STATUS_PENDING,
                'requested_at' => now(),
                'notes' => 'Seeded sample top-up',
            ]
        );
    }
}
