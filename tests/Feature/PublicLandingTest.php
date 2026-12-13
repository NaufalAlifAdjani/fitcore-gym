<?php

namespace Tests\Feature;

use App\Models\MembershipPackage;
use App\Models\PtPackage;
use App\Models\TrainerProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicLandingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed paket & trainer untuk pengujian tampilan publik
        MembershipPackage::create([
            'name' => 'Silver Athletic',
            'type' => 'Reguler',
            'duration_days' => 30,
            'price' => 350000,
            'is_active' => true,
            'status' => 'active',
            'facilities' => ['Gym Access', 'Locker'],
        ]);

        $trainer = User::factory()->create([
            'role' => 'trainer',
            'name' => 'Coach Budi',
            'email' => 'budi@fitcore.test',
            'status' => 'active',
        ]);

        TrainerProfile::create([
            'user_id' => $trainer->id,
            'specialization' => 'Hypertrophy & Strength',
            'experience' => 5,
            'status' => 'active',
        ]);

        PtPackage::create([
            'name' => 'PT 16 Sesi',
            'pt_session_count' => 16,
            'price' => 3582000,
            'validity_days' => 60,
            'status' => 'active',
        ]);
    }

    public function test_guest_can_access_desktop_landing_page(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('FIT');
        $response->assertSee('CORE');
        $response->assertSee('TRANSFORMASI TOTAL');
        $response->assertSee('Silver Athletic');
        $response->assertSee('Coach Budi');
    }

    public function test_guest_can_access_desktop_packages_catalog(): void
    {
        $response = $this->get('/packages');

        $response->assertStatus(200);
        $response->assertSee('Membership FitCore');
        $response->assertSee('Fasilitas &amp; Keunggulan Studio', false);
        $response->assertSee('Silver Athletic');
        $response->assertSee('Gym Access');
        $response->assertSee('Locker');
        $response->assertSee('350.000');
        $response->assertDontSee('InBody');
        $response->assertDontSee('Pro Grade');
        $response->assertDontSee('Klaim Paket Ini');
    }

    public function test_guest_can_access_desktop_trainers_list(): void
    {
        $inactiveTrainer = User::factory()->create([
            'role' => 'trainer',
            'name' => 'Coach Nonaktif',
            'email' => 'nonaktif@fitcore.test',
            'status' => 'inactive',
        ]);

        TrainerProfile::create([
            'user_id' => $inactiveTrainer->id,
            'specialization' => 'Cardio',
            'experience' => 2,
            'status' => 'active',
        ]);

        $response = $this->get('/trainers');

        $response->assertStatus(200);
        $response->assertSee('Coach Budi');
        $response->assertSee('Hypertrophy & Strength');
        $response->assertSee('5+ Tahun Pengalaman');
        $response->assertDontSee('Coach Nonaktif');
        $response->assertDontSee('akreditasi resmi dan dedikasi mendalam');
    }

    public function test_guest_can_access_desktop_about_page(): void
    {
        $response = $this->get('/about');

        $response->assertStatus(200);
        $response->assertSee('Visi Kami');
        $response->assertSee('Misi Kami');
        $response->assertSee('Yang Tersedia di Gym');
        $response->assertSee('Operasional Gym');
        $response->assertSee('gym-atmosphere.webp');
        $response->assertDontSee('Yang Tersedia di Studio');
        $response->assertDontSee('Operasional Studio');
        $response->assertDontSee('Kunjungi Studio FitCore SCBD');
    }

    public function test_guest_can_access_mobile_landing_page(): void
    {
        $response = $this->get('/m');

        $response->assertStatus(200);
        $response->assertSee('FIT');
        $response->assertSee('CORE');
        $response->assertSee('Silver Athletic');
    }

    public function test_guest_can_access_mobile_packages_catalog(): void
    {
        $response = $this->get('/m/packages-info');

        $response->assertStatus(200);
        $response->assertSee('Membership FitCore');
        $response->assertSee('Fasilitas &amp; Keunggulan Studio', false);
        $response->assertSee('Fasilitas');
        $response->assertSee('Alat Gym');
        $response->assertSee('Sertifikasi PT');
        $response->assertSee('Silver Athletic');
        $response->assertSee('Gym Access');
        $response->assertDontSee('InBody');
        $response->assertDontSee('Klaim Paket Ini');
    }

    public function test_guest_can_access_mobile_trainers_list(): void
    {
        $inactiveTrainer = User::factory()->create([
            'role' => 'trainer',
            'name' => 'Coach Nonaktif Mobile',
            'email' => 'nonaktif-mobile@fitcore.test',
            'status' => 'inactive',
        ]);

        TrainerProfile::create([
            'user_id' => $inactiveTrainer->id,
            'specialization' => 'Cardio',
            'experience' => 2,
            'status' => 'active',
        ]);

        $response = $this->get('/m/trainers');

        $response->assertStatus(200);
        $response->assertSee('Coach Budi');
        $response->assertSee('Hypertrophy & Strength');
        $response->assertSee('5+ Thn');
        $response->assertDontSee('Coach Nonaktif Mobile');
    }

    public function test_guest_can_access_mobile_about_page(): void
    {
        $response = $this->get('/m/about');

        $response->assertStatus(200);
        $response->assertSee('Tentang FitCore');
        $response->assertSee('Operasional Gym');
        $response->assertSee('gym-atmosphere.webp');
        $response->assertDontSee('Operasional Studio SCBD');
    }

    public function test_authenticated_member_visiting_root_redirects_to_member_dashboard(): void
    {
        $member = User::factory()->create([
            'role' => 'member',
            'status' => 'active',
        ]);

        $response = $this->actingAs($member)->get('/');

        $response->assertRedirect(route('member.dashboard'));
    }

    public function test_authenticated_trainer_visiting_root_redirects_to_trainer_dashboard(): void
    {
        $trainer = User::factory()->create([
            'role' => 'trainer',
            'status' => 'active',
        ]);

        $response = $this->actingAs($trainer)->get('/');

        $response->assertRedirect(route('trainer.dashboard'));
    }

    public function test_authenticated_member_visiting_mobile_root_redirects_to_mobile_member_dashboard(): void
    {
        $member = User::factory()->create([
            'role' => 'member',
            'status' => 'active',
        ]);

        $response = $this->actingAs($member)->get('/m');

        $response->assertRedirect(route('mobile.member.dashboard'));
    }

    public function test_authenticated_trainer_visiting_mobile_root_redirects_to_mobile_trainer_dashboard(): void
    {
        $trainer = User::factory()->create([
            'role' => 'trainer',
            'status' => 'active',
        ]);

        $response = $this->actingAs($trainer)->get('/m');

        $response->assertRedirect(route('mobile.trainer.dashboard'));
    }

    public function test_auto_redirect_mobile_redirects_guest_on_mobile_to_mobile_pages(): void
    {
        $mobileHeader = [
            'User-Agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 16_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/15E148',
        ];

        $responseHome = $this->withHeaders($mobileHeader)->get('/');
        $responseHome->assertRedirect(route('mobile.landing.index'));

        $responsePackages = $this->withHeaders($mobileHeader)->get('/packages');
        $responsePackages->assertRedirect(route('mobile.landing.packages'));

        $responsePtPricing = $this->withHeaders($mobileHeader)->get('/pt-pricing');
        $responsePtPricing->assertRedirect(route('mobile.landing.pt-pricing'));

        $responseTrainers = $this->withHeaders($mobileHeader)->get('/trainers');
        $responseTrainers->assertRedirect(route('mobile.landing.trainers'));

        $responseAbout = $this->withHeaders($mobileHeader)->get('/about');
        $responseAbout->assertRedirect(route('mobile.landing.about'));

        // Reverse redirect: desktop visiting /m/pt-pricing redirects to /pt-pricing
        $desktopHeader = [
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
        ];
        $this->withHeaders($desktopHeader)
            ->get('/m/pt-pricing')
            ->assertRedirect(route('landing.pt-pricing'));
    }

    public function test_mobile_guest_chips_active_state_matches_current_page(): void
    {
        // 1. Pada /m/trainers, chip Pelatih PT harus aktif (memuat kelas active chip Blaze Orange)
        $responseTrainers = $this->get('/m/trainers');
        $responseTrainers->assertStatus(200);
        $responseTrainers->assertSee('bg-[#FF5722] text-white shadow-sm', false);
        $responseTrainers->assertSee('Pelatih PT');

        // 2. Pada /m/packages-info, chip Paket Gym harus aktif
        $responsePackages = $this->get('/m/packages-info');
        $responsePackages->assertStatus(200);
        $responsePackages->assertSee('bg-[#FF5722] text-white shadow-sm', false);
        $responsePackages->assertSee('Paket Gym');

        // 3. Pada /m, chip Beranda harus aktif
        $responseHome = $this->get('/m');
        $responseHome->assertStatus(200);
        $responseHome->assertSee('bg-[#FF5722] text-white shadow-sm', false);
        $responseHome->assertSee('Beranda');

        // 4. Pada /m/about, chip Tentang Kami harus aktif
        $responseAbout = $this->get('/m/about');
        $responseAbout->assertStatus(200);
        $responseAbout->assertSee('bg-[#FF5722] text-white shadow-sm', false);
        $responseAbout->assertSee('Tentang Kami');
    }

    public function test_desktop_login_navbar_does_not_contain_redundant_login_action(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        // Memastikan logo mengarah ke landing index
        $response->assertSee(route('landing.index'));
        // Memastikan tidak ada link aksi "Masuk" pada navbar guest di halaman /login
        $response->assertDontSee('px-3 sm:px-4 py-2 text-xs font-bold text-slate-300 hover:text-white transition', false);
    }

    public function test_guest_clicking_package_has_login_redirect_to_checkout(): void
    {
        $pkg = MembershipPackage::first();

        // Desktop
        $responseDesktop = $this->get('/packages');
        $responseDesktop->assertStatus(200);
        $responseDesktop->assertSee(e(route('login', ['redirect' => route('member.membership.checkout', $pkg->id)])), false);

        // Mobile
        $responseMobile = $this->get('/m/packages-info');
        $responseMobile->assertStatus(200);
        $responseMobile->assertSee(e(route('mobile.login', ['redirect' => route('mobile.member.packages.checkout', $pkg->id)])), false);
    }

    public function test_guest_can_access_desktop_pt_pricing_page(): void
    {
        $response = $this->get('/pt-pricing');

        $response->assertStatus(200);
        $response->assertSee('PT 16 Sesi');
        $response->assertSee('3.582.000');
        $response->assertSee('Masa Aktif 60 Hari');
        $response->assertDontSee('Layanan Termasuk');
        $response->assertSee('Ketentuan Pembelian');
        $response->assertDontSee('Instruktur Berlisensi CSCS / NASM');
        $response->assertDontSee('Konsultasi Nutrisi');
    }

    public function test_guest_can_access_mobile_pt_pricing_page(): void
    {
        $response = $this->get('/m/pt-pricing');

        $response->assertStatus(200);
        $response->assertSee('PT 16 Sesi');
        $response->assertSee('3.582.000');
        $response->assertDontSee('Layanan Termasuk');
        $response->assertSee('Ketentuan Pembelian');
        $response->assertDontSee('Instruktur CSCS / NASM');
    }

    public function test_guest_clicking_pt_package_has_login_redirect_with_package_id(): void
    {
        $ptPackage = PtPackage::where('status', 'active')->first();

        // Desktop
        $responseDesktop = $this->get('/pt-pricing');
        $responseDesktop->assertStatus(200);
        $responseDesktop->assertSee(e(route('login', ['redirect' => route('member.pt-packages.select-trainer', ['package_id' => $ptPackage->id])])), false);

        // Mobile
        $responseMobile = $this->get('/m/pt-pricing');
        $responseMobile->assertStatus(200);
        $responseMobile->assertSee(e(route('mobile.login', ['redirect' => route('mobile.member.pt-packages.select-trainer', ['package_id' => $ptPackage->id])])), false);
    }

    public function test_public_pages_have_consistent_studio_info_and_no_placeholder_ai_slop(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('gym-atmosphere.webp')
            ->assertDontSee('Akses Studio Nonstop')
            ->assertDontSee('Kapasitas Latihan Real-time')
            ->assertDontSee('42%')
            ->assertDontSee('CSCS')
            ->assertDontSee('NASM')
            ->assertDontSee('Concierge')
            ->assertDontSee('bg-[#16151A]">', false)
            ->assertDontSee('from-[#16151A] via-[#1E1D24]', false);

        $this->get('/m')
            ->assertOk()
            ->assertSee('gym-atmosphere.webp')
            ->assertDontSee('Akses Studio')
            ->assertDontSee('CSCS')
            ->assertDontSee('NASM')
            ->assertDontSee('kejuaraan dunia');

        $this->get('/packages')
            ->assertOk()
            ->assertDontSee('from-[#16151A] via-[#1E1D24]', false)
            ->assertDontSee('from-[#16151A] via-[#26252F]', false);

        $this->get('/m/packages-info')
            ->assertOk()
            ->assertDontSee('from-[#16151A] via-[#1E1D24]', false)
            ->assertDontSee('from-[#16151A] via-[#26252F]', false);

        $this->get('/about')
            ->assertOk()
            ->assertDontSee('1.800')
            ->assertDontSee('Woodway')
            ->assertDontSee('rowing')
            ->assertSee('60 Menit')
            ->assertSee('24 Jam Nonstop (24/7)');

        $this->get('/m/about')
            ->assertOk()
            ->assertDontSee('1.800')
            ->assertDontSee('Woodway')
            ->assertDontSee('rowing')
            ->assertSee('Batas Reschedule / Batal')
            ->assertSee('60 Menit')
            ->assertSee('24 Jam Nonstop (24/7)');

        $this->get('/login')
            ->assertOk()
            ->assertDontSee('MAXFIT')
            ->assertDontSee('CSCS')
            ->assertDontSee('NASM')
            ->assertDontSee('All You Can Fit')
            ->assertDontSee('FitCore Athletic SCBD');

        $this->get('/admin/login')
            ->assertOk()
            ->assertDontSee('0+')
            ->assertDontSee('Central Control')
            ->assertSee('RBAC');
    }
}
