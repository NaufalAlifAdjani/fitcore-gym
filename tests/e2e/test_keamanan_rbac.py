from playwright.sync_api import expect
from conftest import BASE_URL


def test_akses_tamu_tanpa_login_dialihkan_ke_login(page):
    """TC-SEC-002: Pengunjung yang belum terautentikasi diarahkan ke halaman /login saat mengakses halaman privat."""
    page.goto(f"{BASE_URL}/member/dashboard", wait_until="domcontentloaded")

    expect(page).to_have_url(f"{BASE_URL}/login")
    expect(page.get_by_role("button", name="Masuk Sekarang")).to_be_visible()


def test_akses_langsung_member_ke_url_admin_diblokir_403(member_page):
    """TC-SEC-001: Akun Member yang mengakses URL admin (/admin/packages) langsung diblokir dengan HTTP 403."""
    response = member_page.goto(f"{BASE_URL}/admin/packages", wait_until="domcontentloaded")

    assert response is not None
    assert response.status == 403
    expect(member_page.get_by_text("HTTP 403")).to_be_visible()
    expect(member_page.get_by_text("Akses Ditolak")).to_be_visible()

    member_page.reload(wait_until="domcontentloaded")
    expect(member_page.get_by_text("HTTP 403")).to_be_visible()
    expect(member_page).not_to_have_url(f"{BASE_URL}/admin/dashboard")


def test_akses_langsung_trainer_ke_url_admin_diblokir_403(trainer_page):
    """TC-SEC-003: Akun Personal Trainer yang mengakses URL admin (/admin/member-management) diblokir dengan HTTP 403."""
    response = trainer_page.goto(f"{BASE_URL}/admin/member-management", wait_until="domcontentloaded")

    assert response is not None
    assert response.status == 403
    expect(trainer_page.get_by_text("HTTP 403")).to_be_visible()
    expect(trainer_page.get_by_text("Akses Ditolak")).to_be_visible()
