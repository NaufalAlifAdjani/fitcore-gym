<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\WalkInPaymentMethod;
use App\Models\Setting;
use App\Models\User;
use App\Models\WalkInVisit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WalkInVisitTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_record_walk_in_visit_without_phone_and_export_csv(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);

        $response = $this->actingAs($admin)->post(route('admin.walk-in.store'), [
            'guest_name' => 'Budi Tamu Harian',
            'phone' => null,
            'gender' => 'Laki-laki',
            'amount' => 50000,
            'payment_method' => WalkInPaymentMethod::Cash->value,
            'notes' => 'Datang sekali saja',
        ]);

        $response->assertRedirect(route('admin.walk-in.index'));

        $this->assertDatabaseHas('walk_in_visits', [
            'guest_name' => 'Budi Tamu Harian',
            'phone' => null,
            'amount' => 50000,
            'payment_method' => 'cash',
            'recorded_by' => $admin->id,
        ]);

        // Export CSV works for admin
        $exportResponse = $this->actingAs($admin)->get(route('admin.walk-in.export'));
        $exportResponse->assertOk();
        $this->assertStringContainsString('text/csv', (string) $exportResponse->headers->get('content-type'));
    }

    public function test_only_owner_can_delete_walk_in_visit(): void
    {
        $owner = User::factory()->create(['role' => 'owner', 'status' => 'active']);
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $visit = WalkInVisit::factory()->create(['recorded_by' => $admin->id]);

        // Admin cannot delete
        $this->actingAs($admin)
            ->delete(route('admin.walk-in.destroy', $visit))
            ->assertForbidden();

        $this->assertDatabaseHas('walk_in_visits', ['id' => $visit->id]);

        // Owner can delete
        $this->actingAs($owner)
            ->delete(route('admin.walk-in.destroy', $visit))
            ->assertRedirect(route('admin.walk-in.index'));

        $this->assertDatabaseMissing('walk_in_visits', ['id' => $visit->id]);
    }

    public function test_trainer_and_member_are_forbidden_from_walk_in_routes(): void
    {
        $trainer = User::factory()->create(['role' => 'trainer', 'status' => 'active']);
        $member = User::factory()->create(['role' => 'member', 'status' => 'active']);

        $this->actingAs($trainer)->get(route('admin.walk-in.index'))->assertForbidden();
        $this->actingAs($member)->get(route('admin.walk-in.index'))->assertForbidden();
    }

    public function test_owner_can_update_walk_in_default_price_in_settings(): void
    {
        $owner = User::factory()->create(['role' => 'owner', 'status' => 'active']);

        $this->actingAs($owner)->put(route('admin.settings.operational.update'), [
            'change_deadline_hours' => 24,
            'min_booking_notice_hours' => 24,
            'session_duration_minutes' => 60,
            'auto_cancel_pending_hours_before' => 12,
            'qr_token_ttl' => 30,
            'walk_in_default_price' => 75000,
        ])->assertRedirect();

        $this->assertSame('75000', (string) Setting::get('walk_in_default_price'));
    }

    public function test_walk_in_revenue_and_count_are_included_in_owner_dashboard_and_csv_export(): void
    {
        $owner = User::factory()->create(['role' => 'owner', 'status' => 'active']);

        WalkInVisit::factory()->create([
            'amount' => 60000,
            'payment_method' => 'qris',
            'visit_date' => now('Asia/Jakarta')->toDateString(),
            'checked_in_at' => now('Asia/Jakarta'),
            'recorded_by' => $owner->id,
        ]);

        WalkInVisit::factory()->create([
            'amount' => 40000,
            'payment_method' => 'cash',
            'visit_date' => now('Asia/Jakarta')->toDateString(),
            'checked_in_at' => now('Asia/Jakarta'),
            'recorded_by' => $owner->id,
        ]);

        $dashboardResponse = $this->actingAs($owner)->get(route('admin.dashboard', ['period' => 'this_month']));
        $dashboardResponse->assertOk();
        $dashboardResponse->assertViewHas('walkInRevenue', 100000.0);
        $dashboardResponse->assertViewHas('walkInCount', 2);
        $dashboardResponse->assertViewHas('totalRevenue', 100000.0);
        $dashboardResponse->assertViewHas('totalCheckIns', 2);

        $exportResponse = $this->actingAs($owner)->get(route('admin.dashboard.export', ['period' => 'this_month']));
        $exportResponse->assertOk();
        $csvContent = $exportResponse->streamedContent();
        $this->assertStringContainsString('Pendapatan Tamu Harian (Walk-In)', $csvContent);
        $this->assertStringContainsString('100000', $csvContent);
    }
}
