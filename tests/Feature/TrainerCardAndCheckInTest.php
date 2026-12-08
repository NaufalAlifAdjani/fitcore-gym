<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\CheckIn;
use App\Models\QrToken;
use App\Models\TrainerProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrainerCardAndCheckInTest extends TestCase
{
    use RefreshDatabase;

    public function test_trainer_can_view_digital_card_and_generate_dynamic_qr(): void
    {
        $trainer = User::factory()->create([
            'role' => 'trainer',
            'status' => 'active',
            'shift' => 'pagi',
        ]);

        TrainerProfile::create([
            'user_id' => $trainer->id,
            'specialization' => 'Strength & Conditioning',
            'experience' => 4,
            'status' => 'active',
        ]);

        $this->actingAs($trainer)
            ->get(route('trainer.card'))
            ->assertOk()
            ->assertSee($trainer->name)
            ->assertSee($trainer->trainerCode());

        $tokenResponse = $this->actingAs($trainer)->postJson(route('trainer.card.qr-token'));
        $tokenResponse->assertOk()->assertJsonStructure(['token', 'expires_at_unix', 'ttl']);

        $token = (string) $tokenResponse->json('token');

        $svgResponse = $this->actingAs($trainer)->get(route('trainer.card.qr-svg', ['token' => $token]));
        $svgResponse->assertOk();
        $this->assertStringContainsString('image/svg+xml', (string) $svgResponse->headers->get('content-type'));
    }

    public function test_admin_can_check_in_trainer_via_dynamic_qr_and_record_is_saved(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $trainer = User::factory()->create(['role' => 'trainer', 'status' => 'active', 'shift' => 'pagi']);

        TrainerProfile::create([
            'user_id' => $trainer->id,
            'specialization' => 'HIIT',
            'experience' => 3,
            'status' => 'active',
        ]);

        $qrToken = QrToken::create([
            'member_id' => $trainer->id,
            'token' => bin2hex(random_bytes(16)),
            'expires_at' => now()->addSeconds(30),
        ]);

        $response = $this->actingAs($admin)->postJson(route('admin.checkin.store'), [
            'qr_token' => $qrToken->token,
        ]);

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'visitor_type' => 'trainer',
                'member_name' => $trainer->name,
                'member_code' => $trainer->trainerCode(),
            ]);

        $this->assertDatabaseHas('check_ins', [
            'member_id' => $trainer->id,
            'membership_id' => null,
            'visitor_type' => 'trainer',
            'method' => 'qr_code',
            'checked_by' => $admin->id,
        ]);

        $this->assertNotNull($qrToken->fresh()->used_at);
    }

    public function test_owner_can_check_in_trainer_manually_by_trainer_code_and_cooldown_applies(): void
    {
        $owner = User::factory()->create(['role' => 'owner', 'status' => 'active']);
        $trainer = User::factory()->create(['role' => 'trainer', 'status' => 'active', 'shift' => 'sore']);

        TrainerProfile::create([
            'user_id' => $trainer->id,
            'specialization' => 'Cardio',
            'experience' => 2,
            'status' => 'active',
        ]);

        $this->actingAs($owner)->postJson(route('admin.checkin.store'), [
            'qr_token' => $trainer->trainerCode(),
        ])->assertOk()->assertJson([
            'success' => true,
            'visitor_type' => 'trainer',
            'method' => 'manual',
        ]);

        // Immediate second check-in must hit 10-minute cooldown (429)
        $this->actingAs($owner)->postJson(route('admin.checkin.store'), [
            'qr_token' => $trainer->email,
        ])->assertStatus(429);

        $this->assertSame(1, CheckIn::where('member_id', $trainer->id)->count());

        // Trainer check-ins should NOT inflate gym customer totalCheckIns on Owner dashboard
        $dashboard = $this->actingAs($owner)->get(route('admin.dashboard', ['period' => 'this_month']));
        $dashboard->assertOk();
        $dashboard->assertViewHas('totalCheckIns', 0);
    }

    public function test_inactive_trainer_cannot_check_in(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $trainer = User::factory()->create(['role' => 'trainer', 'status' => 'inactive']);

        TrainerProfile::create([
            'user_id' => $trainer->id,
            'specialization' => 'Yoga',
            'experience' => 5,
            'status' => 'inactive',
        ]);

        $this->actingAs($admin)->postJson(route('admin.checkin.store'), [
            'qr_token' => $trainer->trainerCode(),
        ])->assertStatus(422)->assertJson(['success' => false]);

        $this->assertDatabaseCount('check_ins', 0);
    }
}
