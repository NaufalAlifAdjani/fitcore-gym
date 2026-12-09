from playwright.sync_api import expect
from conftest import BASE_URL


def test_pembatalan_sesi_dalam_batas_waktu_terkunci(member_page):
    """TC-PT-008: Sesi dalam rentang deadline (< 24 jam) tidak menampilkan tombol pembatalan."""
    member_page.goto(f"{BASE_URL}/pt-sessions", wait_until="domcontentloaded")
    member_page.get_by_role("button", name="Daftar Sesi").click()

    expect(member_page.get_by_role("heading", name="Daftar Sesi Latihan")).to_be_visible()
    expect(member_page.get_by_text("Batas waktu lewat (< 24 jam)").first).to_be_visible()


def test_pembatalan_sesi_memenuhi_syarat_mengembalikan_kuota(member_page):
    """TC-PT-009: Pembatalan sesi yang memenuhi syarat batas waktu mengubah status dan mengembalikan +1 kuota."""
    member_page.goto(f"{BASE_URL}/pt-sessions", wait_until="domcontentloaded")
    quota_before = int(member_page.locator("div.font-extrabold span.text-\\[\\#FF5722\\]").first.inner_text().strip())

    member_page.get_by_role("button", name="Daftar Sesi").click()
    expect(member_page.get_by_role("heading", name="Daftar Sesi Latihan")).to_be_visible()

    cancel_btn = member_page.get_by_role("button", name="Batal Sesi").first
    expect(cancel_btn).to_be_visible()
    cancel_btn.click()

    expect(member_page.get_by_role("heading", name="Batalkan Sesi Latihan?")).to_be_visible()
    member_page.get_by_role("button", name="Ya, Batalkan Sesi").click()

    # Tunggu modal tertutup lalu reload untuk memastikan perubahan kuota tersimpan di DB
    expect(member_page.get_by_role("heading", name="Batalkan Sesi Latihan?")).to_be_hidden(timeout=15000)
    member_page.reload(wait_until="domcontentloaded")
    quota_after = int(member_page.locator("div.font-extrabold span.text-\\[\\#FF5722\\]").first.inner_text().strip())
    assert quota_after == quota_before + 1
