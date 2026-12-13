<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use RuntimeException;
use Tests\TestCase;

class ErrorHandlingSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_403_page_hides_exception_details_and_includes_auto_redirect(): void
    {
        Route::get('/_test/forbidden-leak-check', function (): void {
            abort(403, 'SQLSTATE[42P01]: secret_internal_table missing in app/Http/Controllers/Secret.php');
        });

        $member = User::factory()->create(['role' => 'member']);
        $previousUrl = route('member.membership.packages');

        $response = $this->actingAs($member)
            ->withHeaders(['Referer' => $previousUrl])
            ->get('/_test/forbidden-leak-check');

        $response->assertForbidden()
            ->assertSee('HTTP 403')
            ->assertSee('Ditolak')
            ->assertSee('Akses Ditolak')
            ->assertSee('Kembali ke Halaman Sebelumnya')
            ->assertSee('Ke Beranda')
            ->assertSee('content="3;url='.$previousUrl.'"', false)
            ->assertDontSee('SQLSTATE')
            ->assertDontSee('secret_internal_table')
            ->assertDontSee('Secret.php');
    }

    public function test_404_page_displays_neutral_not_found_and_redirects_to_previous_url(): void
    {
        $member = User::factory()->create(['role' => 'member']);
        $previousUrl = route('member.membership.packages');

        $response = $this->actingAs($member)
            ->withHeaders(['Referer' => $previousUrl])
            ->get('/halaman-yang-tidak-ada-sama-sekali');

        $response->assertNotFound()
            ->assertSee('HTTP 404')
            ->assertSee('Not Found')
            ->assertSee('content="3;url='.$previousUrl.'"', false)
            ->assertSee('Kembali ke Halaman Sebelumnya');
    }

    public function test_external_and_same_url_referers_fall_back_safely_without_loop(): void
    {
        $member = User::factory()->create(['role' => 'member']);
        $memberHome = route('member.dashboard');

        $externalResponse = $this->actingAs($member)
            ->withHeaders(['Referer' => 'https://evil.example/phishing'])
            ->get('/halaman-tidak-ditemukan-abc');

        $externalResponse->assertNotFound()
            ->assertDontSee('evil.example')
            ->assertSee('content="3;url='.$memberHome.'"', false)
            ->assertSee('Kembali ke Beranda');

        $sameUrl = url('/halaman-tidak-ditemukan-xyz');
        $loopResponse = $this->actingAs($member)
            ->withHeaders(['Referer' => $sameUrl])
            ->get('/halaman-tidak-ditemukan-xyz');

        $loopResponse->assertNotFound()
            ->assertSee('content="3;url='.$memberHome.'"', false)
            ->assertSee('Kembali ke Beranda');
    }

    public function test_401_and_419_pages_display_neutral_ditolak_copy(): void
    {
        Route::get('/_test/unauth-401', function (): void {
            abort(401, 'Internal guard token detail secret');
        });

        Route::get('/_test/csrf-419', function (): void {
            abort(419, 'CSRF token mismatch secret dump');
        });

        $this->get('/_test/unauth-401')
            ->assertStatus(401)
            ->assertSee('HTTP 401')
            ->assertSee('Ditolak')
            ->assertDontSee('Internal guard token detail secret');

        $this->get('/_test/csrf-419')
            ->assertStatus(419)
            ->assertSee('HTTP 419')
            ->assertSee('Ditolak')
            ->assertDontSee('CSRF token mismatch secret dump');
    }

    public function test_500_error_hides_stack_trace_even_when_app_debug_is_true(): void
    {
        config(['app.debug' => true]);

        Route::get('/_test/boom-html', function (): void {
            throw new RuntimeException('Sensitive database host 10.0.0.5 connection error');
        });

        Route::get('/_test/boom-json', function (): void {
            throw new RuntimeException('Sensitive JSON stack trace leak');
        });

        $htmlResponse = $this->get('/_test/boom-html');
        $htmlResponse->assertStatus(500)
            ->assertSee('HTTP 500')
            ->assertSee('Terjadi Gangguan')
            ->assertDontSee('Sensitive database host')
            ->assertDontSee('10.0.0.5')
            ->assertDontSee('RuntimeException');

        $jsonResponse = $this->getJson('/_test/boom-json');
        $jsonResponse->assertStatus(500)
            ->assertExactJson(['message' => 'Terjadi gangguan pada layanan.']);
    }
}
