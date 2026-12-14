from playwright.sync_api import expect
from conftest import BASE_URL, login_public


def test_login_member_berhasil(page):
    """TC-LOG-001: Login member melalui portal terpadu mengarah otomatis ke /member/dashboard."""
    login_public(page, "member@fitcore.test", "password123")

    expect(page).to_have_url(f"{BASE_URL}/member/dashboard")
    expect(page.get_by_text("Konten Beranda Member")).to_be_visible()


def test_login_trainer_berhasil(page):
    """TC-LOG-002: Login personal trainer melalui portal terpadu mengarah otomatis ke /trainer/dashboard."""
    login_public(page, "trainer@fitcore.test", "password123")

    expect(page).to_have_url(f"{BASE_URL}/trainer/dashboard")


def test_login_kata_sandi_salah(page):
    """TC-LOG-003: Kata sandi salah ditolak dan pengguna tetap berada di halaman login."""
    login_public(page, "member@fitcore.test", "PasswordSalahTotal")

    expect(page).to_have_url(f"{BASE_URL}/login")
    expect(page.get_by_text("Email atau password yang Anda masukkan salah.").first).to_be_visible()


def test_login_admin_di_portal_umum_ditolak_403(page):
    """TC-LOG-004: Administrator yang mencoba login lewat /login publik ditolak dengan HTTP 403 Forbidden."""
    login_public(page, "admin@fitcore.test", "password123")

    expect(page.get_by_text("HTTP 403")).to_be_visible()
    expect(page.get_by_text("Administrator tidak dapat login melalui halaman ini")).to_be_visible()
    expect(page).not_to_have_url(f"{BASE_URL}/admin/dashboard")
