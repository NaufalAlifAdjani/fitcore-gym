from playwright.sync_api import expect
from conftest import BASE_URL, login_admin, login_public


def test_owner_login_di_portal_admin_ke_dashboard(page):
    """TC-OWN-001: Owner login via /admin/login diarahkan ke /admin/dashboard dengan menu lengkap."""
    login_admin(page, "owner@gym.test", "password123")

    expect(page).to_have_url(f"{BASE_URL}/admin/dashboard")
    expect(page.get_by_role("heading", name="Dashboard Performa Gym")).to_be_visible()
    expect(page.get_by_role("link", name="Manajemen Admin")).to_be_visible()
    expect(page.get_by_role("link", name="Log Aktivitas Admin")).to_be_visible()


def test_owner_login_di_portal_umum_ditolak_403(page):
    """TC-OWN-002: Owner yang mencoba login lewat /login publik ditolak dengan HTTP 403 Forbidden."""
    login_public(page, "owner@gym.test", "password123")

    expect(page.get_by_text("HTTP 403")).to_be_visible()
    expect(page.get_by_text("Owner/Administrator tidak dapat login melalui halaman ini")).to_be_visible()
    expect(page).not_to_have_url(f"{BASE_URL}/admin/dashboard")


def test_admin_biasa_diblokir_403_pada_rute_eksklusif_owner(admin_page):
    """TC-OWN-003: Admin biasa diblokir HTTP 403 saat mengakses rute eksklusif Owner."""
    for owner_only_path in ("/admin/dashboard", "/admin/admin-management", "/admin/activity-logs"):
        response = admin_page.goto(f"{BASE_URL}{owner_only_path}", wait_until="domcontentloaded")
        assert response is not None
        assert response.status == 403
        expect(admin_page.get_by_text("HTTP 403")).to_be_visible()


def test_owner_akses_modul_eksklusif_admin_log_dan_pengaturan(owner_page):
    """TC-OWN-004: Owner dapat mengakses Manajemen Akun Admin, Log Aktivitas Admin, dan Pengaturan Sistem."""
    owner_page.goto(f"{BASE_URL}/admin/admin-management", wait_until="domcontentloaded")
    expect(owner_page.get_by_role("heading", name="Manajemen Akun Admin")).to_be_visible()

    owner_page.goto(f"{BASE_URL}/admin/activity-logs", wait_until="domcontentloaded")
    expect(owner_page.get_by_role("heading", name="Log Aktivitas & Shift Jaga Admin")).to_be_visible()

    owner_page.goto(f"{BASE_URL}/admin/settings", wait_until="domcontentloaded")
    expect(owner_page.get_by_role("heading", name="Pengaturan Sistem dan Operasional")).to_be_visible()
