<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MobileAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_mobile_login_page(): void
    {
        $response = $this->get('/m/login');

        $response->assertStatus(200);
        $response->assertSee('Kembali ke Beranda');
        $response->assertSee('images/logo/logo.png');
        $response->assertSee('Masuk Akun');
        $response->assertSee('FITCORE GYM');
        $response->assertSee('Email atau Nomor WhatsApp');
        $response->assertSee('Akun Terdaftar');
        $response->assertSee('Kata Sandi');
        $response->assertSee('Min. 8 karakter');
        $response->assertSee('Ingat Saya');
        $response->assertSee('Masuk Sekarang');
        $response->assertSee('Masuk dengan Google');
        $response->assertSee(route('auth.google'));
        $response->assertSee('Belum memiliki akun member?');
        $response->assertSee('Daftar di sini');
        $response->assertSee(route('mobile.register'));

        // Mode fokus auth (:isAuth="true"): tidak ada header menu landing, footer landing, switcher role, atau tombol Apple
        $response->assertDontSee('Pelatih PT');
        $response->assertDontSee('Pusat kebugaran berstandar kejuaraan dunia');
        $response->assertDontSee('Apple');
        $response->assertDontSee('Personal Trainer');
    }

    public function test_guest_can_view_mobile_register_page(): void
    {
        $response = $this->get('/m/register');

        $response->assertStatus(200);
        $response->assertSee('Bergabung dengan FitCore');
        $response->assertSee('Nama Lengkap');
        $response->assertSee('Alamat Email');
        $response->assertSee('Nomor WhatsApp');
        $response->assertSee('+62');
        $response->assertSee('Daftar Member Sekarang');
        $response->assertSee('Atau Daftar Dengan');
        $response->assertSee('Data Anda terlindungi dengan enkripsi end-to-end 256-bit');
    }

    public function test_authenticated_user_cannot_view_mobile_login_or_register(): void
    {
        $member = User::factory()->create([
            'role' => 'member',
        ]);

        $responseLogin = $this->actingAs($member)->get('/m/login');
        $responseLogin->assertRedirect('/dashboard');

        $responseRegister = $this->actingAs($member)->get('/m/register');
        $responseRegister->assertRedirect('/dashboard');
    }

    public function test_member_can_authenticate_using_mobile_login(): void
    {
        $user = User::factory()->create([
            'email' => 'member.mobile@fitcore.test',
            'role' => 'member',
            'email_verified_at' => now(),
            'password' => bcrypt('password123'),
        ]);

        $response = $this->post('/login', [
            'email' => 'member.mobile@fitcore.test',
            'password' => 'password123',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect('/member/dashboard');
    }

    public function test_trainer_can_authenticate_using_mobile_login(): void
    {
        $trainer = User::factory()->create([
            'email' => 'trainer.mobile@fitcore.test',
            'role' => 'trainer',
            'email_verified_at' => now(),
            'password' => bcrypt('password123'),
        ]);

        $response = $this->post('/login', [
            'email' => 'trainer.mobile@fitcore.test',
            'password' => 'password123',
        ]);

        $this->assertAuthenticatedAs($trainer);
        $response->assertRedirect('/trainer/dashboard');
    }
}
