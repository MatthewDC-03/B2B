# Wallet Top-Up Workflow: Migration Summary

This document summarizes non-destructive migrations added to support the admin-approved wallet top-up workflow.

## Existing
- `wallets` table existed (2025_08_23_044534_create_wallets_table.php)
  - Columns: `id`, `user_id` (FK), `balance` decimal(10,2), timestamps.
- `wallet_transactions` table existed (2025_09_23_000000_create_wallet_transactions_table.php)
  - Columns: `id`, `user_id` (FK), `amount` decimal(10,2), `type` enum(topup|payment|refund), `status` enum(success|failed), `order_id` (nullable FK), timestamps.

## Added / Updated (Non-Destructive)
1) 2025_09_23_161500_create_wallet_topups_table.php
   - New `wallet_topups` table
   - Columns: `id`, `user_id` (FK), `wallet_id` (nullable FK), `amount` decimal(10,2), `currency` string default PHP, `status` enum(pending|approved|rejected|cancelled), `reference` unique, `receipt_path` nullable, `requested_at`, `processed_by` (nullable FK), `processed_at` (nullable), `notes` (nullable), timestamps.

2) 2025_09_23_161510_update_wallets_add_currency_and_unique_user_id.php
   - Adds `currency` string default 'PHP' if missing.
   - Attempts to add unique index on `user_id` (one wallet per user) — ignores if already exists.
   - Attempts to increase `balance` precision to decimal(15,2); silently skipped if DBAL not installed.

3) 2025_09_23_161520_update_wallet_transactions_add_columns.php
   - Adds `wallet_id` (nullable FK to wallets) if missing.
   - Adds `reference` (nullable unique) if missing.
   - Adds `meta` (json nullable) if missing.
   - Attempts to expand `status` enum to include `pending`.
   - Attempts to increase `amount` precision to decimal(15,2).

## Notes
- All changes are additive and avoid destructive operations.
- If enum/precision changes require `doctrine/dbal`, the migration will skip them gracefully without failing.
- Use `reference` on both `wallet_topups` and `wallet_transactions` to ensure idempotency.

## How to Run
- php artisan migrate
- (Optional) php artisan db:seed --class=WalletTopupSeeder
