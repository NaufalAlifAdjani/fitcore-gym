<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_email_verification_screen_can_be_rendered(): void
    {
        $user = User::factory()->unverified()->create();

        $response = $this->actingAs($user)->get('/verify-email');

        $response->assertStatus(200);
    }

    public function test_email_can_be_verified(): void
    {
        $user = User::factory()->unverified()->create();

        Event::fake();

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1($user->email)]
        );

        $response = $this->actingAs($user)->get($verificationUrl);

        Event::assertDispatched(Verified::class);
        $this->assertTrue($user->fresh()->hasVerifiedEmail());
        $response->assertRedirect(route('dashboard', absolute: false).'?verified=1');
    }

    public function test_email_is_not_verified_with_invalid_hash(): void
    {
        $user = User::factory()->unverified()->create();

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1('wrong-email')]
        );

        $this->actingAs($user)->get($verificationUrl);

        $this->assertFalse($user->fresh()->hasVerifiedEmail());
    }

    public function test_guest_can_verify_email_and_be_authenticated(): void
    {
        $user = User::factory()->unverified()->create();

        Event::fake();

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1($user->email)]
        );

        $response = $this->get($verificationUrl);

        Event::assertDispatched(Verified::class);
        $this->assertTrue($user->fresh()->hasVerifiedEmail());
        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('dashboard', absolute: false).'?verified=1');
    }

    public function test_member_verification_email_uses_fitcore_template_matching_trainer_design(): void
    {
        Notification::fake();

        $member = User::factory()->unverified()->create([
            'name' => 'Indah Member',
            'email' => 'indah@example.com',
            'role' => 'member',
        ]);

        $member->sendEmailVerificationNotification();

        Notification::assertSentTo($member, VerifyEmail::class, function (VerifyEmail $notification) use ($member): bool {
            $mailMessage = $notification->toMail($member);
            $html = view($mailMessage->view, $mailMessage->viewData)->render();

            $this->assertSame('Verifikasi Alamat Email - FitCore Gym', $mailMessage->subject);
            $this->assertStringContainsString('FITCORE', $html);
            $this->assertStringContainsString('Gym &amp; Performance Center', $html);
            $this->assertStringContainsString('Halo Indah Member,', $html);
            $this->assertStringContainsString('indah@example.com', $html);
            $this->assertStringContainsString('Verifikasi Email Saya', $html);
            $this->assertStringContainsString('FitCore Athletic Gym &amp; Performance Center', $html);
            $this->assertStringNotContainsString('Tim Laravel', $html);

            return true;
        });
    }
}
