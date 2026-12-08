import re
from playwright.sync_api import expect
from conftest import BASE_URL


def test_upload_bukti_pembayaran_valid_membuat_transaksi_pending(member_page, valid_receipt_image):
    """TC-PAY-001: Member memilih paket, mengunggah bukti transfer valid, dan status pending bertahan setelah reload."""
    member_page.goto(f"{BASE_URL}/membership/packages", wait_until="domcontentloaded")
    member_page.locator("a[href*='/membership/checkout/']").first.click()
    member_page.wait_for_load_state("domcontentloaded")

    # Centang Syarat & Ketentuan lalu lanjut ke Upload Bukti Transfer
    member_page.locator("input[type='checkbox'][required]").check()
    member_page.get_by_role("button", name="Beli Sekarang").click()
    member_page.wait_for_load_state("domcontentloaded")

    expect(member_page).to_have_url(re.compile(r"/membership/upload-proof/\d+"))
    expect(member_page.get_by_role("heading", name="Upload Bukti Pembayaran")).to_be_visible()

    # Isi form bukti transfer dengan file gambar PNG valid
    member_page.locator("#sender_name").fill("Demo Member E2E")
    member_page.locator("#proof_image").set_input_files(valid_receipt_image)
    member_page.get_by_role("button", name="KIRIM BUKTI PEMBAYARAN").click()
    member_page.wait_for_load_state("domcontentloaded")

    # Lapisan 1: Layar status pembayaran pending tampil
    expect(member_page).to_have_url(re.compile(r"/membership/payment-status/\d+"))
    expect(member_page.get_by_role("heading", name="Bukti Pembayaran Diterima")).to_be_visible()

    # Lapisan 2: Data persistence setelah reload
    member_page.reload(wait_until="domcontentloaded")
    expect(member_page.get_by_role("heading", name="Bukti Pembayaran Diterima")).to_be_visible()

    # Lapisan 3: Tercatat di halaman riwayat transaksi member
    invoice_text = member_page.locator("span.font-mono").first.inner_text().strip()
    member_page.goto(f"{BASE_URL}/member/riwayat-transaksi", wait_until="domcontentloaded")
    expect(member_page.get_by_text(invoice_text)).to_be_visible()


def test_admin_verifikasi_pembayaran_mengaktifkan_membership(admin_page):
    """TC-PAY-004: Admin membuka portal verifikasi pembayaran, menyetujui transaksi pending, dan status berubah permanen."""
    admin_page.goto(f"{BASE_URL}/admin/verifikasi-pembayaran?status=pending", wait_until="domcontentloaded")
    expect(admin_page.get_by_role("heading", name="Riwayat Pembayaran")).to_be_visible()

    detail_btn = admin_page.get_by_role("button", name="Detail / Verifikasi").first
    expect(detail_btn).to_be_visible()
    detail_btn.click()

    # Pastikan modal detail terbuka dan tombol Setujui & Aktifkan tersedia
    approve_btn = admin_page.get_by_role("button", name="Setujui & Aktifkan")
    expect(approve_btn).to_be_visible(timeout=15000)
    invoice_id = admin_page.locator("#payment-detail-title + p").inner_text().strip()

    # Tunggu modal tertutup & JS auto-reload selesai, lalu verifikasi persistence pada tab Verified
    with admin_page.expect_navigation(wait_until="domcontentloaded", timeout=15000):
        approve_btn.click()

    admin_page.goto(f"{BASE_URL}/admin/verifikasi-pembayaran?status=verified&search={invoice_id}", wait_until="domcontentloaded")
    expect(admin_page.get_by_text(invoice_id, exact=True)).to_be_visible()
