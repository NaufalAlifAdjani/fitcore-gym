<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('member.dashboard', absolute: false));
    }

    public function test_unverified_users_cannot_authenticate_and_receive_verification_error_message(): void
    {
        $user = User::factory()->unverified()->create([
            'password' => 'password123',
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password123',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors([
            'email' => 'Harap verifikasi email Anda terlebih dahulu sebelum login.',
        ]);
    }

    public function test_members_are_redirected_to_the_member_dashboard_after_login(): void
    {
        $member = User::factory()->create(['role' => 'member']);

        $this->post('/login', [
            'email' => $member->email,
            'password' => 'password',
        ])->assertRedirect(route('member.dashboard', absolute: false));

        $this->assertAuthenticatedAs($member);
    }

    public function test_admins_are_redirected_to_the_admin_dashboard_after_login_from_admin_portal(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);

        $this->post('/login', [
            'email' => $owner->email,
            'password' => 'password',
            'role' => 'admin',
        ])->assertRedirect(route('admin.dashboard', absolute: false));

        $this->assertAuthenticatedAs($owner);

        $admin = User::factory()->create(['role' => 'admin']);

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
            'role' => 'admin',
        ])->assertRedirect(route('admin.checkin.index', absolute: false));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_admins_cannot_login_through_public_login_page_and_receives_403_forbidden(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $response->assertForbidden();
        $this->assertGuest();
    }

    public function test_members_accessing_root_dashboard_are_redirected_to_member_dashboard(): void
    {
        $member = User::factory()->create(['role' => 'member']);

        $this->actingAs($member)
            ->get('/dashboard')
            ->assertRedirect(route('member.dashboard'));
    }

    public function test_admins_accessing_root_dashboard_are_redirected_to_admin_dashboard(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);

        $this->actingAs($owner)
            ->get('/dashboard')
            ->assertRedirect(route('admin.dashboard'));

        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertRedirect(route('admin.checkin.index'));
    }

    public function test_members_can_view_member_dashboard(): void
    {
        $member = User::factory()->create(['role' => 'member']);

        $this->actingAs($member)
            ->get(route('member.dashboard'))
            ->assertOk()
            ->assertSee('FitCore Athletic')
            ->assertSee('Kartu Member Digital')
            ->assertSee($member->name);
    }

    public function test_non_members_cannot_view_member_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('member.dashboard'))
            ->assertForbidden();
    }

    public function test_guests_cannot_view_member_dashboard(): void
    {
        $this->get(route('member.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_authenticated_users_see_logout_confirmation_before_logout(): void
    {
        $user = User::factory()->create(['role' => 'owner']);

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Konfirmasi Keluar')
            ->assertSee('Apakah Anda yakin ingin keluar dari akun FitCore Gym? Sesi Anda saat ini akan diakhiri.')
            ->assertSee('Batal')
            ->assertSee('Ya, Keluar')
            ->assertSee('showLogoutModal = true', false)
            ->assertSee('showLogoutModal = false', false)
            ->assertSee('action="'.route('logout').'"', false);
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/login');
    }

    public function test_login_and_register_reject_external_open_redirect_targets(): void
    {
        $member = User::factory()->create(['role' => 'member']);

        foreach ([
            'https://evil.example/phish',
            '//evil.example/phish',
            '/\\evil.example/phish',
            'javascript:alert(1)',
        ] as $maliciousRedirect) {
            $this->get('/login?redirect='.urlencode($maliciousRedirect))
                ->assertSessionMissing('url.intended');

            $this->get('/register?redirect='.urlencode($maliciousRedirect))
                ->assertSessionMissing('url.intended');
        }

        $this->post('/login', [
            'email' => $member->email,
            'password' => 'password',
        ])->assertRedirect(route('member.dashboard', absolute: false));
    }

    public function test_login_allows_internal_and_same_host_redirect_targets(): void
    {
        $member = User::factory()->create(['role' => 'member']);

        $this->get('/login?redirect='.urlencode('/member/card'))
            ->assertSessionHas('url.intended', '/member/card');

        $this->post('/login', [
            'email' => $member->email,
            'password' => 'password',
        ])->assertRedirect('/member/card');

        $this->post('/logout');

        $sameHostUrl = url('/member/card');
        $this->get('/login?redirect='.urlencode($sameHostUrl))
            ->assertSessionHas('url.intended', $sameHostUrl);
    }

    public function test_inactive_trainer_cannot_login_and_receives_deactivated_error_message(): void
    {
        $trainer = User::factory()->trainer()->create([
            'status' => 'inactive',
            'password' => 'password123',
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => $trainer->email,
            'password' => 'password123',
        ]);

        $this->assertGuest();
        $response->assertRedirect('/login');
        $response->assertSessionHasErrors([
            'email' => 'Akun trainer Anda sedang dinonaktifkan oleh admin. Silakan hubungi administrator.',
        ]);

        $this->followingRedirects()
            ->from('/login')
            ->post('/login', [
                'email' => $trainer->email,
                'password' => 'password123',
            ])
            ->assertOk()
            ->assertSee('Akun trainer Anda sedang dinonaktifkan oleh admin. Silakan hubungi administrator.');
    }

    public function test_active_trainer_can_login_normally(): void
    {
        $trainer = User::factory()->trainer()->create([
            'status' => 'active',
            'password' => 'password123',
        ]);

        $response = $this->post('/login', [
            'email' => $trainer->email,
            'password' => 'password123',
        ]);

        $this->assertAuthenticatedAs($trainer);
        $response->assertRedirect(route('trainer.dashboard', absolute: false));
    }

    public function test_logged_in_trainer_is_automatically_logged_out_when_status_becomes_inactive(): void
    {
        $trainer = User::factory()->trainer()->create([
            'status' => 'active',
            'password' => 'password123',
        ]);

        $this->post('/login', [
            'email' => $trainer->email,
            'password' => 'password123',
        ])->assertRedirect(route('trainer.dashboard', absolute: false));

        $this->assertAuthenticatedAs($trainer);
        $this->get(route('trainer.dashboard'))->assertOk();

        $trainer->update(['status' => 'inactive']);

        $response = $this->get(route('trainer.dashboard'));

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors([
            'email' => 'Akun trainer Anda sedang dinonaktifkan oleh admin. Silakan hubungi administrator.',
        ]);
        $this->assertGuest();
    }

    public function test_inactive_member_login_flow_is_unchanged(): void
    {
        $member = User::factory()->member()->create([
            'status' => 'inactive',
            'password' => 'password123',
        ]);

        $response = $this->post('/login', [
            'email' => $member->email,
            'password' => 'password123',
        ]);

        $this->assertAuthenticatedAs($member);
        $response->assertRedirect(route('member.dashboard', absolute: false));
    }
}
