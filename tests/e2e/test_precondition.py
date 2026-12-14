from playwright.sync_api import expect
from conftest import BASE_URL, login_public


def test_precondition_cepat_dengan_fixture_terautentikasi(member_page):
    """Precondition cepat via fixture context terautentikasi langsung membuka daftar sesi PT."""
    member_page.goto(f"{BASE_URL}/pt-sessions", wait_until="domcontentloaded")

    expect(member_page.get_by_text("Riwayat Sesi")).to_be_visible()
    expect(member_page.get_by_text("Sisa Kuota Sesi")).to_be_visible()


def test_precondition_lewat_antarmuka_login_manual(page):
    """Pembanding: menyiapkan precondition dengan mengisi form login secara manual melalui UI."""
    login_public(page, "member@gym.test", "password123")
    page.goto(f"{BASE_URL}/pt-sessions", wait_until="domcontentloaded")

    expect(page).to_have_url(f"{BASE_URL}/pt-sessions")
    expect(page.get_by_text("Riwayat Sesi")).to_be_visible()
