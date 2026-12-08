# -*- coding: utf-8 -*-
"""Automated Chrome Selenium WebDriver runner for PandeglangTrip Tourist Modules (Modules 1-6).

Usage:
  python tests/selenium/run_selenium_wisatawan.py            # Headless against live 127.0.0.1:8000
  python tests/selenium/run_selenium_wisatawan.py --headed   # Visible Chrome browser window
  python tests/selenium/run_selenium_wisatawan.py --keep-data
"""

import argparse
import re
import socket
import subprocess
import sys
import time
import urllib.request
from pathlib import Path

from selenium import webdriver
from selenium.webdriver.chrome.options import Options
from selenium.webdriver.common.by import By
from selenium.webdriver.support import expected_conditions as EC
from selenium.webdriver.support.ui import WebDriverWait

APP_DIR = Path(__file__).resolve().parents[2]
PHP_EXE = r"C:\xampp\php\php.exe" if Path(r"C:\xampp\php\php.exe").exists() else "php"
MYSQL_EXE = r"C:\xampp\mysql\bin\mysql.exe" if Path(r"C:\xampp\mysql\bin\mysql.exe").exists() else "mysql"


def port_open(host: str, port: int) -> bool:
    try:
        with socket.create_connection((host, port), timeout=1):
            return True
    except OSError:
        return False


def wait_http(url: str, timeout: int = 20) -> bool:
    deadline = time.time() + timeout
    while time.time() < deadline:
        try:
            with urllib.request.urlopen(url, timeout=2) as resp:
                if resp.status == 200:
                    return True
        except Exception:
            time.sleep(0.4)
    return False


def parse_first_quota(text: str) -> int:
    m = re.search(r"(\d+)\s+orang", text)
    if not m:
        raise AssertionError(f"Could not parse quota from '{text}'")
    return int(m.group(1))


def fill_input(driver, element, value: str) -> None:
    element.clear()
    element.send_keys(value)


def safe_click(driver, element) -> None:
    driver.execute_script("arguments[0].scrollIntoView({block: 'center', behavior: 'instant'});", element)
    element.click()


def cleanup_test_user(raw_email_lower: str) -> None:
    """Remove only synthetic bookings, payments, and test user created by this run and restore quota."""
    php_code = (
        "require 'vendor/autoload.php';"
        "$app = require 'bootstrap/app.php';"
        "$app->make(Illuminate\\Contracts\\Console\\Kernel::class)->bootstrap();"
        "$u = App\\Models\\User::where('email', " + repr(raw_email_lower) + ")->first();"
        "if ($u) {"
        "  Illuminate\\Support\\Facades\\DB::transaction(function () use ($u) {"
        "    foreach ($u->bookings()->with(['schedule','payment'])->get() as $b) {"
        "      if ($b->status === 'PAID' && $b->schedule) { $b->schedule->increment('remaining_quota', $b->quantity); }"
        "      if ($b->payment) { $b->payment->delete(); }"
        "      $b->delete();"
        "    }"
        "    $u->delete();"
        "  });"
        "}"
    )
    subprocess.run([PHP_EXE, "-r", php_code], cwd=str(APP_DIR), check=False, capture_output=True)


