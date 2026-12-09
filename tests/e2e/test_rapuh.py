import re
from playwright.sync_api import expect
from conftest import BASE_URL


def test_tombol_dan_input_login_semantik(page):
    """Memastikan elemen form login terpadu dapat ditemukan via semantic locator (tahan perubahan CSS)."""
    page.goto(f"{BASE_URL}/login", wait_until="domcontentloaded")

    expect(page.get_by_label("Email atau Nomor WhatsApp")).to_be_visible()
    expect(page.get_by_label("Kata Sandi")).to_be_visible()
    expect(page.get_by_role("button", name="Masuk Sekarang")).to_be_visible()
    expect(page.get_by_role("link", name="Daftar di sini")).to_be_visible()


def test_member_memilih_paket_ke_checkout_invoice(member_page):
    """TC-MEM-001: Member memilih paket membership aktif dan diarahkan ke halaman checkout detail pembayaran."""
    member_page.goto(f"{BASE_URL}/membership/packages", wait_until="domcontentloaded")
    expect(member_page.get_by_role("heading", name="Pilih Paket Keanggotaan")).to_be_visible()

    paket_link = member_page.locator("a[href*='/membership/checkout/']").first
    expect(paket_link).to_be_visible()
    paket_link.click()
    member_page.wait_for_load_state("domcontentloaded")

    expect(member_page).to_have_url(re.compile(r"/membership/checkout/\d+"))
    expect(member_page.get_by_role("heading", name="Detail Pembayaran & Konfirmasi")).to_be_visible()
