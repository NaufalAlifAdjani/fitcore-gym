import os
import struct
import zlib
import pytest
from playwright.sync_api import expect

BASE_URL = os.environ.get("FITCORE_BASE_URL", "http://localhost:8000").rstrip("/")


def login_public(page, email: str, password: str = "password123") -> None:
    """Login melalui form autentikasi publik (/login) untuk Member atau Personal Trainer."""
    page.goto(f"{BASE_URL}/login", wait_until="domcontentloaded")
    page.get_by_label("Email atau Nomor WhatsApp").fill(email)
    page.get_by_label("Kata Sandi").fill(password)
    page.get_by_role("button", name="Masuk Sekarang").click()
    page.wait_for_load_state("domcontentloaded")


def login_admin(page, email: str = "admin@fitcore.test", password: str = "password123") -> None:
    """Login melalui portal khusus Administrator (/admin/login)."""
    page.goto(f"{BASE_URL}/admin/login", wait_until="domcontentloaded")
    page.get_by_label("Username / Email Admin").fill(email)
    page.get_by_label("Kata Sandi").fill(password)
    page.get_by_role("button", name="Masuk Sekarang").click()
    page.wait_for_load_state("domcontentloaded")


def _create_minimal_png(width: int = 120, height: int = 120) -> bytes:
    """Membuat berkas gambar PNG valid di memori tanpa library tambahan."""
    def png_chunk(chunk_type: bytes, data: bytes) -> bytes:
        chunk = chunk_type + data
        return struct.pack("!I", len(data)) + chunk + struct.pack("!I", zlib.crc32(chunk))

    raw_rows = b"".join(b"\x00" + (b"\xff\x57\x22" * width) for _ in range(height))
    ihdr = struct.pack("!IIBBBBB", width, height, 8, 2, 0, 0, 0)
    idat = zlib.compress(raw_rows)
    return (
        b"\x89PNG\r\n\x1a\n"
        + png_chunk(b"IHDR", ihdr)
        + png_chunk(b"IDAT", idat)
        + png_chunk(b"IEND", b"")
    )


@pytest.fixture
def valid_receipt_image(tmp_path):
    """Menyediakan file gambar bukti transfer PNG valid (< 2 MB) dan membersihkannya setelah tes."""
    file_path = tmp_path / "bukti_transfer_valid.png"
    file_path.write_bytes(_create_minimal_png())
    yield str(file_path)


@pytest.fixture
def member_page(browser):
    """Fixture precondition cepat: menyiapkan browser context terautentikasi sebagai Member Demo."""
    context = browser.new_context(viewport={"width": 1280, "height": 800})
    page = context.new_page()
    login_public(page, "member@gym.test", "password123")
    expect(page).to_have_url(f"{BASE_URL}/member/dashboard")
    yield page
    context.close()


@pytest.fixture
def trainer_page(browser):
    """Fixture precondition cepat: menyiapkan browser context terautentikasi sebagai Trainer Utama."""
    context = browser.new_context(viewport={"width": 1280, "height": 800})
    page = context.new_page()
    login_public(page, "trainer@fitcore.test", "password123")
    expect(page).to_have_url(f"{BASE_URL}/trainer/dashboard")
    yield page
    context.close()


@pytest.fixture
def admin_page(browser):
    """Fixture precondition cepat: menyiapkan browser context terautentikasi sebagai Admin."""
    context = browser.new_context(viewport={"width": 1280, "height": 800})
    page = context.new_page()
    login_admin(page, "admin@fitcore.test", "password123")
    expect(page).to_have_url(f"{BASE_URL}/admin/checkin")
    yield page
    context.close()


@pytest.fixture
def owner_page(browser):
    """Fixture precondition cepat: menyiapkan browser context terautentikasi sebagai Owner."""
    context = browser.new_context(viewport={"width": 1280, "height": 800})
    page = context.new_page()
    login_admin(page, "owner@gym.test", "password123")
    expect(page).to_have_url(f"{BASE_URL}/admin/dashboard")
    yield page
    context.close()