def run_suite(base_url: str, headed: bool, keep_data: bool) -> int:
    options = Options()
    if not headed:
        options.add_argument("--headless=new")
    options.add_argument("--window-size=1366,920")
    options.add_argument("--disable-gpu")
    options.add_argument("--no-sandbox")

    ts = int(time.time())
    raw_email = f"Selenium.Wst.{ts}@Example.COM"
    email_lower = raw_email.lower()
    password = "password123"
    results = []

    def record(tc_id: str, modul: str, skenario: str, fn) -> None:
        t0 = time.perf_counter()
        try:
            detail = fn()
            ms = int((time.perf_counter() - t0) * 1000)
            print(f"[PASS] {tc_id} | {modul} | {skenario} ({ms} ms) -> {detail}")
            results.append((tc_id, True, detail))
        except Exception as exc:
            ms = int((time.perf_counter() - t0) * 1000)
            print(f"[FAIL] {tc_id} | {modul} | {skenario} ({ms} ms) -> {type(exc).__name__}: {exc}")
            results.append((tc_id, False, f"{type(exc).__name__}: {exc}"))
            raise

    driver = webdriver.Chrome(options=options)
    wait = WebDriverWait(driver, 10)
    state = {}

    try:
        # TC-WST-001: Registrasi akun wisatawan valid (termasuk normalisasi email uppercase)
        def tc01():
            driver.get(f"{base_url}/register")
            fill_input(driver, wait.until(EC.visibility_of_element_located((By.ID, "name"))), "Jamal Wisatawan")
            fill_input(driver, driver.find_element(By.ID, "email"), raw_email)
            fill_input(driver, driver.find_element(By.ID, "phone"), "081234500999")
            fill_input(driver, driver.find_element(By.ID, "address"), "Pandeglang, Banten")
            fill_input(driver, driver.find_element(By.ID, "password"), password)
            fill_input(driver, driver.find_element(By.ID, "password_confirmation"), password)
            safe_click(driver, driver.find_element(By.ID, "btn-register"))
            alert = wait.until(EC.visibility_of_element_located((By.CSS_SELECTOR, ".alert-success")))
            assert "/login" in driver.current_url, driver.current_url
            assert "Akun berhasil dibuat" in alert.text, alert.text
            return f"Redirect {driver.current_url} ({email_lower})"

        record("TC-WST-001", "Modul 1: Auth (FK-01)", "Registrasi wisatawan & normalisasi email", tc01)

        # TC-WST-002: Login kata sandi salah
        def tc02():
            driver.get(f"{base_url}/login")
            fill_input(driver, wait.until(EC.visibility_of_element_located((By.ID, "email"))), email_lower)
            fill_input(driver, driver.find_element(By.ID, "password"), "salahpassword")
            safe_click(driver, driver.find_element(By.ID, "btn-login"))
            err = wait.until(EC.visibility_of_element_located((By.CSS_SELECTOR, ".alert-danger")))
            assert "/login" in driver.current_url, driver.current_url
            assert len(err.text.strip()) > 0
            return "Login ditolak dengan .alert-danger"

        record("TC-WST-002", "Modul 1: Auth (FK-01)", "Login kata sandi salah", tc02)

        # TC-WST-003: Login kredensial valid
        def tc03():
            driver.get(f"{base_url}/login")
            fill_input(driver, wait.until(EC.visibility_of_element_located((By.ID, "email"))), email_lower)
            fill_input(driver, driver.find_element(By.ID, "password"), password)
            safe_click(driver, driver.find_element(By.ID, "btn-login"))
            h1 = wait.until(EC.visibility_of_element_located((By.CSS_SELECTOR, "main h1")))
            assert "/dashboard" in driver.current_url, driver.current_url
            assert "Halo, Jamal Wisatawan" in h1.text, h1.text
            return f"Dashboard tampil: '{h1.text.strip()}'"

        record("TC-WST-003", "Modul 1: Auth (FK-01)", "Login kredensial valid", tc03)

        # Logout ke tamu untuk uji CBF guest
        safe_click(driver, driver.find_element(By.ID, "btn-logout"))
        wait.until(EC.url_to_be(f"{base_url}/"))

        # TC-WST-004: Katalog & Rekomendasi CBF tanpa login
        def tc04():
            driver.get(f"{base_url}/destinations")
            fill_input(driver, wait.until(EC.visibility_of_element_located((By.ID, "search"))), "berenang pasir")
            safe_click(driver, driver.find_element(By.ID, "interest-pantai"))
            safe_click(driver, driver.find_element(By.ID, "btn-search-cbf"))
            card = wait.until(EC.visibility_of_element_located((By.CSS_SELECTOR, ".travel-card")))
            assert "Pantai Carita" in card.text and "% cocok" in card.text and "Cocok pada:" in card.text, card.text
            return "Pantai Carita muncul di peringkat teratas dengan skor % cocok"

        record("TC-WST-004", "Modul 2: Katalog & CBF (FK-02)", "Rekomendasi CBF tanpa login", tc04)

        # TC-WST-005: Pencarian CBF tanpa kecocokan
        def tc05():
            driver.get(f"{base_url}/destinations")
            fill_input(driver, wait.until(EC.visibility_of_element_located((By.ID, "search"))), "saljukutubzzz")
            safe_click(driver, driver.find_element(By.ID, "btn-search-cbf"))
            h2 = wait.until(EC.visibility_of_element_located((By.CSS_SELECTOR, "main .card h2")))
            assert "Belum ada perjalanan yang cocok" in h2.text, h2.text
            return f"Empty state tampil: '{h2.text.strip()}'"

        record("TC-WST-005", "Modul 2: Katalog & CBF (FK-02)", "Pencarian CBF tanpa kecocokan", tc05)

        # Login kembali untuk Modul 3-6
        driver.get(f"{base_url}/login")
        fill_input(driver, wait.until(EC.visibility_of_element_located((By.ID, "email"))), email_lower)
        fill_input(driver, driver.find_element(By.ID, "password"), password)
        safe_click(driver, driver.find_element(By.ID, "btn-login"))
        wait.until(EC.url_contains("/dashboard"))

        # TC-WST-006: Pemesanan Tiket Destinasi (PENDING, kuota belum berubah)
        def tc06():
            driver.get(f"{base_url}/destinations/1")
            quota_before = parse_first_quota(
                wait.until(EC.visibility_of_element_located((By.CSS_SELECTOR, "table tbody tr:first-child td:last-child"))).text
            )
            state["dest_quota_before"] = quota_before
            fill_input(driver, wait.until(EC.visibility_of_element_located((By.ID, "quantity"))), "2")
            safe_click(driver, driver.find_element(By.ID, "btn-book-submit"))
            wait.until(EC.url_contains("/payment"))
            state["dest_payment_url"] = driver.current_url
            state["dest_booking_id"] = state["dest_payment_url"].split("/bookings/")[1].split("/")[0]
            pay_text = driver.find_element(By.CSS_SELECTOR, "main .card").text
            assert "Rp 50.000" in pay_text and "Menunggu" in pay_text, pay_text
            driver.get(f"{base_url}/destinations/1")
            quota_after_pending = parse_first_quota(
                wait.until(EC.visibility_of_element_located((By.CSS_SELECTOR, "table tbody tr:first-child td:last-child"))).text
            )
            assert quota_after_pending == quota_before, f"{quota_after_pending} != {quota_before}"
            return f"PENDING #{state['dest_booking_id']} Rp 50.000; kuota tetap {quota_after_pending}"

        record("TC-WST-006", "Modul 3: Pemesanan Tiket (FK-03)", "Pemesanan tiket destinasi (PENDING)", tc06)

        # TC-WST-007: BVA Pemesanan tiket melebihi kuota
        def tc07():
            driver.get(f"{base_url}/destinations/1")
            over_qty = str(state["dest_quota_before"] + 1)
            fill_input(driver, wait.until(EC.visibility_of_element_located((By.ID, "quantity"))), over_qty)
            safe_click(driver, driver.find_element(By.ID, "btn-book-submit"))
            err = wait.until(EC.visibility_of_element_located((By.CSS_SELECTOR, ".alert-danger")))
            assert "Jumlah peserta melebihi kuota tersedia" in err.text, err.text
            return f"Quantity {over_qty} ditolak: batas kuota terjaga"

        record("TC-WST-007", "Modul 3: Pemesanan Tiket (FK-03)", "Boundary Value (Quota + 1)", tc07)

        # TC-WST-008: Pemesanan Paket Tur (PENDING)
        def tc08():
            driver.get(f"{base_url}/tours/1")
            state["tour_quota_before"] = parse_first_quota(
                wait.until(EC.visibility_of_element_located((By.CSS_SELECTOR, "table tbody tr:first-child td:last-child"))).text
            )
            fill_input(driver, wait.until(EC.visibility_of_element_located((By.ID, "quantity"))), "2")
            safe_click(driver, driver.find_element(By.ID, "btn-book-submit"))
            wait.until(EC.url_contains("/payment"))
            state["tour_payment_url"] = driver.current_url
            state["tour_booking_id"] = state["tour_payment_url"].split("/bookings/")[1].split("/")[0]
            pay_text = driver.find_element(By.CSS_SELECTOR, "main .card").text
            assert "Ujung Kulon Explorer" in pay_text and "Rp 1.500.000" in pay_text and "Menunggu" in pay_text, pay_text
            return f"PENDING Tur #{state['tour_booking_id']} Rp 1.500.000"

        record("TC-WST-008", "Modul 4: Pemesanan Tur (FK-03)", "Pemesanan paket tur (PENDING)", tc08)

        # TC-WST-009: Simulasi Pembayaran Digital Atomik (PAID & kuota berkurang)
        def tc09():
            driver.get(state["dest_payment_url"])
            safe_click(driver, wait.until(EC.visibility_of_element_located((By.ID, "payment-method-dana"))))
            safe_click(driver, driver.find_element(By.ID, "btn-pay-confirm"))
            wait.until(EC.url_contains("/payment/success"))
            h1 = wait.until(EC.visibility_of_element_located((By.CSS_SELECTOR, "main h1"))).text
            assert "Sampai jumpa di Pandeglang!" in h1, h1
            driver.get(f"{base_url}/destinations/1")
            quota_after = parse_first_quota(
                wait.until(EC.visibility_of_element_located((By.CSS_SELECTOR, "table tbody tr:first-child td:last-child"))).text
            )
            expected_quota = state["dest_quota_before"] - 2
            assert quota_after == expected_quota, f"{quota_after} != {expected_quota}"
            return f"PAID sukses; kuota Pantai Carita {state['dest_quota_before']} -> {quota_after}"

        record("TC-WST-009", "Modul 5: Pembayaran Digital (FK-04)", "Simulasi pembayaran DANA (PAID)", tc09)

        # TC-WST-010: Filter riwayat PENDING & Pembatalan tanpa mengubah kuota
        def tc10():
            driver.get(f"{base_url}/bookings?status=PENDING")
            wait.until(EC.visibility_of_element_located((By.ID, "status")))
            driver.get(f"{base_url}/bookings/{state['tour_booking_id']}")
            safe_click(driver, wait.until(EC.visibility_of_element_located((By.ID, "btn-cancel-booking"))))
            wait.until(EC.alert_is_present())
            driver.switch_to.alert.accept()
            alert = wait.until(EC.visibility_of_element_located((By.CSS_SELECTOR, ".alert-success"))).text
            assert "Pemesanan dibatalkan. Kuota tidak berubah." in alert, alert
            driver.get(f"{base_url}/tours/1")
            tour_quota_after = parse_first_quota(
                wait.until(EC.visibility_of_element_located((By.CSS_SELECTOR, "table tbody tr:first-child td:last-child"))).text
            )
            assert tour_quota_after == state["tour_quota_before"], f"{tour_quota_after} != {state['tour_quota_before']}"
            return f"Status CANCELLED; kuota tur tetap {tour_quota_after}"

        record("TC-WST-010", "Modul 6: Riwayat & Batal (FK-05)", "Filter PENDING & batal tanpa ubah kuota", tc10)

        # TC-WST-011: Kunci status PAID & E-Ticket + Unduh PDF valid
        def tc11():
            driver.get(f"{base_url}/bookings/{state['dest_booking_id']}")
            view_ticket = wait.until(EC.visibility_of_element_located((By.ID, "btn-view-ticket")))
            cancel_btns = driver.find_elements(By.ID, "btn-cancel-booking")
            pdf_btns = driver.find_elements(By.ID, "btn-download-pdf")
            assert len(cancel_btns) == 0 and len(pdf_btns) >= 1
            safe_click(driver, view_ticket)
            wait.until(EC.url_contains("/ticket"))
            ticket_text = wait.until(EC.visibility_of_element_located((By.CSS_SELECTOR, ".ticket-print"))).text
            assert "TERBAYAR" in ticket_text, ticket_text
            cookies = "; ".join(f"{c['name']}={c['value']}" for c in driver.get_cookies())
            req = urllib.request.Request(f"{base_url}/bookings/{state['dest_booking_id']}/ticket/pdf", headers={"Cookie": cookies})
            with urllib.request.urlopen(req, timeout=5) as resp:
                ct = resp.headers.get("Content-Type", "")
                hdr = resp.read(8)
                assert "application/pdf" in ct and hdr.startswith(b"%PDF-1.4"), (ct, hdr)
            return "Tombol batal terkunci (0), E-Ticket TERBAYAR & PDF %PDF-1.4 valid"

        record("TC-WST-011", "Modul 6: Riwayat & E-Ticket (FK-05)", "Kunci PAID & Unduh E-Ticket PDF", tc11)

        # TC-WST-012: Proteksi akses tamu
        def tc12():
            safe_click(driver, driver.find_element(By.ID, "btn-logout"))
            wait.until(EC.url_to_be(f"{base_url}/"))
            driver.get(f"{base_url}/bookings")
            wait.until(EC.url_contains("/login"))
            assert "/login" in driver.current_url, driver.current_url
            return f"Akses guest /bookings dialihkan ke {driver.current_url}"

        record("TC-WST-012", "Modul 1 & 6: Access Control", "Proteksi akses tamu /bookings", tc12)

    finally:
        driver.quit()
        if not keep_data:
            cleanup_test_user(email_lower)

    passed = sum(1 for _, ok, _ in results if ok)
    total = len(results)
    print(f"\nSUMMARY: {passed}/{total} PASS ({(passed / total * 100) if total else 0:.2f}%)")
    return 0 if passed == total and total == 12 else 1


