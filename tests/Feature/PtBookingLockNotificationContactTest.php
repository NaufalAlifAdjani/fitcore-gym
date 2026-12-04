<?php

namespace Tests\Feature;

use App\Enums\PtSessionStatus;
use App\Models\MemberProfile;
use App\Models\MemberPtQuota;
use App\Models\PtSession;
use App\Models\TrainerProfile;
use App\Models\User;
use App\Notifications\ChoosePtScheduleNotification;
use App\Notifications\NewSessionRequestedNotification;
use App\Notifications\SessionConfirmedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PtBookingLockNotificationContactTest extends TestCase
{
    use RefreshDatabase;

    private function createTrainerWithProfile(string $name, string $phone = '0812-3456-7890', string $shift = 'pagi'): User
    {
        $trainer = User::factory()->trainer()->create([
            'name' => $name,
            'phone' => $phone,
            'shift' => $shift,
        ]);

        TrainerProfile::factory()->create([
            'user_id' => $trainer->id,
            'specialization' => 'Hypertrophy & Strength',
            'experience' => 5,
        ]);

        return $trainer;
    }

    public function test_member_booking_page_locks_trainer_and_ignores_query_param_override(): void
    {
        $member = User::factory()->member()->create();
        $assignedTrainer = $this->createTrainerWithProfile('Coach Rama Terkunci', '081211112222');
        $otherTrainer = $this->createTrainerWithProfile('Coach Dimas Lain', '081233334444');

        MemberPtQuota::factory()->create([
            'member_id' => $member->id,
            'trainer_id' => $assignedTrainer->id,
            'total_sessions' => 10,
            'used_sessions' => 0,
            'remaining_sessions' => 10,
            'end_date' => now()->addMonth(),
        ]);

        // Desktop booking page with manipulated ?trainer_id
        $desktopResponse = $this->actingAs($member)
            ->get(route('pt-sessions.create', ['trainer_id' => $otherTrainer->id]));

        $desktopResponse->assertStatus(200);
        $desktopResponse->assertSee('Coach Rama Terkunci');
        $desktopResponse->assertDontSee('Coach Dimas Lain');
        $desktopResponse->assertSee('Ringkasan Booking');
        $desktopResponse->assertDontSee('Pilih Pelatih');

        // Mobile booking page with manipulated ?trainer_id
        $mobileResponse = $this->actingAs($member)
            ->get(route('mobile.member.pt-sessions.create', ['trainer_id' => $otherTrainer->id]));

        $mobileResponse->assertStatus(200);
        $mobileResponse->assertSee('Coach Rama Terkunci');
        $mobileResponse->assertDontSee('Coach Dimas Lain');
        $mobileResponse->assertSee('Pelatih Paket Anda');
        $mobileResponse->assertDontSee('1. Pilih Trainer');
    }

    public function test_member_cannot_post_booking_with_different_trainer_than_locked_quota_trainer(): void
    {
        Notification::fake();

        $member = User::factory()->member()->create();
        $assignedTrainer = $this->createTrainerWithProfile('Coach Rama Terkunci', '081211112222', 'pagi');
        $otherTrainer = $this->createTrainerWithProfile('Coach Dimas Lain', '081233334444', 'pagi');

        $quota = MemberPtQuota::factory()->create([
            'member_id' => $member->id,
            'trainer_id' => $assignedTrainer->id,
            'total_sessions' => 8,
            'used_sessions' => 0,
            'remaining_sessions' => 8,
            'end_date' => now()->addMonth(),
        ]);

        $targetDate = now()->addDays(2)->toDateString();

        // Attempting to submit another trainer_id must fail
        $failedResponse = $this->actingAs($member)->post(route('pt-sessions.store'), [
            'trainer_id' => $otherTrainer->id,
            'session_date' => $targetDate,
            'start_time' => '09:00',
        ]);

        $failedResponse->assertSessionHasErrors('booking_error');
        $this->assertDatabaseCount('pt_sessions', 0);
        $this->assertEquals(8, $quota->fresh()->remaining_sessions);

        // Submitting with assigned trainer succeeds
        $successResponse = $this->actingAs($member)->post(route('pt-sessions.store'), [
            'trainer_id' => $assignedTrainer->id,
            'session_date' => $targetDate,
            'start_time' => '09:00',
        ]);

        $successResponse->assertRedirectContains(route('pt-sessions.index'));
        $this->assertDatabaseHas('pt_sessions', [
            'member_id' => $member->id,
            'trainer_id' => $assignedTrainer->id,
            'session_date' => $targetDate,
            'start_time' => '09:00:00',
        ]);
        $this->assertEquals(7, $quota->fresh()->remaining_sessions);
    }

    public function test_slot_endpoint_forces_locked_trainer_for_member(): void
    {
        $member = User::factory()->member()->create();
        $assignedTrainer = $this->createTrainerWithProfile('Coach Rama Terkunci');
        $otherTrainer = $this->createTrainerWithProfile('Coach Dimas Lain');

        MemberPtQuota::factory()->create([
            'member_id' => $member->id,
            'trainer_id' => $assignedTrainer->id,
            'remaining_sessions' => 5,
            'end_date' => now()->addMonth(),
        ]);

        $response = $this->actingAs($member)->getJson(route('pt-sessions.slots', [
            'trainer_id' => $otherTrainer->id,
            'date' => now()->addDays(2)->toDateString(),
        ]));

        $response->assertStatus(200);
        $response->assertJsonPath('trainer.id', $assignedTrainer->id);
        $response->assertJsonPath('trainer.name', 'Coach Rama Terkunci');
    }

    public function test_only_admin_can_change_members_trainer_and_updates_active_quota(): void
    {
        Notification::fake();

        $admin = User::factory()->admin()->create();
        $member = User::factory()->member()->create([
            'phone' => '081111111111',
        ]);
        MemberProfile::create([
            'user_id' => $member->id,
            'member_code' => '#FC-TEST',
        ]);

        $trainerA = $this->createTrainerWithProfile('Coach Lama', '081200001111', 'pagi');
        $trainerB = $this->createTrainerWithProfile('Coach Baru', '081200002222', 'pagi');

        $quota = MemberPtQuota::factory()->create([
            'member_id' => $member->id,
            'trainer_id' => $trainerA->id,
            'remaining_sessions' => 5,
            'end_date' => now()->addMonth(),
        ]);

        // Admin reassigns trainer from A to B
        $updateResponse = $this->actingAs($admin)->put(route('admin.members.update', $member), [
            'name' => $member->name,
            'email' => $member->email,
            'phone' => $member->phone,
            'status' => 'active',
            'gender' => 'Laki-laki',
            'trainer_id' => $trainerB->id,
        ]);

        $updateResponse->assertRedirect(route('admin.members.index'));
        $this->assertEquals($trainerB->id, $member->memberProfile->fresh()->trainer_id);
        $this->assertEquals($trainerB->id, $quota->fresh()->trainer_id);

        $targetDate = now()->addDays(2)->toDateString();

        // Member can no longer book with old trainer A
        $this->actingAs($member)->post(route('pt-sessions.store'), [
            'trainer_id' => $trainerA->id,
            'session_date' => $targetDate,
            'start_time' => '09:00',
        ])->assertSessionHasErrors('booking_error');

        // Member can now book with admin-assigned trainer B
        $this->actingAs($member)->post(route('pt-sessions.store'), [
            'trainer_id' => $trainerB->id,
            'session_date' => $targetDate,
            'start_time' => '09:00',
        ])->assertRedirectContains(route('pt-sessions.index'));

        $this->assertDatabaseHas('pt_sessions', [
            'member_id' => $member->id,
            'trainer_id' => $trainerB->id,
        ]);
    }

    public function test_mobile_member_and_trainer_layouts_render_working_notification_bell(): void
    {
        $member = User::factory()->member()->create();
        $trainer = $this->createTrainerWithProfile('Coach Sarah');

        $quota = MemberPtQuota::factory()->create([
            'member_id' => $member->id,
            'trainer_id' => $trainer->id,
            'remaining_sessions' => 5,
            'end_date' => now()->addMonth(),
        ]);

        $session = PtSession::factory()->create([
            'member_id' => $member->id,
            'trainer_id' => $trainer->id,
            'member_pt_quota_id' => $quota->id,
            'session_date' => now()->addDays(2)->toDateString(),
            'start_time' => '09:00:00',
            'end_time' => '10:00:00',
            'status' => PtSessionStatus::Confirmed,
        ]);

        // Send database notifications directly
        $member->notifyNow(new SessionConfirmedNotification($session));
        $member->notifyNow(new ChoosePtScheduleNotification($quota->id, 'Paket 8 Sesi', $trainer->id));
        $trainer->notifyNow(new NewSessionRequestedNotification($session));

        // Mobile Member Dashboard renders bell, unread count & notification items
        $memberMobileResponse = $this->actingAs($member)->get(route('mobile.member.dashboard'));
        $memberMobileResponse->assertStatus(200);
        $memberMobileResponse->assertSee('aria-label="Notifikasi"', false);
        $memberMobileResponse->assertSee('2 baru');
        $memberMobileResponse->assertSee('Tandai semua dibaca');
        $memberMobileResponse->assertSee('Sesi PT Dikonfirmasi');

        // Mobile Trainer Dashboard renders bell, unread count & notification items
        $trainerMobileResponse = $this->actingAs($trainer)->get(route('mobile.trainer.dashboard'));
        $trainerMobileResponse->assertStatus(200);
        $trainerMobileResponse->assertSee('aria-label="Notifikasi"', false);
        $trainerMobileResponse->assertSee('1 baru');
        $trainerMobileResponse->assertSee('Tandai semua dibaca');

        // Clicking notification from /m/dashboard marks as read and redirects to mobile route
        $firstNotification = $member->unreadNotifications()->first();
        $readResponse = $this->actingAs($member)
            ->withHeader('Referer', route('mobile.member.dashboard'))
            ->post(route('notifications.read', $firstNotification->id));

        $readResponse->assertRedirect();
        $this->assertStringContainsString('/m/', (string) $readResponse->headers->get('Location'));
        $this->assertNotNull($firstNotification->fresh()->read_at);

        // Mark all as read works from mobile
        $markAllResponse = $this->actingAs($member)
            ->from(route('mobile.member.dashboard'))
            ->post(route('notifications.mark-all-read'));

        $markAllResponse->assertRedirect(route('mobile.member.dashboard'));
        $this->assertEquals(0, $member->fresh()->unreadNotifications()->count());
    }

    public function test_user_whatsapp_url_normalizes_indonesian_phone_numbers(): void
    {
        $userZero = User::factory()->create(['phone' => '0812-3456-7890']);
        $userPlus = User::factory()->create(['phone' => '+62 813 9876 5432']);
        $userEight = User::factory()->create(['phone' => '81122334455']);
        $userEmpty = User::factory()->create(['phone' => null]);

        $this->assertEquals('https://wa.me/6281234567890', $userZero->getWhatsappUrl());
        $this->assertEquals('https://wa.me/6281234567890?text=Halo%20Coach', $userZero->getWhatsappUrl('Halo Coach'));
        $this->assertEquals('https://wa.me/6281398765432', $userPlus->getWhatsappUrl());
        $this->assertEquals('https://wa.me/6281122334455', $userEight->getWhatsappUrl());
        $this->assertNull($userEmpty->getWhatsappUrl());
    }

    public function test_hubungi_pt_button_renders_across_member_desktop_and_mobile_pages(): void
    {
        $member = User::factory()->member()->create(['name' => 'Andi Member']);
        $trainer = $this->createTrainerWithProfile('Coach Rama', '0812-9988-7766', 'pagi');

        $quota = MemberPtQuota::factory()->create([
            'member_id' => $member->id,
            'trainer_id' => $trainer->id,
            'total_sessions' => 10,
            'used_sessions' => 1,
            'remaining_sessions' => 9,
            'end_date' => now()->addMonth(),
        ]);

        $session = PtSession::factory()->create([
            'member_id' => $member->id,
            'trainer_id' => $trainer->id,
            'member_pt_quota_id' => $quota->id,
            'session_date' => now()->addDays(2)->toDateString(),
            'start_time' => '09:00:00',
            'end_time' => '10:00:00',
            'status' => PtSessionStatus::Confirmed,
        ]);

        $expectedWaPrefix = 'https://wa.me/6281299887766';

        // 1. Desktop Member Dashboard
        $this->actingAs($member)->get(route('member.dashboard'))
            ->assertStatus(200)
            ->assertSee('Hubungi PT')
            ->assertSee($expectedWaPrefix);

        // 2. Desktop PT Sessions Index
        $this->actingAs($member)->get(route('pt-sessions.index'))
            ->assertStatus(200)
            ->assertSee('Hubungi PT')
            ->assertSee($expectedWaPrefix);

        // 3. Desktop PT Booking Page (hanya ringkasan booking dengan nama PT terkunci, tanpa kartu profil PT lengkap)
        $this->actingAs($member)->get(route('pt-sessions.create'))
            ->assertStatus(200)
            ->assertSee('Ringkasan Booking')
            ->assertSee('Coach Rama');

        // 4. Mobile Member Dashboard
        $this->actingAs($member)->get(route('mobile.member.dashboard'))
            ->assertStatus(200)
            ->assertSee('Hubungi PT')
            ->assertSee($expectedWaPrefix);

        // 5. Mobile PT Sessions Index
        $this->actingAs($member)->get(route('mobile.member.pt-sessions.index'))
            ->assertStatus(200)
            ->assertSee('Hubungi PT')
            ->assertSee($expectedWaPrefix);

        // 6. Mobile PT Booking Page (hanya ringkasan booking dengan nama PT terkunci, tanpa kartu profil PT lengkap)
        $this->actingAs($member)->get(route('mobile.member.pt-sessions.create'))
            ->assertStatus(200)
            ->assertSee('Ringkasan Booking')
            ->assertSee('Coach Rama');

        // 7. Mobile PT Session Detail Page (bug fix: uses users.phone instead of nonexistent trainerProfile->phone)
        $this->actingAs($member)->get(route('mobile.member.pt-sessions.show', $session->id))
            ->assertStatus(200)
            ->assertSee('Hubungi PT')
            ->assertSee($expectedWaPrefix);
    }
}
