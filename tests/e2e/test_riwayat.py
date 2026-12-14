from playwright.sync_api import expect
from conftest import BASE_URL, login_public


def test_riwayat_transaksi_auto_waiting(page):
    """Verifikasi auto-waiting Playwright memuat daftar riwayat transaksi asli tanpa time.sleep()."""
    login_public(page, "budi@gym.test", "password123")
    page.goto(f"{BASE_URL}/member/riwayat-transaksi", wait_until="domcontentloaded")

    expect(page.get_by_role("heading", name="RIWAYAT TRANSAKSI")).to_be_visible()
    expect(page.get_by_text("INV-GYM-2026-0001")).to_be_visible()


def test_anti_idor_member_tidak_bisa_akses_invoice_member_lain(member_page):
    """TC-MEM-004: Member lain (member@gym.test) tidak dapat mengakses URL invoice milik budi@gym.test (Anti-IDOR 403)."""
    response = member_page.goto(f"{BASE_URL}/member/riwayat-transaksi/1/invoice", wait_until="domcontentloaded")

    assert response is not None
    assert response.status in (403, 404)
    expect(member_page.get_by_text("INV-GYM-2026-0001")).to_have_count(0)