def main() -> int:
    parser = argparse.ArgumentParser(description="PandeglangTrip Tourist Selenium WebDriver Suite")
    parser.add_argument("--base-url", default="http://127.0.0.1:8000", help="Target Laravel URL")
    parser.add_argument("--headed", action="store_true", help="Run visible Chrome window instead of headless")
    parser.add_argument("--keep-data", action="store_true", help="Keep synthetic test user and bookings in DB")
    args = parser.parse_args()

    serve_proc = None
    if not port_open("127.0.0.1", 8000) and "127.0.0.1:8000" in args.base_url:
        print("Starting temporary php artisan serve on 127.0.0.1:8000...")
        serve_proc = subprocess.Popen(
            [PHP_EXE, "artisan", "serve", "--host=127.0.0.1", "--port=8000"],
            cwd=str(APP_DIR),
            stdout=subprocess.DEVNULL,
            stderr=subprocess.DEVNULL,
        )
        if not wait_http(args.base_url, timeout=20):
            serve_proc.terminate()
            print("ERROR: Laravel server failed to start on 127.0.0.1:8000")
            return 1

    try:
        return run_suite(args.base_url, args.headed, args.keep_data)
    finally:
        if serve_proc is not None:
            serve_proc.terminate()
            try:
                serve_proc.wait(timeout=5)
            except subprocess.TimeoutExpired:
                serve_proc.kill()


if __name__ == "__main__":
    sys.exit(main())
