<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class OwnerAndAdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_login_via_admin_portal_and_is_redirected_to_dashboard(): void
    {
        $owner = User::factory()->create([
            'role' => 'owner',
            'status' => 'active',
            'email' => 'owner@fitcore.test',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        $response = $this->post('/login', [
            'email' => $owner->email,
            'password' => 'password123',
            'role' => 'admin',
        ]);

        $response->assertRedirect(route('admin.dashboard', absolute: false));
        $this->assertAuthenticatedAs($owner);
    }

    public function test_admin_can_login_via_admin_portal_and_is_redirected_to_checkin(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
            'email' => 'admin@fitcore.test',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password123',
            'role' => 'admin',
        ]);

        $response->assertRedirect(route('admin.checkin.index', absolute: false));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_inactive_admin_cannot_login(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'inactive',
            'email' => 'inactive-admin@fitcore.test',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password123',
            'role' => 'admin',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_owner_and_admin_are_blocked_from_member_login_portal(): void
    {
        $owner = User::factory()->create([
            'role' => 'owner',
            'status' => 'active',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        $this->post('/login', [
            'email' => $owner->email,
            'password' => 'password123',
        ])->assertForbidden();
    }

    public function test_admin_can_access_operational_routes_but_is_forbidden_from_owner_routes(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);

        // Allowed operational routes
        $this->actingAs($admin)->get(route('admin.checkin.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.walk-in.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.payments.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.members.index'))->assertOk();

        // Owner-only routes must return 403
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($admin)->get(route('admin.dashboard.export'))->assertForbidden();
        $this->actingAs($admin)->get(route('admin.packages.index'))->assertForbidden();
        $this->actingAs($admin)->get(route('admin.pt-packages.index'))->assertForbidden();
        $this->actingAs($admin)->get(route('admin.trainers.index'))->assertForbidden();
        $this->actingAs($admin)->get(route('admin.admins.index'))->assertForbidden();
        $this->actingAs($admin)->get(route('admin.settings.index'))->assertForbidden();
    }

    public function test_trainer_is_forbidden_from_scanner_checkin(): void
    {
        $trainer = User::factory()->create(['role' => 'trainer', 'status' => 'active']);

        $this->actingAs($trainer)->get(route('admin.checkin.index'))->assertForbidden();
        $this->actingAs($trainer)->postJson(route('admin.checkin.store'), ['qr_token' => 'test'])->assertForbidden();
    }

    public function test_owner_can_manage_admin_accounts_crud(): void
    {
        $owner = User::factory()->create(['role' => 'owner', 'status' => 'active']);

        // View index
        $this->actingAs($owner)->get(route('admin.admins.index'))->assertOk();

        // Create new admin
        $this->actingAs($owner)->post(route('admin.admins.store'), [
            'name' => 'Resepsionis Pagi',
            'email' => 'resepsionis@fitcore.test',
            'phone' => '081234567890',
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
        ])->assertRedirect(route('admin.admins.index'));

        $createdAdmin = User::where('email', 'resepsionis@fitcore.test')->first();
        $this->assertNotNull($createdAdmin);
        $this->assertSame('admin', $createdAdmin->role);
        $this->assertSame('6281234567890', $createdAdmin->phone);
        $this->assertSame('active', $createdAdmin->status);
        $this->assertNotNull($createdAdmin->email_verified_at);

        // Update admin
        $this->actingAs($owner)->put(route('admin.admins.update', $createdAdmin), [
            'name' => 'Resepsionis Sore',
            'email' => 'resepsionis@fitcore.test',
            'phone' => '081299999999',
            'status' => 'active',
        ])->assertRedirect(route('admin.admins.index'));

        $this->assertSame('Resepsionis Sore', $createdAdmin->fresh()->name);
        $this->assertSame('6281299999999', $createdAdmin->fresh()->phone);

        // Toggle status to inactive
        $this->actingAs($owner)
            ->patch(route('admin.admins.toggle-status', $createdAdmin))
            ->assertRedirect(route('admin.admins.index'));

        $this->assertSame('inactive', $createdAdmin->fresh()->status);

        // Delete admin
        $this->actingAs($owner)
            ->delete(route('admin.admins.destroy', $createdAdmin))
            ->assertRedirect(route('admin.admins.index'));

        $this->assertDatabaseMissing('users', ['id' => $createdAdmin->id]);
    }
}
