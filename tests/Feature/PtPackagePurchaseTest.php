<?php

namespace Tests\Feature;

use App\Models\Bank;
use App\Models\MemberProfile;
use App\Models\MemberPtQuota;
use App\Models\Membership;
use App\Models\MembershipPackage;
use App\Models\Payment;
use App\Models\PtPackage;
use App\Models\TrainerProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PtPackagePurchaseTest extends TestCase
{
    use RefreshDatabase;

    private function createMember(array $attributes = []): User
    {
        $member = User::factory()->create(array_merge(['role' => 'member'], $attributes));
        MemberProfile::factory()->create(['user_id' => $member->id]);

        return $member;
    }

    private function createAdmin(array $attributes = []): User
    {
        /** @var User $admin */
        $admin = User::factory()->create(array_merge(['role' => 'admin'], $attributes));

        return $admin;
    }

    /**
     * Create an active verified membership covering exact inclusive remaining days in Asia/Jakarta.
     */
    private function createActiveMembership(User $member, int $remainingDays = 30): Membership
    {
        $pkg = MembershipPackage::factory()->create([
            'name' => 'Gold Membership',
            'duration_days' => max(30, $remainingDays),
            'price' => 500000,
        ]);

        $today = now('Asia/Jakarta')->startOfDay();

        $membership = Membership::factory()->create([
            'member_id' => $member->id,
            'membership_package_id' => $pkg->id,
            'start_date' => $today->copy()->toDateString(),
            'end_date' => $today->copy()->addDays(max(0, $remainingDays - 1))->toDateString(),
            'status' => 'active',
        ]);

        $bank = Bank::factory()->create(['status' => 'active']);

        Payment::factory()->create([
            'member_id' => $member->id,
            'membership_id' => $membership->id,
            'payment_type' => 'membership',
            'amount' => 500000,
            'bank_id' => $bank->id,
            'status' => 'verified',
        ]);

        return $membership;
    }

    public function test_member_can_view_pt_packages_page(): void
    {
        $member = $this->createMember();
        $this->createActiveMembership($member, 45);

        PtPackage::factory()->create([
            'name' => 'PT 10 Sesi',
            'pt_session_count' => 10,
            'price' => 900000,
            'min_membership_days' => 30,
            'validity_days' => 30,
            'status' => 'active',
        ]);

        $response = $this->actingAs($member)->get(route('member.pt-packages.index'));

        $response->assertStatus(200);
        $response->assertSee('PT 10 Sesi');
        $response->assertSee('Masa Aktif: 30 Hari');
        $response->assertSee('Sisa Masa Aktif: 45 Hari');
        $response->assertSee('900.000');
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get(route('member.pt-packages.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_non_member_cannot_access_member_pt_packages(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->get(route('member.pt-packages.index'));
        $response->assertStatus(403);

        $postResponse = $this->actingAs($admin)->post(route('member.pt-packages.buy'), [
            'pt_package_id' => 1,
            'bank_id' => 1,
        ]);
        $postResponse->assertStatus(403);
    }

    public function test_member_with_sufficient_membership_days_can_successfully_purchase_pt_package(): void
    {
        $member = $this->createMember();
        $membership = $this->createActiveMembership($member, 40);

        $package = PtPackage::factory()->create([
            'name' => 'PT 10 Sesi',
            'pt_session_count' => 10,
            'price' => 900000,
            'min_membership_days' => 0,
            'validity_days' => 30,
            'status' => 'active',
        ]);

        $bank = Bank::factory()->create(['status' => 'active']);

        $response = $this->actingAs($member)
            ->postJson(route('member.pt-packages.buy'), [
                'pt_package_id' => $package->id,
                'bank_id' => $bank->id,
            ]);

        $response->assertStatus(201);
        $response->assertJson(['success' => true]);

        $this->assertDatabaseHas('payments', [
            'member_id' => $member->id,
            'membership_id' => $membership->id,
            'pt_package_id' => $package->id,
            'bank_id' => $bank->id,
            'payment_type' => 'pt_package',
            'amount' => 900000,
            'status' => 'pending',
        ]);

        $this->assertDatabaseHas('member_pt_quotas', [
            'member_id' => $member->id,
            'membership_id' => $membership->id,
            'pt_package_id' => $package->id,
            'source' => 'purchase',
            'total_sessions' => 10,
            'used_sessions' => 0,
            'remaining_sessions' => 10,
            'status' => 'active',
        ]);
    }

    public function test_member_with_one_month_membership_can_buy_30_day_pt_but_is_rejected_for_longer_packages(): void
    {
        $member = $this->createMember();
        $this->createActiveMembership($member, 30);

        $package30 = PtPackage::factory()->create([
            'name' => 'PT 4 Sesi',
            'pt_session_count' => 4,
            'price' => 1155000,
            'min_membership_days' => 0,
            'validity_days' => 30,
            'status' => 'active',
        ]);

        $package60 = PtPackage::factory()->create([
            'name' => 'PT 16 Sesi',
            'pt_session_count' => 16,
            'price' => 3582000,
            'min_membership_days' => 30,
            'validity_days' => 60,
            'status' => 'active',
        ]);

        $package240 = PtPackage::factory()->create([
            'name' => 'PT 96 Sesi',
            'pt_session_count' => 96,
            'price' => 15840000,
            'min_membership_days' => 30,
            'validity_days' => 240,
            'status' => 'active',
        ]);

        $bank = Bank::factory()->create(['status' => 'active']);

        // 30-day PT package succeeds when inclusive remaining days is 30
        $this->actingAs($member)
            ->postJson(route('member.pt-packages.buy'), [
                'pt_package_id' => $package30->id,
                'bank_id' => $bank->id,
            ])
            ->assertStatus(201);

        // 60-day and 240-day PT packages are rejected despite min_membership_days = 30
        foreach ([$package60, $package240] as $longerPackage) {
            $response = $this->actingAs($member)
                ->postJson(route('member.pt-packages.buy'), [
                    'pt_package_id' => $longerPackage->id,
                    'bank_id' => $bank->id,
                ]);

            $response->assertStatus(422)
                ->assertJson([
                    'success' => false,
                    'required_days' => $longerPackage->validity_days,
                    'remaining_days' => 30,
                ]);
        }

        $this->assertDatabaseMissing('member_pt_quotas', [
            'member_id' => $member->id,
            'pt_package_id' => $package60->id,
        ]);
        $this->assertDatabaseMissing('member_pt_quotas', [
            'member_id' => $member->id,
            'pt_package_id' => $package240->id,
        ]);
    }

    public function test_extending_membership_contiguously_unlocks_longer_pt_package(): void
    {
        $member = $this->createMember();
        $firstMembership = $this->createActiveMembership($member, 30);

        $package60 = PtPackage::factory()->create([
            'name' => 'PT 16 Sesi',
            'pt_session_count' => 16,
            'price' => 3582000,
            'min_membership_days' => 30,
            'validity_days' => 60,
            'status' => 'active',
        ]);

        $bank = Bank::factory()->create(['status' => 'active']);

        // Initially 30 days remaining -> 60-day PT rejected
        $this->actingAs($member)
            ->postJson(route('member.pt-packages.buy'), [
                'pt_package_id' => $package60->id,
                'bank_id' => $bank->id,
            ])
            ->assertStatus(422);

        // Renew/extend membership for another 30 days starting the day after firstMembership ends
        $renewalStart = $firstMembership->end_date->copy()->addDay();
        $renewalMembership = Membership::factory()->create([
            'member_id' => $member->id,
            'membership_package_id' => $firstMembership->membership_package_id,
            'start_date' => $renewalStart->toDateString(),
            'end_date' => $renewalStart->copy()->addDays(29)->toDateString(),
            'status' => 'active',
        ]);
        Payment::factory()->create([
            'member_id' => $member->id,
            'membership_id' => $renewalMembership->id,
            'payment_type' => 'membership',
            'amount' => 500000,
            'bank_id' => $bank->id,
            'status' => 'verified',
        ]);

        // Now contiguous remaining days = 60 -> 60-day PT succeeds
        $this->actingAs($member)
            ->postJson(route('member.pt-packages.buy'), [
                'pt_package_id' => $package60->id,
                'bank_id' => $bank->id,
            ])
            ->assertStatus(201)
            ->assertJson(['success' => true]);
    }

    public function test_member_without_active_membership_cannot_buy_any_pt_package_even_with_zero_min_days(): void
    {
        $member = $this->createMember();

        $package = PtPackage::factory()->create([
            'name' => 'PT Trial Session',
            'pt_session_count' => 1,
            'price' => 100000,
            'min_membership_days' => 0,
            'validity_days' => 14,
            'status' => 'active',
        ]);

        $bank = Bank::factory()->create(['status' => 'active']);

        $response = $this->actingAs($member)
            ->postJson(route('member.pt-packages.buy'), [
                'pt_package_id' => $package->id,
                'bank_id' => $bank->id,
            ]);

        $response->assertStatus(422)
            ->assertJson([
                'success' => false,
                'required_days' => 14,
                'remaining_days' => 0,
            ]);
        $this->assertStringContainsString('belum memiliki membership aktif', $response->json('message'));

        $this->assertDatabaseMissing('member_pt_quotas', [
            'member_id' => $member->id,
            'pt_package_id' => $package->id,
        ]);
    }

    public function test_member_without_active_membership_sees_locked_packages_and_no_dummy_fallback(): void
    {
        $member = $this->createMember();

        $package = PtPackage::factory()->create([
            'name' => 'PT 4 Sesi',
            'pt_session_count' => 4,
            'price' => 1155000,
            'min_membership_days' => 0,
            'validity_days' => 30,
            'status' => 'active',
        ]);

        $response = $this->actingAs($member)->get(route('member.pt-packages.index'));

        $response->assertStatus(200);
        $response->assertSee('Membership Belum Aktif');
        $response->assertSee('Beli Membership Sekarang');
        $response->assertSee('PT 4 Sesi');
        $response->assertSee('Terkunci');
        $response->assertDontSee(route('member.pt-packages.select-trainer', [
            'package_id' => $package->id,
            'sessions' => 4,
        ]));

        // Multi-step routes also block ineligible member
        $this->actingAs($member)
            ->get(route('member.pt-packages.select-trainer', ['package_id' => $package->id]))
            ->assertRedirect(route('member.pt-packages.index'))
            ->assertSessionHas('error');

        $this->actingAs($member)
            ->get(route('member.pt-packages.checkout', ['package_id' => $package->id]))
            ->assertRedirect(route('member.pt-packages.index'))
            ->assertSessionHas('error');

        $bank = Bank::factory()->create(['status' => 'active']);
        $this->actingAs($member)
            ->post(route('member.pt-packages.process-checkout'), [
                'package_id' => $package->id,
                'trainer_id' => 1,
                'bank_id' => $bank->id,
            ])
            ->assertRedirect(route('member.pt-packages.index'))
            ->assertSessionHas('error');
    }

    public function test_purchase_fails_if_package_is_inactive(): void
    {
        $member = $this->createMember();
        $this->createActiveMembership($member, 50);

        $package = PtPackage::factory()->create([
            'status' => 'inactive',
        ]);

        $bank = Bank::factory()->create(['status' => 'active']);

        $response = $this->actingAs($member)
            ->postJson(route('member.pt-packages.buy'), [
                'pt_package_id' => $package->id,
                'bank_id' => $bank->id,
            ]);

        $response->assertStatus(404);
    }

    public function test_ineligible_packages_are_locked_in_catalog_and_blocked_in_checkout(): void
    {
        $member = $this->createMember();
        $this->createActiveMembership($member, 20);

        $eligiblePkg = PtPackage::factory()->create([
            'name' => 'PT 8 Sesi',
            'pt_session_count' => 8,
            'price' => 700000,
            'min_membership_days' => 15,
            'validity_days' => 15,
            'status' => 'active',
        ]);

        $ineligiblePkg = PtPackage::factory()->create([
            'name' => 'PT 20 Sesi',
            'pt_session_count' => 20,
            'price' => 1500000,
            'min_membership_days' => 15,
            'validity_days' => 30,
            'status' => 'active',
        ]);

        $response = $this->actingAs($member)->get(route('member.pt-packages.index'));

        $response->assertStatus(200);
        $response->assertSee('PT 8 Sesi');
        $response->assertSee(route('member.pt-packages.select-trainer', [
            'package_id' => $eligiblePkg->id,
            'sessions' => 8,
        ]));

        $response->assertSee('PT 20 Sesi');
        $response->assertSee('Masa aktif paket (30 hari) melebihi sisa membership Anda (20 hari).');
        $response->assertDontSee(route('member.pt-packages.select-trainer', [
            'package_id' => $ineligiblePkg->id,
            'sessions' => 20,
        ]));

        $this->actingAs($member)
            ->get(route('member.pt-packages.checkout', ['package_id' => $ineligiblePkg->id]))
            ->assertRedirect(route('member.pt-packages.index'))
            ->assertSessionHas('error');
    }

    public function test_message_and_renewal_link_shown_when_no_packages_eligible(): void
    {
        $member = $this->createMember();
        $this->createActiveMembership($member, 5);

        PtPackage::factory()->create([
            'name' => 'PT 10 Sesi',
            'pt_session_count' => 10,
            'price' => 900000,
            'min_membership_days' => 0,
            'validity_days' => 30,
            'status' => 'active',
        ]);

        $response = $this->actingAs($member)->get(route('member.pt-packages.index'));

        $response->assertStatus(200);
        $response->assertSee('PT 10 Sesi');
        $response->assertSee('Terkunci');
        $response->assertSee('Sisa Masa Aktif Membership Tidak Mencukupi');
        $response->assertSee('Perpanjang Membership Sekarang');
    }

    public function test_member_can_purchase_pt_package_with_proof_image(): void
    {
        $storage = Storage::fake('public');

        $member = $this->createMember();
        $this->createActiveMembership($member, 40);

        $package = PtPackage::factory()->create([
            'pt_session_count' => 10,
            'price' => 900000,
            'min_membership_days' => 30,
            'validity_days' => 30,
            'status' => 'active',
        ]);

        $bank = Bank::factory()->create(['status' => 'active']);
        $file = UploadedFile::fake()->image('transfer_proof.jpg');

        $response = $this->actingAs($member)
            ->post(route('member.pt-packages.buy'), [
                'pt_package_id' => $package->id,
                'bank_id' => $bank->id,
                'proof_image' => $file,
            ]);

        $response->assertSessionHas('success');

        $payment = Payment::where('member_id', $member->id)->where('pt_package_id', $package->id)->latest()->first();
        $this->assertNotNull($payment);
        $this->assertNotNull($payment->proof_image_path);
        $storage->assertExists($payment->proof_image_path);
    }

    public function test_select_trainer_page_renders_with_back_button_for_eligible_member(): void
    {
        $member = $this->createMember();
        $this->createActiveMembership($member, 45);
        $package = PtPackage::factory()->create([
            'pt_session_count' => 8,
            'validity_days' => 30,
            'status' => 'active',
        ]);

        $trainer = User::factory()->create([
            'role' => 'trainer',
            'name' => 'Coach Rama Prasetya',
            'shift' => 'pagi',
        ]);
        TrainerProfile::factory()->create([
            'user_id' => $trainer->id,
            'specialization' => 'Hypertrophy',
        ]);

        $response = $this->actingAs($member)->get(route('member.pt-packages.select-trainer', [
            'package_id' => $package->id,
        ]));

        $response->assertStatus(200);
        $response->assertSee('Kembali ke Pilih Paket Sesi');
        $response->assertSee('Cari nama atau spesialis...');
        $response->assertDontSee('Rating Tertinggi');
    }

    public function test_checkout_page_renders_without_promo_and_rejects_missing_package_id(): void
    {
        $member = $this->createMember();
        $this->createActiveMembership($member, 45);
        $package = PtPackage::factory()->create([
            'name' => 'PT 12 Sesi',
            'pt_session_count' => 12,
            'price' => 3000000,
            'validity_days' => 30,
            'status' => 'active',
        ]);

        $this->actingAs($member)->get(route('member.pt-packages.checkout'))
            ->assertRedirect(route('member.pt-packages.index'))
            ->assertSessionHas('error');

        $response = $this->actingAs($member)->get(route('member.pt-packages.checkout', [
            'package_id' => $package->id,
        ]));

        $response->assertStatus(200);
        $response->assertSee('Kembali ke Pilih Pelatih');
        $response->assertSee('MASA AKTIF 30 HARI');
        $response->assertDontSee('PUNYA KODE PROMO ATAU REFERRAL?');
        $response->assertDontSee('Diskon Voucher');
    }

    public function test_submit_payment_proof_validation_rules(): void
    {
        $member = $this->createMember();
        $response = $this->actingAs($member)
            ->post(route('member.pt-packages.submit-proof'), [
                'proof_image' => null,
                'sender_name' => '',
                'sender_bank' => '',
            ]);

        $response->assertSessionHasErrors(['proof_image', 'sender_name', 'sender_bank']);
    }

    public function test_member_can_submit_payment_proof_successfully(): void
    {
        $storage = Storage::fake('public');
        $member = $this->createMember();
        $bank = Bank::factory()->create(['status' => 'active']);
        $payment = Payment::factory()->create([
            'member_id' => $member->id,
            'bank_id' => $bank->id,
            'payment_type' => 'pt_package',
            'amount' => 3000421,
            'status' => 'pending',
        ]);

        $file = UploadedFile::fake()->image('my_proof.jpg');

        $response = $this->actingAs($member)
            ->post(route('member.pt-packages.submit-proof', ['payment' => $payment->id]), [
                'proof_image' => $file,
                'sender_name' => 'John Doe',
                'sender_bank' => 'BCA',
            ]);

        $response->assertRedirect(route('member.pt-packages.index'));
        $response->assertSessionHas('success');

        $payment->refresh();
        $this->assertNotNull($payment->proof_image_path);
        $storage->assertExists($payment->proof_image_path);
    }

    public function test_pt_package_checkout_and_admin_approval_end_to_end_integration(): void
    {
        $storage = Storage::fake('public');
        $member = $this->createMember();
        $this->createActiveMembership($member, 60);

        $admin = $this->createAdmin();

        $package = PtPackage::factory()->create([
            'name' => 'PT Pro 12 Sesi',
            'pt_session_count' => 12,
            'price' => 3000000,
            'min_membership_days' => 15,
            'validity_days' => 60,
            'status' => 'active',
        ]);

        $bank = Bank::factory()->create(['status' => 'active', 'name' => 'BCA']);

        $checkoutResponse = $this->actingAs($member)
            ->post(route('member.pt-packages.process-checkout'), [
                'package_id' => $package->id,
                'trainer_id' => 1,
                'bank_id' => $bank->id,
            ]);

        $checkoutResponse->assertRedirect();
        $payment = Payment::where('member_id', $member->id)
            ->where('package_id', $package->id)
            ->first();

        $this->assertNotNull($payment);
        $this->assertStringStartsWith('INV-PT-', $payment->invoice_id);
        $this->assertSame('pending', $payment->status);
        $this->assertSame('pt_session', $payment->package_type);

        $file = UploadedFile::fake()->image('transfer_receipt.jpg');
        $uploadResponse = $this->actingAs($member)
            ->post(route('member.pt-packages.submit-proof', ['payment' => $payment->id]), [
                'proof_image' => $file,
                'sender_name' => 'Budi Member',
                'sender_bank' => 'BCA',
            ]);

        $uploadResponse->assertRedirect(route('member.pt-packages.index'));
        $uploadResponse->assertSessionHas('success');

        $payment->refresh();
        $this->assertNotNull($payment->proof_image_path);
        $this->assertNotNull($payment->proof_image_url);
        $this->assertNotNull($payment->transfer_date);
        $this->assertStringContainsString('Budi Member', $payment->bank_sender);

        $approveResponse = $this->actingAs($admin)
            ->postJson(route('admin.payments.approve', $payment->id));

        $approveResponse->assertOk();
        $approveResponse->assertJson(['success' => true]);

        $payment->refresh();
        $this->assertSame('verified', $payment->status);
        $this->assertSame($admin->id, $payment->verified_by);

        $this->assertDatabaseHas('member_pt_quotas', [
            'member_id' => $member->id,
            'pt_package_id' => $package->id,
            'source' => 'purchase',
            'total_sessions' => 12,
            'remaining_sessions' => 12,
            'status' => 'active',
        ]);

        $bookingPageResponse = $this->actingAs($member)
            ->get(route('pt-sessions.create'));

        $bookingPageResponse->assertOk();
        $bookingPageResponse->assertSee('Pilih Jadwal');
        $bookingPageResponse->assertSee('12 Sesi');
    }

    public function test_purchased_pt_package_card_remains_visible_and_shows_quota_indicator(): void
    {
        $member = $this->createMember();
        $this->createActiveMembership($member, 45);

        $package = PtPackage::factory()->create([
            'name' => 'PT 16 Sesi Khusus',
            'pt_session_count' => 16,
            'price' => 2500000,
            'min_membership_days' => 30,
            'validity_days' => 30,
            'status' => 'active',
        ]);

        MemberPtQuota::factory()->create([
            'member_id' => $member->id,
            'pt_package_id' => $package->id,
            'total_sessions' => 16,
            'remaining_sessions' => 16,
            'status' => 'active',
        ]);

        $response = $this->actingAs($member)->get(route('member.pt-packages.index'));

        $response->assertOk();
        $response->assertSee('PT 16 Sesi Khusus');
        $response->assertSee('Sisa 16 Sesi');
        $response->assertSee('Beli Sesi Tambahan');
    }

    public function test_pt_checkout_renders_random_unique_code(): void
    {
        $member = $this->createMember();
        $this->createActiveMembership($member, 45);

        $package = PtPackage::factory()->create([
            'name' => 'PT 8 Sesi Pro',
            'pt_session_count' => 8,
            'price' => 2000000,
            'validity_days' => 30,
            'status' => 'active',
        ]);

        $response = $this->actingAs($member)->get(route('member.pt-packages.checkout', [
            'package_id' => $package->id,
        ]));

        $response->assertOk();
        $uniqueCode = $response->viewData('uniqueCode');
        $this->assertIsInt($uniqueCode);
        $this->assertGreaterThanOrEqual(100, $uniqueCode);
        $this->assertLessThanOrEqual(999, $uniqueCode);
    }
}
