<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletTopup;
use App\Models\WalletTransaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WalletTopupTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_topup_request(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $this->actingAs($user);

        $payload = [
            'reference_number' => 'TEST-REF-' . uniqid(),
            'amount' => 1234.56,
            'mode' => 'bank_transfer',
            'receipt' => UploadedFile::fake()->image('receipt.jpg'),
        ];

        $res = $this->postJson('/wallet/topups', $payload);
        $res->assertCreated();
        $res->assertJsonPath('data.status', WalletTopup::STATUS_PENDING);
        $res->assertJsonPath('data.amount', 1234.56);
        $res->assertJsonPath('data.reference_number', $payload['reference_number']);

        $this->assertDatabaseHas('wallet_topups', [
            'user_id' => $user->id,
            'reference_number' => $payload['reference_number'],
            'amount' => 1234.56,
            'status' => WalletTopup::STATUS_PENDING,
        ]);

        // Balance must not change yet
        $wallet = Wallet::where('user_id', $user->id)->first();
        $this->assertNotNull($wallet);
        $this->assertEquals(0.00, (float) $wallet->balance);
    }

    public function test_admin_can_approve_topup_idempotently(): void
    {
        $user = User::factory()->create();
        // Create admin (assuming 'role' column used by is.admin middleware)
        $admin = User::factory()->create(['role' => 'admin']);

        // Create pending topup
        $topup = WalletTopup::create([
            'user_id' => $user->id,
            'wallet_id' => optional($user->wallet)->id,
            'reference_number' => 'TEST-REF-' . uniqid(),
            'amount' => 500.00,
            'currency' => 'PHP',
            'mode' => 'bank_transfer',
            'status' => WalletTopup::STATUS_PENDING,
            'reference' => strtoupper(uniqid('WTU-TEST-')),
            'requested_at' => now(),
        ]);

        // Approve once
        $this->actingAs($admin);
        $r1 = $this->postJson("/dashboard/admin/wallet-topups/{$topup->id}/approve");
        $r1->assertOk();

        $wallet = Wallet::where('user_id', $user->id)->first();
        $this->assertEquals(500.00, (float) $wallet->balance);
        $this->assertDatabaseHas('wallet_transactions', [
            'user_id' => $user->id,
            'reference' => $topup->reference,
            'status' => WalletTransaction::STATUS_SUCCESS,
            'type' => WalletTransaction::TYPE_TOPUP,
            'amount' => 500.00,
        ]);

        // Approve again (should be idempotent and not change balance further)
        $r2 = $this->postJson("/dashboard/admin/wallet-topups/{$topup->id}/approve");
        $r2->assertOk();

        $wallet->refresh();
        $this->assertEquals(500.00, (float) $wallet->balance, 'Balance should not double-increment');

        // Ensure only one transaction with this reference
        $this->assertEquals(1, WalletTransaction::where('reference', $topup->reference)->count());
    }

    public function test_admin_can_reject_topup_and_not_change_balance(): void
    {
        $user = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);

        $topup = WalletTopup::create([
            'user_id' => $user->id,
            'wallet_id' => optional($user->wallet)->id,
            'reference_number' => 'TEST-REF-' . uniqid(),
            'amount' => 300.00,
            'currency' => 'PHP',
            'mode' => 'bank_transfer',
            'status' => WalletTopup::STATUS_PENDING,
            'reference' => strtoupper(uniqid('WTU-TEST-')),
            'requested_at' => now(),
        ]);

        $this->actingAs($admin);
        $r = $this->postJson("/dashboard/admin/wallet-topups/{$topup->id}/reject", [
            'notes' => 'Invalid receipt',
        ]);
        $r->assertOk();

        $wallet = Wallet::where('user_id', $user->id)->first();
        $this->assertEquals(0.00, (float) $wallet->balance);

        $this->assertDatabaseHas('wallet_topups', [
            'id' => $topup->id,
            'status' => WalletTopup::STATUS_REJECTED,
        ]);

        $this->assertDatabaseHas('wallet_transactions', [
            'user_id' => $user->id,
            'reference' => $topup->reference,
            'status' => WalletTransaction::STATUS_FAILED,
            'type' => WalletTransaction::TYPE_TOPUP,
            'amount' => 300.00,
        ]);
    }

    public function test_concurrent_admin_approvals_only_apply_once(): void
    {
        $user = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);

        $topup = WalletTopup::create([
            'user_id' => $user->id,
            'wallet_id' => optional($user->wallet)->id,
            'reference_number' => 'TEST-REF-' . uniqid(),
            'amount' => 750.00,
            'currency' => 'PHP',
            'mode' => 'bank_transfer',
            'status' => WalletTopup::STATUS_PENDING,
            'reference' => strtoupper(uniqid('WTU-TEST-')),
            'requested_at' => now(),
        ]);

        $this->actingAs($admin);

        // Simulate two quick successive approvals
        $r1 = $this->postJson("/dashboard/admin/wallet-topups/{$topup->id}/approve");
        $r2 = $this->postJson("/dashboard/admin/wallet-topups/{$topup->id}/approve");

        $r1->assertOk();
        $r2->assertOk();

        $wallet = Wallet::where('user_id', $user->id)->first();
        $this->assertEquals(750.00, (float) $wallet->balance, 'Balance should be incremented once');
        $this->assertEquals(1, WalletTransaction::where('reference', $topup->reference)->count());
    }

    public function test_duplicate_reference_number_is_rejected(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $this->actingAs($user);

        $referenceNumber = 'TEST-REF-' . uniqid();

        // First submission should succeed
        $payload1 = [
            'reference_number' => $referenceNumber,
            'amount' => 100.00,
            'mode' => 'bank_transfer',
        ];

        $res1 = $this->postJson('/wallet/topups', $payload1);
        $res1->assertCreated();

        // Second submission with same reference number should fail
        $payload2 = [
            'reference_number' => $referenceNumber,
            'amount' => 200.00,
            'mode' => 'online_payment',
        ];

        $res2 = $this->postJson('/wallet/topups', $payload2);
        $res2->assertStatus(422);
        $res2->assertJsonValidationErrors(['reference_number']);
        $res2->assertJsonPath('errors.reference_number.0', 'This reference number has already been used. Please check your previous submissions or use a different reference number.');
    }
}
