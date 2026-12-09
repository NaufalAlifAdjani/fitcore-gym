<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\WalkInPaymentMethod;
use App\Models\AdminActivityLog;
use App\Models\TrainerProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminActivityLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_owner_can_access_admin_activity_logs_and_export(): void
    {
        $owner = User::factory()->create(['role' => 'owner', 'status' => 'active']);
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $trainer = User::factory()->create(['role' => 'trainer', 'status' => 'active']);
        $member = User::factory()->create(['role' => 'member', 'status' => 'active']);

        $this->actingAs($owner)->get(route('admin.activity-logs.index'))->assertOk();
        $this->actingAs($owner)->get(route('admin.activity-logs.export'))->assertOk();

        $this->actingAs($admin)->get(route('admin.activity-logs.index'))->assertForbidden();
        $this->actingAs($admin)->get(route('admin.activity-logs.export'))->assertForbidden();
        $this->actingAs($trainer)->get(route('admin.activity-logs.index'))->assertForbidden();
        $this->actingAs($member)->get(route('admin.activity-logs.index'))->assertForbidden();
    }

    public function test_admin_login_logout_and_operational_actions_are_logged_and_summarized_for_owner(): void
    {
        $owner = User::factory()->create(['role' => 'owner', 'status' => 'active']);
        $admin = User::factory()->create([
            'name' => 'Admin Shift Pagi',
            'email' => 'shiftpagi@fitcore.test',
            'role' => 'admin',
            'status' => 'active',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        // 1. Admin logs in via admin portal
        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password123',
            'role' => 'admin',
        ])->assertRedirect(route('admin.checkin.index', absolute: false));

        $this->assertDatabaseHas('admin_activity_logs', [
            'user_id' => $admin->id,
            'action' => 'login',
            'category' => 'auth',
        ]);

        // 2. Admin records 2 walk-ins (1 cash, 1 qris)
        $this->actingAs($admin)->post(route('admin.walk-in.store'), [
            'guest_name' => 'Tamu Tunai',
            'amount' => 50000,
            'payment_method' => WalkInPaymentMethod::Cash->value,
        ])->assertRedirect(route('admin.walk-in.index'));

        $this->actingAs($admin)->post(route('admin.walk-in.store'), [
            'guest_name' => 'Tamu QRIS',
            'amount' => 60000,
            'payment_method' => WalkInPaymentMethod::Qris->value,
        ])->assertRedirect(route('admin.walk-in.index'));

        // 3. Admin checks in a trainer
        $trainer = User::factory()->create(['role' => 'trainer', 'status' => 'active']);
        TrainerProfile::create([
            'user_id' => $trainer->id,
            'specialization' => 'Strength',
            'experience' => 3,
            'status' => 'active',
        ]);

        $this->actingAs($admin)->postJson(route('admin.checkin.store'), [
            'qr_token' => $trainer->trainerCode(),
        ])->assertOk();

        // 4. Admin creates a member
        $this->actingAs($admin)->post(route('admin.members.store'), [
            'name' => 'Member Baru Manual',
            'email' => 'membermanual@fitcore.test',
            'phone' => '081234567890',
        ])->assertRedirect(route('admin.members.index'));

        // 5. Owner views activity logs while admin is still on duty
        $response = $this->actingAs($owner)->get(route('admin.activity-logs.index'));
        $response->assertOk()
            ->assertSee('Admin Shift Pagi')
            ->assertSee('Sedang Jaga')
            ->assertSee('Tamu Tunai')
            ->assertSee('Member Baru Manual');

        $dailySummaries = $response->viewData('dailySummaries');
        $adminSummary = $dailySummaries->firstWhere('user.id', $admin->id);
        $this->assertNotNull($adminSummary);
        $this->assertTrue($adminSummary['is_on_duty']);
        $this->assertSame(1, $adminSummary['checkin_count']);
        $this->assertSame(2, $adminSummary['walk_in_count']);
        $this->assertSame(50000, $adminSummary['walk_in_cash']);
        $this->assertSame(60000, $adminSummary['walk_in_non_cash']);

        // 6. Export CSV includes the logged activities
        $exportResponse = $this->actingAs($owner)->get(route('admin.activity-logs.export'));
        $exportResponse->assertOk();
        $csv = $exportResponse->streamedContent();
        $this->assertStringContainsString('Admin Shift Pagi', $csv);
        $this->assertStringContainsString('Tamu Tunai', $csv);

        // 7. Admin logs out -> logout is recorded
        $this->actingAs($admin)->post(route('logout'))->assertRedirect(route('login'));

        $this->assertDatabaseHas('admin_activity_logs', [
            'user_id' => $admin->id,
            'action' => 'logout',
            'category' => 'auth',
        ]);

        $this->assertGreaterThanOrEqual(6, AdminActivityLog::where('user_id', $admin->id)->count());
    }
}
