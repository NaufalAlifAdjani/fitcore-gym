<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\MemberProfile;
use App\Models\TrainerProfile;
use App\Models\User;
use App\Support\PhoneNumberHelper;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PhoneNormalizationAndAvatarPreviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_phone_helper_normalizes_leading_zero_eight_and_sixty_two(): void
    {
        $this->assertSame('6282134567890', PhoneNumberHelper::normalize('082134567890'));
        $this->assertSame('6282134567890', PhoneNumberHelper::normalize('82134567890'));
        $this->assertSame('6282134567890', PhoneNumberHelper::normalize('6282134567890'));
        $this->assertSame('6282134567890', PhoneNumberHelper::normalize('+62 821-3456-7890'));
        $this->assertNull(PhoneNumberHelper::normalize('   '));
        $this->assertNull(PhoneNumberHelper::normalize(null));
    }

    public function test_member_registration_normalizes_phone_across_input_formats(): void
    {
        $cases = [
            ['email' => 'member0@fitcore.test', 'input' => '082134567890', 'expected' => '6282134567890'],
            ['email' => 'member8@fitcore.test', 'input' => '82134567891', 'expected' => '6282134567891'],
            ['email' => 'member62@fitcore.test', 'input' => '6282134567892', 'expected' => '6282134567892'],
        ];

        foreach ($cases as $case) {
            $response = $this->post(route('register'), [
                'name' => 'Test Member',
                'email' => $case['email'],
                'phone' => $case['input'],
                'password' => 'Password123!',
                'password_confirmation' => 'Password123!',
            ]);

            $response->assertRedirect(route('login'));

            $user = User::where('email', $case['email'])->firstOrFail();
            $this->assertSame($case['expected'], $user->phone);
        }
    }

    public function test_profile_update_normalizes_phone_for_member_trainer_and_admin(): void
    {
        $member = User::factory()->create(['role' => 'member', 'status' => 'active']);
        MemberProfile::create(['user_id' => $member->id, 'member_code' => '#FC-1010']);

        $trainer = User::factory()->trainer()->create(['status' => 'active']);
        TrainerProfile::factory()->create(['user_id' => $trainer->id, 'status' => 'active']);

        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);

        $this->actingAs($member)->patch(route('profile.update'), [
            'name' => $member->name,
            'email' => $member->email,
            'phone' => '82111112222',
        ])->assertSessionHasNoErrors();
        $this->assertSame('6282111112222', $member->fresh()->phone);

        $this->actingAs($trainer)->patch(route('profile.update'), [
            'name' => $trainer->name,
            'email' => $trainer->email,
            'phone' => '082133334444',
        ])->assertSessionHasNoErrors();
        $this->assertSame('6282133334444', $trainer->fresh()->phone);

        $this->actingAs($admin)->patch(route('profile.update'), [
            'name' => $admin->name,
            'email' => $admin->email,
            'phone' => '6282155556666',
        ])->assertSessionHasNoErrors();
        $this->assertSame('6282155556666', $admin->fresh()->phone);
    }

    public function test_admin_crud_for_member_trainer_and_admin_normalizes_phone_starting_with_eight(): void
    {
        $owner = User::factory()->create(['role' => 'owner', 'status' => 'active']);
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);

        $this->actingAs($admin)->post(route('admin.members.store'), [
            'name' => 'Member Delapan',
            'email' => 'member-delapan@fitcore.test',
            'phone' => '82199990001',
            'gender' => 'Laki-laki',
        ])->assertRedirect(route('admin.members.index'));

        $this->assertSame(
            '6282199990001',
            User::where('email', 'member-delapan@fitcore.test')->value('phone')
        );

        $this->actingAs($owner)->post(route('admin.trainers.store'), [
            'name' => 'Trainer Delapan',
            'email' => 'trainer-delapan@fitcore.test',
            'phone' => '82199990002',
            'shift' => 'pagi',
            'specialization' => 'Strength',
            'experience' => 3,
            'commission_rate' => 60000,
            'send_email' => '0',
        ])->assertRedirect(route('admin.trainers.index'));

        $this->assertSame(
            '6282199990002',
            User::where('email', 'trainer-delapan@fitcore.test')->value('phone')
        );

        $this->actingAs($owner)->post(route('admin.admins.store'), [
            'name' => 'Admin Delapan',
            'email' => 'admin-delapan@fitcore.test',
            'phone' => '82199990003',
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
        ])->assertRedirect(route('admin.admins.index'));

        $this->assertSame(
            '6282199990003',
            User::where('email', 'admin-delapan@fitcore.test')->value('phone')
        );
    }

    public function test_desktop_and_mobile_profile_pages_render_avatar_preview_elements(): void
    {
        $member = User::factory()->completeProfile()->create([
            'role' => 'member',
            'status' => 'active',
        ]);

        $trainer = User::factory()->trainer()->create(['status' => 'active']);
        TrainerProfile::factory()->create(['user_id' => $trainer->id, 'status' => 'active']);

        $this->actingAs($member)->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Preview Foto Profil')
            ->assertSee('Pilih Foto Profil');

        $this->actingAs($member)->get(route('mobile.member.profile.index'))
            ->assertOk()
            ->assertSee('Preview Foto Profil')
            ->assertSee('Unggah Foto');

        $this->actingAs($trainer)->get(route('mobile.trainer.profile.index'))
            ->assertOk()
            ->assertSee('Preview Foto Profil')
            ->assertSee('Unggah Foto');
    }
}

