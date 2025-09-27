# PR Notes: Wallet Top-Up Migrations Cleanup

This PR folds required schema into the base create migrations so that `php artisan migrate:fresh` produces the final schema without relying on additive updates.

## What was folded into base creates
- `database/migrations/2025_08_23_044534_create_wallets_table.php`
  - `user_id` is unique (one wallet per user)
  - `balance` uses `decimal(15,2)`
  - `currency` column default `'PHP'`

- `database/migrations/2025_09_23_000000_create_wallet_transactions_table.php`
  - `wallet_id` (nullable FK -> `wallets`)
  - `user_id` FK -> `users`
  - `amount` uses `decimal(15,2)`
  - `type` enum: `topup`, `payment`, `refund`
  - `status` enum includes `pending` (default `success`)
  - `order_id` (nullable FK -> `orders`)
  - `reference` nullable unique
  - `meta` JSON nullable

- `database/migrations/2025_09_23_161500_create_wallet_topups_table.php`
  - `amount` uses `decimal(15,2)`

## Redundant additive migrations (safe to remove)
If you prefer a clean migration chain, the following additive migrations are now redundant and can be removed because their changes are incorporated in the base creates:

- `database/migrations/2025_09_23_161510_update_wallets_add_currency_and_unique_user_id.php`
- `database/migrations/2025_09_23_161520_update_wallet_transactions_add_columns.php`

Removing these files is optional. Keeping them is harmless; when migrating on a fresh database they effectively no-op.

## Post-merge steps
- Run: `php artisan migrate:fresh`
- (Optional) Run: `php artisan db:seed --class=WalletTopupSeeder`

## Notes
- All schema changes are non-destructive and additive relative to existing environments. The update migrations were retained to avoid any surprises on long-lived databases; you may remove them if you standardize on `migrate:fresh` for test/dev.
