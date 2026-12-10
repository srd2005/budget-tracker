"""Browser tests for client-side JavaScript validation (needs: pip install playwright, a running app).
Usage: python3 tests/browser_validation_test.py http://127.0.0.1:8080   (demo user from database/seed.php)"""
import sys
from playwright.sync_api import sync_playwright
B = sys.argv[1] if len(sys.argv) > 1 else "http://127.0.0.1:8080"
res = []
def check(i, d, ok): res.append((i, d, "PASS" if ok else "FAIL")); print(i, "PASS" if ok else "FAIL", d)
with sync_playwright() as p:
    br = p.chromium.launch(args=["--no-sandbox"]) if "CHROME" not in __import__("os").environ else p.chromium.launch(executable_path=__import__("os").environ["CHROME"], args=["--no-sandbox"])
    pg = br.new_page()
    pg.goto(B + "/register", wait_until="domcontentloaded")
    pg.click("button[type=submit]")
    check("TC17", "Empty register form shows 4 'required' messages and is not submitted",
          pg.locator(".error-msg:not(:empty)").count() == 4 and pg.url.endswith("/register"))
    pg.fill("#name", "T"); pg.fill("#email", "bad"); pg.fill("#password", "abc"); pg.fill("#confirm", "xyz")
    pg.click("button[type=submit]")
    texts = " | ".join(pg.locator(".error-msg").all_inner_texts())
    check("TC18", "Invalid email, weak password and mismatch are explained", "valid email" in texts and "8 characters" in texts and "do not match" in texts)
    pg.goto(B + "/login", wait_until="domcontentloaded")
    pg.click("button[type=submit]")
    pg.fill("#email", "demo@example.com"); pg.fill("#password", "Demo1234")
    pg.click("button[type=submit]"); pg.wait_for_timeout(2500)
    check("TC19", "After a validation error, correcting the form and submitting still logs in", pg.url.rstrip("/") == B.rstrip("/"))
    pg.set_viewport_size({"width": 390, "height": 800})
    visible = pg.locator("#mainNav").is_visible()
    pg.click("#navToggle")
    check("TC20", "Mobile (390px): menu is hidden until the Menu button is pressed", (not visible) and pg.locator("#mainNav").is_visible())
    br.close()
raise SystemExit(0 if all(r[2] == "PASS" for r in res) else 1)
