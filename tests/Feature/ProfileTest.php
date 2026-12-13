<?php

namespace Tests\Feature;

use App\Models\TrainerProfile;
use App\Models\User;
use App\Services\ProfilePhotoService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/profile');

        $response->assertOk();
    }

    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertSame('Test User', $user->name);
        $this->assertSame('test@example.com', $user->email);
        $this->assertNull($user->email_verified_at);
    }

    public function test_profile_photo_can_be_uploaded(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $file = UploadedFile::fake()->image('profile.jpg', 300, 300);

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Member Name',
                'email' => $user->email,
                'avatar' => $file,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertNotNull($user->avatar);
        $this->assertTrue($user->hasProfilePhoto());
        Storage::disk('public')->assertExists($user->avatar);
    }

    public function test_email_verification_status_is_unchanged_when_the_email_address_is_unchanged(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => $user->email,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertNotNull($user->refresh()->email_verified_at);
    }

    public function test_user_can_delete_their_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->delete('/profile', [
                'password' => 'password',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/');

        $this->assertGuest();
        $this->assertNull($user->fresh());
    }

    public function test_correct_password_must_be_provided_to_delete_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->delete('/profile', [
                'password' => 'wrong-password',
            ]);

        $response
            ->assertSessionHasErrorsIn('userDeletion', 'password')
            ->assertRedirect('/profile');

        $this->assertNotNull($user->fresh());
    }

    public function test_large_dimension_profile_photo_is_compressed_and_stored(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $file = UploadedFile::fake()->image('large-photo.jpg', 1800, 1800);

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => $user->name,
                'email' => $user->email,
                'avatar' => $file,
            ]);

        $response->assertSessionHasNoErrors()->assertRedirect('/profile');

        $user->refresh();
        $this->assertNotNull($user->avatar);
        Storage::disk('public')->assertExists($user->avatar);
    }

    public function test_oversized_profile_photo_is_rejected_with_upload_limit_message(): void
    {
        Storage::fake('public');

        $limits = ProfilePhotoService::getUploadLimits();
        $user = User::factory()->create();
        $oversizedFile = UploadedFile::fake()->create('huge.jpg', $limits['effective_max_kb'] + 512, 'image/jpeg');

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->patch('/profile', [
                'name' => $user->name,
                'email' => $user->email,
                'avatar' => $oversizedFile,
            ]);

        $response->assertSessionHasErrors('avatar')
            ->assertRedirect('/profile');
    }

    public function test_post_too_large_exception_is_handled_gracefully(): void
    {
        Route::post('/_test-post-too-large', function () {
            throw new PostTooLargeException('Content too large');
        })->middleware('web');

        $user = User::factory()->create();

        $jsonResponse = $this->actingAs($user)->postJson('/_test-post-too-large');
        $jsonResponse->assertStatus(413)->assertJsonStructure(['message', 'errors' => ['avatar']]);

        $webResponse = $this->actingAs($user)->from('/profile')->post('/_test-post-too-large');
        $webResponse->assertRedirect('/profile')->assertSessionHasErrors('avatar');

        Route::post('/_test-payment-post-too-large', function () {
            throw new PostTooLargeException('Content too large');
        })->middleware('web');

        $paymentJsonResponse = $this->actingAs($user)->postJson('/_test-payment-post-too-large');
        $paymentJsonResponse->assertStatus(413)->assertJsonStructure(['message', 'errors' => ['proof_image']]);
    }

    public function test_trainer_can_view_and_update_profile_settings_on_desktop_and_mobile(): void
    {
        Storage::fake('public');

        $trainer = User::factory()->create([
            'role' => 'trainer',
            'name' => 'Coach Dika',
            'shift' => 'pagi',
        ]);
        TrainerProfile::create([
            'user_id' => $trainer->id,
            'specialization' => 'Cardio',
            'experience' => 2,
            'commission_rate' => 75000,
        ]);

        $this->actingAs($trainer)->get('/profile')
            ->assertOk()
            ->assertSee('Spesialisasi Kepelatihan')
            ->assertSee('Pengalaman Melatih');

        $avatar = UploadedFile::fake()->image('coach.jpg', 400, 400);

        $desktopResponse = $this->actingAs($trainer)->patch('/profile', [
            'name' => 'Coach Dika Updated',
            'email' => $trainer->email,
            'phone' => '08123456789',
            'specialization' => 'Strength & Conditioning',
            'experience' => 6,
            'bio' => 'Berpengalaman melatih atlet dan pemula.',
            'avatar' => $avatar,
        ]);

        $desktopResponse->assertSessionHasNoErrors()->assertRedirect('/profile');

        $trainer->refresh()->load('trainerProfile');
        $this->assertSame('Coach Dika Updated', $trainer->name);
        $this->assertSame('628123456789', $trainer->phone);
        $this->assertNotNull($trainer->avatar);
        $this->assertSame('Strength & Conditioning', $trainer->trainerProfile->specialization);
        $this->assertSame(6, $trainer->trainerProfile->experience);
        $this->assertSame('Berpengalaman melatih atlet dan pemula.', $trainer->trainerProfile->bio);
        $this->assertSame(75000, $trainer->trainerProfile->commission_rate);

        $mobileResponse = $this->actingAs($trainer)
            ->from('/m/trainer/profile')
            ->patch('/profile', [
                'from_mobile' => '1',
                'name' => 'Coach Dika Mobile',
                'email' => $trainer->email,
                'specialization' => 'Functional Training',
                'experience' => 7,
            ]);

        $mobileResponse->assertSessionHasNoErrors()
            ->assertRedirect(route('mobile.trainer.profile.index'));

        $this->assertSame('Coach Dika Mobile', $trainer->fresh()->name);
        $this->assertSame('Functional Training', $trainer->trainerProfile->fresh()->specialization);
    }

    public function test_profile_photo_update_returns_json_redirect_when_requested(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['role' => 'member']);
        $file = UploadedFile::fake()->image('avatar.jpg', 400, 400);

        $response = $this
            ->actingAs($user)
            ->postJson('/profile', [
                '_method' => 'PATCH',
                'from_mobile' => '1',
                'name' => 'Member JSON',
                'email' => $user->email,
                'avatar' => $file,
            ]);

        $response
            ->assertOk()
            ->assertJson([
                'status' => 'profile-updated',
                'redirect' => route('mobile.member.profile.index'),
            ])
            ->assertSessionHas('status', 'profile-updated');

        $user->refresh();
        $this->assertSame('Member JSON', $user->name);
        $this->assertNotNull($user->avatar);
        Storage::disk('public')->assertExists($user->avatar);
    }
}
