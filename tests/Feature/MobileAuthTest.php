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
        $response->assertSee('FITCORE ATHLETIC');
        $response->assertSee('Email atau Nomor WhatsApp');
        $response->assertSee('Akun Terdaftar');
        $response->assertSee('Kata Sandi');
        $response->assertSee('Min. 8 karakter');
        $response->assertSee('Ingat Saya');
        $response->assertSee('Lupa Kata Sandi?');
        $response->assertSee(route('mobile.password.request'));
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
        $response->assertSee('Kembali ke Beranda');
        $response->assertSee('images/logo/logo.png');
        $response->assertSee('Daftar Membership');
        $response->assertSee('FITCORE ATHLETIC');
        $response->assertSee('Nama Lengkap');
        $response->assertSee('Nomor WhatsApp');
        $response->assertSee('+62');
        $response->assertSee('Alamat Email');
        $response->assertSee('Kata Sandi');
        $response->assertSee('Min. 8 karakter');
        $response->assertSee('Konfirmasi Kata Sandi');
        $response->assertSee('Daftar Sekarang');
        $response->assertSee('Daftar dengan Google');
        $response->assertSee(route('auth.google'));
        $response->assertSee('Sudah memiliki akun?');
        $response->assertSee('Masuk di sini');
        $response->assertSee(route('mobile.login'));

        // Mode fokus auth (:isAuth="true"): tidak ada header menu landing, footer landing, atau tombol Apple palsu
        $response->assertDontSee('Pelatih PT');
        $response->assertDontSee('Pusat kebugaran berstandar kejuaraan dunia');
        $response->assertDontSee('Apple');
        $response->assertDontSee('Terdapat kesalahan pendaftaran:');
    }

    public function test_mobile_register_displays_field_and_google_errors_without_duplicate_banner(): void
    {
        $view = $this->withViewErrors([
            'password_confirmation' => ['Konfirmasi kata sandi tidak cocok.'],
            'google' => ['Autentikasi Google dibatalkan.'],
        ])->view('mobile.guest.register');

        $view->assertSee('Konfirmasi kata sandi tidak cocok.');
        $view->assertSee('Autentikasi Google dibatalkan.');
        $view->assertDontSee('Terdapat kesalahan pendaftaran:');
    }

    public function test_guest_can_view_mobile_forgot_password_page(): void
    {
        $response = $this->get('/m/forgot-password');

        $response->assertStatus(200);
        $response->assertSee('Kembali ke Beranda');
        $response->assertSee('images/logo/logo.png');
        $response->assertSee('Lupa Kata Sandi');
        $response->assertSee('FITCORE ATHLETIC');
        $response->assertSee('Email Akun');
        $response->assertSee('Akun Terdaftar');
        $response->assertSee('Kirim Tautan Reset Password');
        $response->assertSee(route('password.email'));
        $response->assertSee(route('mobile.login'));

        $response->assertDontSee('Pelatih PT');
        $response->assertDontSee('Pusat kebugaran berstandar kejuaraan dunia');
    }

    public function test_guest_can_view_mobile_reset_password_page(): void
    {
        $response = $this->get('/m/reset-password/sample-token-123?email=member@fitcore.test');

        $response->assertStatus(200);
        $response->assertSee('Kembali ke Halaman Masuk');
        $response->assertSee('images/logo/logo.png');
        $response->assertSee('Atur Ulang Kata Sandi');
        $response->assertSee('FITCORE ATHLETIC');
        $response->assertSee('sample-token-123');
        $response->assertSee('member@fitcore.test');
        $response->assertSee('Kata Sandi Baru');
        $response->assertSee('Konfirmasi Kata Sandi Baru');
        $response->assertSee('Perbarui Kata Sandi');
        $response->assertSee(route('password.store'));
        $response->assertSee(route('mobile.login'));

        $response->assertDontSee('Pelatih PT');
        $response->assertDontSee('Pusat kebugaran berstandar kejuaraan dunia');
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

        $responseForgot = $this->actingAs($member)->get('/m/forgot-password');
        $responseForgot->assertRedirect('/dashboard');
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

    public function test_mobile_login_and_register_ignore_external_redirect_query(): void
    {
        $member = User::factory()->create([
            'email' => 'redirect.mobile@fitcore.test',
            'role' => 'member',
            'email_verified_at' => now(),
            'password' => bcrypt('password123'),
        ]);

        $this->get('/m/login?redirect='.urlencode('https://evil.example'))
            ->assertSessionMissing('url.intended');

        $this->get('/m/register?redirect='.urlencode('//evil.example'))
            ->assertSessionMissing('url.intended');

        $this->post('/login', [
            'email' => 'redirect.mobile@fitcore.test',
            'password' => 'password123',
        ])->assertRedirect('/member/dashboard');
    }
}
