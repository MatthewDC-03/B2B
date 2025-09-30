<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Order;
use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use App\Events\InvoicePaid;
use App\Services\NotificationService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class WalletService
{
    /**
     * Credit a user's wallet and record a transaction.
     */
    public function credit(User $user, float $amount, array $meta = [], ?int $orderId = null, string $type = WalletTransaction::TYPE_REFUND, ?int $adminId = null, ?string $reference = null): WalletTransaction
    {
        return DB::transaction(function () use ($user, $amount, $meta, $orderId, $type, $adminId, $reference) {
            $wallet = Wallet::where('user_id', $user->id)->lockForUpdate()->first();
            if (!$wallet) {
                $wallet = Wallet::create(['user_id' => $user->id, 'balance' => 0, 'currency' => 'PHP']);
            }

            $old = (float) ($wallet->balance ?? 0);
            $wallet->balance = round($old + $amount, 2);
            $wallet->save();

            return WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'user_id' => $user->id,
                'amount' => $amount,
                'old_balance' => $old,
                'new_balance' => $wallet->balance,
                'type' => $type,
                'status' => WalletTransaction::STATUS_SUCCESS,
                'order_id' => $orderId,
                'reference' => $reference ?: Str::upper(uniqid('WTX-')),
                'action_by_admin_id' => $adminId,
                'meta' => $meta,
            ]);
        });
    }

    /**
     * Process invoice payment with detailed wallet transaction breakdown (Option A):
     * - Buyer: debit order total (Invoice Payment) and debit buyer fee (Platform Fee)
     * - Supplier: credit gross amount (Invoice Payment) and debit supplier fee (Platform Fee)
     * Ensures atomicity and idempotency (skips if invoice already paid).
     *
     * @return array<string,mixed>
     */
    public function payInvoice(Order $order): array
    {
        // Load related records
        $order->loadMissing(['buyer', 'seller', 'invoice']);
        $buyer = $order->buyer; /** @var User $buyer */
        $seller = $order->seller; /** @var User $seller */

        if (!$buyer || !$seller) {
            abort(422, 'Order buyer/seller not found.');
        }

        // Determine invoice (optional but preferred for reference)
        $invoice = $order->invoice ?: Invoice::where('order_id', $order->id)->latest('id')->first();

        // Idempotency: if invoice exists and is already paid, prevent duplicate processing
        if ($invoice && strtolower((string)$invoice->status) === 'paid') {
            abort(409, 'Invoice already paid.');
        }

        $orderTotal = round((float) $order->total_amount, 2);
        if ($orderTotal <= 0) {
            abort(422, 'Order total must be greater than zero.');
        }

        $commission = app(\App\Services\CommissionService::class);
        $buyerFee = round((float) $commission->buyerFee($order), 2);
        $supplierFee = round((float) $commission->supplierFee($order), 2);
        $gross = $orderTotal; // Option A: supplier credited gross, separate fee debit

        // Use a base reference, but ensure each transaction has a UNIQUE reference to satisfy DB unique index
        $baseRef = $invoice?->invoice_number ?: Str::upper(uniqid('INV-PAY-'));

        return DB::transaction(function () use ($buyer, $seller, $order, $invoice, $orderTotal, $buyerFee, $supplierFee, $gross, $baseRef) {
            // Lock wallets to ensure consistent balances
            $buyerWallet = Wallet::where('user_id', $buyer->id)->lockForUpdate()->first();
            if (!$buyerWallet) {
                $buyerWallet = Wallet::create(['user_id' => $buyer->id, 'balance' => 0, 'currency' => 'PHP']);
            }
            $sellerWallet = Wallet::where('user_id', $seller->id)->lockForUpdate()->first();
            if (!$sellerWallet) {
                $sellerWallet = Wallet::create(['user_id' => $seller->id, 'balance' => 0, 'currency' => 'PHP']);
            }

            // Pre-check: Buyer must be able to cover order total + buyer fee
            // This enforces the requirement that the transaction fails if the buyer cannot pay both
            $requiredBuyer = round($orderTotal + $buyerFee, 2);
            if ((float) ($buyerWallet->balance ?? 0) < $requiredBuyer) {
                abort(422, 'Insufficient Balance to cover order total and buyer transaction fee.');
            }

            // Precompute unique references for each leg
            $refBuyerPayment = $baseRef . '-BPMT-' . Str::upper(substr(uniqid('', true), -6));
            $refBuyerFee     = $baseRef . '-BFE-'  . Str::upper(substr(uniqid('', true), -6));
            $refSellerCredit = $baseRef . '-SCRED-'. Str::upper(substr(uniqid('', true), -6));
            $refSellerFee    = $baseRef . '-SFE-'  . Str::upper(substr(uniqid('', true), -6));

            // Buyer debit: Order Amount
            $buyerPaymentTx = $this->debit($buyer, $orderTotal, [
                'role' => 'buyer',
                'source' => 'Invoice Payment',
                'description' => 'Order Payment – Order #' . $order->id,
                'invoice_id' => $invoice?->id,
                'order_id' => $order->id,
            ], $order->id, WalletTransaction::TYPE_PAYMENT, null, $refBuyerPayment);

            // Buyer debit: Buyer Transaction Fee (Platform Commission)
            $buyerFeeTx = null;
            if ($buyerFee > 0) {
                $buyerFeeTx = $this->debit($buyer, $buyerFee, [
                    'role' => 'buyer',
                    'source' => 'Platform Fee',
                    'description' => 'Buyer Transaction Fee – Order #' . $order->id,
                    'invoice_id' => $invoice?->id,
                    'order_id' => $order->id,
                ], $order->id, WalletTransaction::TYPE_PAYMENT, null, $refBuyerFee);
            }

            // Supplier credit: Gross Order Amount
            $supplierCreditTx = $this->credit($seller, $gross, [
                'role' => 'seller',
                'source' => 'Invoice Payment',
                'description' => 'Invoice Payment – Order #' . $order->id,
                'invoice_id' => $invoice?->id,
                'order_id' => $order->id,
            ], $order->id, WalletTransaction::TYPE_PAYMENT, null, $refSellerCredit);

            // Supplier debit: Supplier Commission Fee
            $supplierFeeTx = null;
            if ($supplierFee > 0) {
                $supplierFeeTx = $this->debit($seller, $supplierFee, [
                    'role' => 'seller',
                    'source' => 'Platform Fee',
                    'description' => 'Supplier Commission Deduction – Order #' . $order->id,
                    'invoice_id' => $invoice?->id,
                    'order_id' => $order->id,
                ], $order->id, WalletTransaction::TYPE_PAYMENT, null, $refSellerFee);
            }

            // Mark invoice as paid if present
            if ($invoice) {
                $invoice->status = 'paid';
                $invoice->save();
            }

            // Dispatch event for invoice paid to notify stakeholders
            event(new InvoicePaid($order, $invoice));

            return [
                'buyer_payment_tx' => $buyerPaymentTx,
                'buyer_fee_tx' => $buyerFeeTx,
                'supplier_credit_tx' => $supplierCreditTx,
                'supplier_fee_tx' => $supplierFeeTx,
                'reference' => $baseRef,
            ];
        });
    }

    /**
     * Debit a user's wallet and record a transaction.
     * Throws an exception on insufficient funds.
     */
    public function debit(User $user, float $amount, array $meta = [], ?int $orderId = null, string $type = WalletTransaction::TYPE_PAYMENT, ?int $adminId = null, ?string $reference = null): WalletTransaction
    {
        return DB::transaction(function () use ($user, $amount, $meta, $orderId, $type, $adminId, $reference) {
            $wallet = Wallet::where('user_id', $user->id)->lockForUpdate()->first();
            if (!$wallet) {
                $wallet = Wallet::create(['user_id' => $user->id, 'balance' => 0, 'currency' => 'PHP']);
            }

            $old = (float) ($wallet->balance ?? 0);
            if ($old < $amount) {
                abort(422, 'Insufficient Balance');
            }
            $wallet->balance = round($old - $amount, 2);
            if ($wallet->balance < 0) {
                abort(422, 'Insufficient Balance');
            }
            $wallet->save();

            return WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'user_id' => $user->id,
                'amount' => $amount,
                'old_balance' => $old,
                'new_balance' => $wallet->balance,
                'type' => $type,
                'status' => WalletTransaction::STATUS_SUCCESS,
                'order_id' => $orderId,
                'reference' => $reference ?: Str::upper(uniqid('WTX-')),
                'action_by_admin_id' => $adminId,
                'meta' => $meta,
            ]);
        });
    }
}
