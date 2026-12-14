import re
from playwright.sync_api import expect
from conftest import BASE_URL


def test_reservasi_sesi_pt_berhasil(member_page):
    """TC-PT-004: Member mengajukan booking sesi PT pada slot tersedia dan sisa kuota berkurang tepat 1 setelah reload."""
    # Catat sisa kuota sebelum booking
    member_page.goto(f"{BASE_URL}/pt-sessions", wait_until="domcontentloaded")
    quota_before_text = member_page.locator("div.font-extrabold span.text-\\[\\#FF5722\\]").first.inner_text().strip()
    quota_before = int(quota_before_text)

    # Buka form booking sesi PT (default trainer Coach Rama, initialDate besok)
    member_page.goto(f"{BASE_URL}/pt-sessions/create", wait_until="domcontentloaded")
    expect(member_page.get_by_role("heading", name="Pilih Jadwal & Jam Sesi Personal Trainer")).to_be_visible()

    # Tunggu slot tersedia di shift sore Coach Rama (14:00 - 21:00) selesai dimuat dari server
    slot_btn = member_page.locator("button:enabled").filter(
        has_text=re.compile(r"\b(14|15|16|17|18|19|20|21):00\b")
    ).first
    expect(slot_btn).to_be_visible(timeout=25000)
    expect(slot_btn).to_be_enabled(timeout=25000)
    slot_btn.click()

    submit_btn = member_page.get_by_role("button", name="Konfirmasi Booking Sesi")
    expect(submit_btn).to_be_enabled()
    submit_btn.click()
    member_page.wait_for_load_state("domcontentloaded")

    # Lapisan 1: Modal sukses booking muncul
    expect(member_page.get_by_text("Booking Berhasil Diajukan!")).to_be_visible()

    # Lapisan 2 & 3: Reload halaman /pt-sessions dan verifikasi sisa kuota berkurang 1 di DB
    member_page.goto(f"{BASE_URL}/pt-sessions", wait_until="domcontentloaded")
    quota_after_text = member_page.locator("div.font-extrabold span.text-\\[\\#FF5722\\]").first.inner_text().strip()
    assert int(quota_after_text) == quota_before - 1


def test_slot_di_luar_shift_trainer_dinonaktifkan(member_page):
    """Verifikasi slot pagi (07:00-11:00) dinonaktifkan untuk trainer ber-shift sore pada form booking PT."""
    member_page.goto(f"{BASE_URL}/pt-sessions/create", wait_until="domcontentloaded")
    expect(member_page.get_by_role("heading", name="Pilih Jadwal & Jam Sesi Personal Trainer")).to_be_visible()

    # Tunggu daftar slot selesai dimuat; Coach Rama (shift sore 14:00-22:00) menonaktifkan slot pagi 07:00
    morning_slot = member_page.get_by_role("button", name="07:00", exact=True).first
    expect(morning_slot).to_be_visible(timeout=25000)
    expect(morning_slot).to_be_disabled(timeout=25000)
