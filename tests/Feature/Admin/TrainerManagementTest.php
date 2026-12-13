<?php

namespace Tests\Feature\Admin;

use App\Enums\PtSessionStatus;
use App\Mail\TrainerCredentialsMail;
use App\Models\MemberPtQuota;
use App\Models\PtSession;
use App\Models\TrainerProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\TestCase;

class TrainerManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['role' => 'owner']);
    }

    public function test_admin_can_view_trainer_management_page(): void
    {
        $trainer = User::factory()->trainer()->create(['name' => 'Coach Budi Santoso']);
        TrainerProfile::factory()->create([
            'user_id' => $trainer->id,
            'specialization' => 'Muscle Building',
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.trainers.index'));

        $response->assertOk();
        $response->assertSee('Manajemen Data Personal Trainer');
        $response->assertSee('Coach Budi Santoso');
        $response->assertSee('Muscle Building');
    }

    public function test_member_cannot_access_trainer_management(): void
    {
        $member = User::factory()->member()->create();

        $response = $this->actingAs($member)->get(route('admin.trainers.index'));

        $response->assertForbidden();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get(route('admin.trainers.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_admin_can_create_new_trainer_and_email_credentials_is_sent(): void
    {
        Mail::fake();

        $payload = [
            'name' => 'Coach Doni Pratama',
            'email' => 'donipratama@fitcore.my.id',
            'phone' => '081298765432',
            'shift' => 'pagi',
            'specialization' => 'Strength & Conditioning',
            'experience' => 5,
            'commission_rate' => 60000,
            'bio' => 'Pelatih bersertifikasi dengan fokus strength training.',
            'password' => 'RahasiaTrainer123',
            'send_email' => '1',
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.trainers.store'), $payload);

        $response->assertRedirect(route('admin.trainers.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'name' => 'Coach Doni Pratama',
            'email' => 'donipratama@fitcore.my.id',
            'role' => 'trainer',
            'status' => 'active',
        ]);

        $createdTrainer = User::where('email', 'donipratama@fitcore.my.id')->first();
        $this->assertNotNull($createdTrainer);
        $this->assertNotNull($createdTrainer->email_verified_at);

        $this->assertDatabaseHas('trainer_profiles', [
            'user_id' => $createdTrainer->id,
            'specialization' => 'Strength & Conditioning',
            'experience' => 5,
            'status' => 'active',
        ]);

        Mail::assertSent(TrainerCredentialsMail::class, function ($mail) use ($createdTrainer) {
            return $mail->hasTo('donipratama@fitcore.my.id') &&
                $mail->trainer->id === $createdTrainer->id &&
                $mail->plainPassword === 'RahasiaTrainer123';
        });
    }

    public function test_admin_trainer_creation_handles_smtp_failure_gracefully_with_warning_and_log(): void
    {
        Mail::shouldReceive('to')
            ->once()
            ->with('smtpgagal@fitcore.my.id')
            ->andThrow(new TransportException('Connection to "smtp.gmail.com:587" timed out.'));

        Log::shouldReceive('error')
            ->once()
            ->withArgs(function (string $message, array $context): bool {
                return str_contains($message, 'Gagal mengirimkan email kredensial trainer via SMTP')
                    && ($context['email'] ?? null) === 'smtpgagal@fitcore.my.id'
                    && ($context['exception'] ?? null) === TransportException::class
                    && isset($context['trace']);
            });

        $payload = [
            'name' => 'Coach SMTP Gagal',
            'email' => 'smtpgagal@fitcore.my.id',
            'phone' => '081234500001',
            'shift' => 'sore',
            'specialization' => 'Functional Training',
            'experience' => 3,
            'commission_rate' => 65000,
            'send_email' => '1',
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.trainers.store'), $payload);

        $response->assertRedirect(route('admin.trainers.index'));
        $response->assertSessionHas('success');
        $response->assertSessionHas('warning');

        $createdTrainer = User::where('email', 'smtpgagal@fitcore.my.id')->first();
        $this->assertNotNull($createdTrainer);
        $this->assertNotNull($createdTrainer->email_verified_at);

        $this->assertDatabaseHas('trainer_profiles', [
            'user_id' => $createdTrainer->id,
            'specialization' => 'Functional Training',
            'experience' => 3,
            'commission_rate' => 65000,
            'status' => 'active',
        ]);

        $followResponse = $this->actingAs($this->admin)->get(route('admin.trainers.index'));
        $followResponse->assertOk();
        $followResponse->assertSee('Peringatan Pengiriman Email!');
        $followResponse->assertSee('gagal dikirim karena kendala server SMTP');
    }

    public function test_admin_can_create_trainer_without_sending_email_when_unchecked(): void
    {
        Mail::fake();

        $payload = [
            'name' => 'Coach Tanpa Email',
            'email' => 'noemail@fitcore.my.id',
            'phone' => '081234500002',
            'shift' => 'pagi',
            'specialization' => 'Cardio Endurance',
            'experience' => 2,
            'commission_rate' => 60000,
            'send_email' => '0',
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.trainers.store'), $payload);

        $response->assertRedirect(route('admin.trainers.index'));
        $response->assertSessionHas('success');
        $response->assertSessionMissing('warning');

        $this->assertDatabaseHas('users', [
            'email' => 'noemail@fitcore.my.id',
            'role' => 'trainer',
        ]);

        Mail::assertNothingSent();
    }

    public function test_admin_cannot_create_trainer_with_duplicate_email(): void
    {
        User::factory()->create(['email' => 'existing@fitcore.my.id']);

        $payload = [
            'name' => 'Trainer Duplikat',
            'email' => 'existing@fitcore.my.id',
            'phone' => '081234567890',
            'specialization' => 'Cardio',
            'experience' => 2,
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.trainers.store'), $payload);

        $response->assertSessionHasErrors('email');
        $this->assertEquals(1, User::where('email', 'existing@fitcore.my.id')->count());
    }

    public function test_admin_can_update_existing_trainer(): void
    {
        $trainer = User::factory()->trainer()->create([
            'name' => 'Coach Lama',
            'email' => 'coach.lama@fitcore.my.id',
            'phone' => '0811111111',
            'status' => 'active',
        ]);

        $profile = TrainerProfile::factory()->create([
            'user_id' => $trainer->id,
            'specialization' => 'Old Spec',
            'experience' => 1,
            'status' => 'active',
        ]);

        $payload = [
            'name' => 'Coach Baru Diperbarui',
            'email' => 'coach.baru@fitcore.my.id',
            'phone' => '0822222222',
            'shift' => 'sore',
            'specialization' => 'Weight Loss Specialist',
            'experience' => 4,
            'commission_rate' => 75000,
            'bio' => 'Bio baru yang diperbarui.',
            'status' => 'active',
        ];

        $response = $this->actingAs($this->admin)->put(route('admin.trainers.update', $trainer), $payload);

        $response->assertRedirect(route('admin.trainers.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id' => $trainer->id,
            'name' => 'Coach Baru Diperbarui',
            'email' => 'coach.baru@fitcore.my.id',
            'shift' => 'sore',
        ]);

        $this->assertDatabaseHas('trainer_profiles', [
            'user_id' => $trainer->id,
            'specialization' => 'Weight Loss Specialist',
            'experience' => 4,
            'commission_rate' => 75000,
        ]);
    }

    public function test_admin_can_update_trainer_phone_with_local_test_email(): void
    {
        $trainer = User::factory()->trainer()->create([
            'name' => 'Trainer Utama',
            'email' => 'trainer@fitcore.test',
            'phone' => '081299990005',
            'shift' => 'pagi',
            'status' => 'active',
        ]);

        TrainerProfile::factory()->create([
            'user_id' => $trainer->id,
            'specialization' => 'Fat Loss & Functional Fitness',
            'experience' => 5,
            'commission_rate' => 60000,
            'status' => 'active',
        ]);

        $payload = [
            'name' => 'Trainer Utama',
            'email' => 'trainer@fitcore.test',
            'phone' => '081234567890',
            'shift' => 'pagi',
            'specialization' => 'Fat Loss & Functional Fitness',
            'experience' => 5,
            'commission_rate' => 60000,
            'status' => 'active',
        ];

        $response = $this->actingAs($this->admin)->put(route('admin.trainers.update', $trainer), $payload);

        $response->assertRedirect(route('admin.trainers.index'));
        $response->assertSessionHas('success');

        $this->assertEquals('6281234567890', $trainer->fresh()->phone);
    }

    public function test_admin_can_toggle_trainer_status(): void
    {
        $trainer = User::factory()->trainer()->create(['status' => 'active']);
        TrainerProfile::factory()->create(['user_id' => $trainer->id, 'status' => 'active']);

        // Nonaktifkan
        $response = $this->actingAs($this->admin)->patch(route('admin.trainers.toggle-status', $trainer));
        $response->assertRedirect(route('admin.trainers.index'));
        $this->assertEquals('inactive', $trainer->fresh()->status);
        $this->assertEquals('inactive', $trainer->trainerProfile->fresh()->status);

        // Aktifkan kembali
        $response = $this->actingAs($this->admin)->patch(route('admin.trainers.toggle-status', $trainer));
        $response->assertRedirect(route('admin.trainers.index'));
        $this->assertEquals('active', $trainer->fresh()->status);
        $this->assertEquals('active', $trainer->trainerProfile->fresh()->status);
    }

    public function test_admin_can_delete_trainer_without_active_sessions(): void
    {
        $trainer = User::factory()->trainer()->create();
        TrainerProfile::factory()->create(['user_id' => $trainer->id]);

        $response = $this->actingAs($this->admin)->delete(route('admin.trainers.destroy', $trainer));

        $response->assertRedirect(route('admin.trainers.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('users', ['id' => $trainer->id]);
        $this->assertDatabaseMissing('trainer_profiles', ['user_id' => $trainer->id]);
    }

    public function test_admin_cannot_delete_trainer_with_active_pt_sessions(): void
    {
        $trainer = User::factory()->trainer()->create();
        TrainerProfile::factory()->create(['user_id' => $trainer->id]);

        $member = User::factory()->member()->create();
        $quota = MemberPtQuota::factory()->create(['member_id' => $member->id]);

        PtSession::factory()->create([
            'member_id' => $member->id,
            'trainer_id' => $trainer->id,
            'member_pt_quota_id' => $quota->id,
            'status' => PtSessionStatus::Confirmed->value,
        ]);

        $response = $this->actingAs($this->admin)->delete(route('admin.trainers.destroy', $trainer));

        $response->assertRedirect(route('admin.trainers.index'));
        $response->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $trainer->id]);
    }

    public function test_admin_can_export_trainers_csv_with_sessions_and_commissions(): void
    {
        $trainer = User::factory()->trainer()->create([
            'name' => 'Coach Rama Export',
            'email' => 'rama.export@fitcore.test',
            'phone' => '081288887777',
            'shift' => 'sore',
            'status' => 'active',
        ]);
        TrainerProfile::factory()->create([
            'user_id' => $trainer->id,
            'specialization' => 'Hypertrophy',
            'experience' => 7,
            'commission_rate' => 85000,
            'status' => 'active',
        ]);

        $member = User::factory()->member()->create();
        $quota = MemberPtQuota::factory()->create(['member_id' => $member->id]);

        PtSession::factory()->create([
            'member_id' => $member->id,
            'trainer_id' => $trainer->id,
            'member_pt_quota_id' => $quota->id,
            'status' => PtSessionStatus::Completed->value,
            'trainer_earnings' => 85000,
        ]);

        PtSession::factory()->create([
            'member_id' => $member->id,
            'trainer_id' => $trainer->id,
            'member_pt_quota_id' => $quota->id,
            'status' => PtSessionStatus::Confirmed->value,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.trainers.export'));

        $response->assertOk();
        $this->assertTrue(str_contains((string) $response->headers->get('content-type'), 'text/csv'));

        $content = $response->streamedContent();
        $this->assertStringContainsString('LAPORAN MANAJEMEN PERSONAL TRAINER FITCORE GYM', $content);
        $this->assertStringContainsString('Coach Rama Export', $content);
        $this->assertStringContainsString('Hypertrophy', $content);
        $this->assertStringContainsString('Sore (14:00 – 22:00 WIB)', $content);
        $this->assertStringContainsString('85000', $content);
    }

    public function test_admin_trainer_export_respects_filters(): void
    {
        $trainerPagi = User::factory()->trainer()->create([
            'name' => 'Coach Pagi Aktif',
            'shift' => 'pagi',
            'status' => 'active',
        ]);
        TrainerProfile::factory()->create([
            'user_id' => $trainerPagi->id,
            'specialization' => 'Strength',
            'status' => 'active',
        ]);

        $trainerSore = User::factory()->trainer()->create([
            'name' => 'Coach Sore Nonaktif',
            'shift' => 'sore',
            'status' => 'inactive',
        ]);
        TrainerProfile::factory()->create([
            'user_id' => $trainerSore->id,
            'specialization' => 'Cardio',
            'status' => 'inactive',
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.trainers.export', [
            'status' => 'active',
            'shift' => 'pagi',
            'specialization' => 'Strength',
        ]));

        $response->assertOk();
        $content = $response->streamedContent();

        $this->assertStringContainsString('Coach Pagi Aktif', $content);
        $this->assertStringNotContainsString('Coach Sore Nonaktif', $content);
    }

    public function test_non_admin_cannot_export_trainers_csv(): void
    {
        $member = User::factory()->member()->create();
        $trainer = User::factory()->trainer()->create();

        $this->actingAs($member)
            ->get(route('admin.trainers.export'))
            ->assertForbidden();

        $this->actingAs($trainer)
            ->get(route('admin.trainers.export'))
            ->assertForbidden();
    }

    public function test_guest_cannot_export_trainers_csv(): void
    {
        $this->get(route('admin.trainers.export'))
            ->assertRedirect(route('login'));
    }

    public function test_trainer_management_page_renders_export_button_with_active_filters(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.trainers.index', [
            'status' => 'active',
            'shift' => 'pagi',
        ]));

        $response->assertOk()
            ->assertSee('Unduh Laporan (CSV)')
            ->assertSee(route('admin.trainers.export', [
                'status' => 'active',
                'shift' => 'pagi',
            ]));
    }

    public function test_admin_trainer_export_neutralizes_malicious_filter_parameters(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.trainers.export', [
            'status' => '=CMD("calc")',
            'shift' => '+SUM(1,2)',
            'specialization' => ' =HYPERLINK("https://evil.test")',
        ]));

        $response->assertOk();
        $content = $response->streamedContent();

        $this->assertStringContainsString('"Filter Status",ALL', $content);
        $this->assertStringContainsString('"Filter Shift",ALL', $content);
        $this->assertStringNotContainsString('=CMD', $content);
        $this->assertStringNotContainsString('+SUM', $content);
        $this->assertStringContainsString("'=HYPERLINK(", $content);
    }

    public function test_deactivating_trainer_clears_remember_token_and_database_sessions(): void
    {
        config(['session.driver' => 'database']);

        $trainer = User::factory()->trainer()->create([
            'status' => 'active',
            'remember_token' => 'sample-remember-token',
        ]);
        TrainerProfile::factory()->create(['user_id' => $trainer->id, 'status' => 'active']);

        DB::table('sessions')->insert([
            'id' => 'trainer-session-123',
            'user_id' => $trainer->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'PHPUnit',
            'payload' => base64_encode('a:0:{}'),
            'last_activity' => time(),
        ]);

        $response = $this->actingAs($this->admin)->patch(route('admin.trainers.toggle-status', $trainer));

        $response->assertRedirect(route('admin.trainers.index'));
        $this->assertEquals('inactive', $trainer->fresh()->status);
        $this->assertNull($trainer->fresh()->remember_token);
        $this->assertDatabaseMissing('sessions', ['id' => 'trainer-session-123']);
    }
}
