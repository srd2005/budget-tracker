"""Generates low-fidelity wireframe SVGs into docs/wireframes/ (python3 docs/make_wireframes.py)."""
import os
OUT = os.path.join(os.path.dirname(__file__), "wireframes")
os.makedirs(OUT, exist_ok=True)
INK, LINE, FILL, SOFT = "#334155", "#94a3b8", "#ffffff", "#e2e8f0"

class Svg:
    def __init__(s, w, h): s.w, s.h, s.p = w, h, []
    def rect(s, x, y, w, h, fill=FILL, stroke=LINE, r=4, dash=False):
        d = ' stroke-dasharray="4 3"' if dash else ""
        s.p.append(f'<rect x="{x}" y="{y}" width="{w}" height="{h}" rx="{r}" fill="{fill}" stroke="{stroke}"{d}/>')
    def text(s, x, y, t, size=11, weight="400", fill=INK, anchor="start"):
        t = t.replace("&", "&amp;")
        s.p.append(f'<text x="{x}" y="{y}" font-size="{size}" font-weight="{weight}" fill="{fill}" text-anchor="{anchor}" font-family="Arial, sans-serif">{t}</text>')
    def line(s, x1, y1, x2, y2, c=LINE): s.p.append(f'<line x1="{x1}" y1="{y1}" x2="{x2}" y2="{y2}" stroke="{c}"/>')
    def input(s, x, y, w, label, ph=""):
        s.text(x, y, label, 10, "700"); s.rect(x, y + 4, w, 22, r=3)
        if ph: s.text(x + 6, y + 19, ph, 9, fill="#94a3b8")
    def button(s, x, y, w, t, primary=True):
        s.rect(x, y, w, 26, fill=INK if primary else SOFT, stroke=INK if primary else LINE, r=5)
        s.text(x + w / 2, y + 17, t, 10, "700", "#fff" if primary else INK, "middle")
    def nav(s, w, mobile=False):
        s.rect(0, 0, w, 34, fill=INK, stroke=INK, r=0)
        s.text(12, 22, "Budget Tracker", 12, "700", "#fff")
        if mobile: s.rect(w - 62, 6, 52, 22, fill=INK, stroke="#fff", r=4); s.text(w - 36, 21, "Menu", 9, "400", "#fff", "middle")
        else:
            for i, t in enumerate(["Dashboard", "Transactions", "Categories", "Log out"]):
                s.text(w - 300 + i * 72, 22, t, 9, "400", "#fff")
    def note(s, x, y, t): s.text(x, y, t, 8, "400", "#b45309")
    def save(s, name, title):
        body = "\n".join(s.p)
        open(os.path.join(OUT, name + ".svg"), "w").write(
            f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {s.w} {s.h}" width="{s.w}" height="{s.h}">'
            f'<rect width="{s.w}" height="{s.h}" fill="#f8fafc" stroke="{LINE}"/>{body}</svg>')

W, H = 520, 340
# 1 Login
s = Svg(W, H); s.nav(W)
s.rect(150, 60, 220, 200, r=8); s.text(165, 85, "Log in", 14, "700")
s.input(165, 105, 190, "Email", "name@example.com"); s.input(165, 150, 190, "Password", "********")
s.button(165, 198, 80, "Log in"); s.text(165, 245, "No account yet? Create one", 9, fill="#2563eb")
s.note(380, 120, "JS validation: messages"); s.note(380, 131, "under each field"); s.save("01-login", "Login")
# 2 Register
s = Svg(W, H); s.nav(W)
s.rect(150, 44, 220, 280, r=8); s.text(165, 66, "Create account", 14, "700")
for i, (l, p) in enumerate([("Full name", ""), ("Email", ""), ("Password", "min 8, letter + number"), ("Confirm password", "")]):
    s.input(165, 84 + i * 46, 190, l, p)
s.button(165, 272, 110, "Create account"); s.save("02-register", "Register")
# 3 Dashboard
s = Svg(W, H); s.nav(W)
s.text(20, 62, "Dashboard", 15, "700"); s.rect(400, 46, 100, 22); s.text(408, 61, "Dec 2026", 9)
for i, (l, v) in enumerate([("Income", "9,600.00 SAR"), ("Expenses", "3,966.25 SAR"), ("Balance", "5,633.75 SAR")]):
    x = 20 + i * 164; s.rect(x, 80, 154, 52, r=6); s.text(x + 10, 98, l, 9, fill="#64748b"); s.text(x + 10, 120, v, 13, "700")
s.rect(20, 146, 238, 176, r=6); s.text(30, 166, "Spending by category", 11, "700")
for i, (n, p) in enumerate([("Bills", .7), ("Shopping", 1), ("Food", .65), ("Transport", .6)]):
    y = 186 + i * 32; s.text(30, y, n, 9); s.rect(30, y + 5, 218, 8, fill=SOFT, r=4, stroke=SOFT); s.rect(30, y + 5, 218 * p, 8, fill=LINE, r=4, stroke=LINE)
s.rect(268, 146, 232, 176, r=6); s.text(278, 166, "Recent transactions", 11, "700")
for i in range(5):
    y = 188 + i * 26; s.text(278, y, "Category / date", 9); s.text(490, y, "-000.00", 9, "700", anchor="end"); s.line(278, y + 8, 490, y + 8, SOFT)
s.note(30, 334, "Bar turns red when the monthly limit is exceeded"); s.save("03-dashboard", "Dashboard")
# 4 Transactions
s = Svg(W, H); s.nav(W)
s.text(20, 62, "Transactions", 15, "700"); s.button(380, 46, 120, "+ Add transaction")
s.rect(20, 76, 480, 46, r=6)
for i, l in enumerate(["Month", "Type", "Category"]): s.input(30 + i * 120, 90, 100, l)
s.button(400, 92, 70, "Filter", False)
s.rect(20, 134, 480, 190, r=6, fill=FILL)
for i, h in enumerate(["Date", "Category", "Note", "Amount", "Actions"]): s.text(30 + [0, 80, 170, 300, 390][i], 154, h, 9, "700")
s.line(20, 162, 500, 162)
for i in range(5):
    y = 182 + i * 28
    for j, t in enumerate(["2026-12-10", "Food", "Groceries", "-120.50", "Edit  Delete"]): s.text(30 + [0, 80, 170, 300, 390][j], y, t, 9, fill="#2563eb" if j == 4 else INK)
    s.line(20, y + 9, 500, y + 9, SOFT)
s.save("04-transactions", "Transactions list")
# 5 Add/Edit
s = Svg(W, H); s.nav(W)
s.rect(130, 48, 260, 275, r=8); s.text(145, 72, "Add / Edit transaction", 13, "700")
s.text(145, 94, "Type", 10, "700"); s.rect(145, 100, 10, 10, r=5); s.text(160, 109, "Expense", 9); s.rect(220, 100, 10, 10, r=5); s.text(235, 109, "Income", 9)
s.input(145, 128, 230, "Amount (SAR)"); s.input(145, 172, 110, "Date"); s.input(265, 172, 110, "Category  v"); s.input(145, 216, 230, "Note (optional)")
s.button(145, 270, 110, "Save"); s.button(265, 270, 80, "Cancel", False); s.save("05-transaction-form", "Add / edit form")
# 6 Categories
s = Svg(W, H); s.nav(W)
s.text(20, 62, "Categories & monthly limits", 15, "700")
s.rect(20, 76, 480, 62, r=6); s.input(30, 92, 180, "Name"); s.input(220, 92, 150, "Monthly limit (optional)"); s.button(390, 94, 60, "Add")
s.rect(20, 150, 480, 172, r=6)
for i, h in enumerate(["Category", "Monthly limit", "Actions"]): s.text(30 + [0, 150, 380][i], 170, h, 9, "700")
s.line(20, 178, 500, 178)
for i, n in enumerate(["Food", "Transport", "Bills", "Shopping"]):
    y = 202 + i * 30; s.text(30, y, n, 9); s.rect(180, y - 14, 90, 20, r=3); s.button(280, y - 16, 50, "Save", False); s.text(380, y, "Delete", 9, fill="#dc2626"); s.line(20, y + 9, 500, y + 9, SOFT)
s.save("06-categories", "Categories")
# 7 Mobile dashboard
s = Svg(220, 440); s.nav(220, True)
s.text(12, 58, "Dashboard", 13, "700"); s.rect(12, 66, 196, 22); s.text(20, 81, "Dec 2026", 9)
for i, l in enumerate(["Income", "Expenses", "Balance"]): s.rect(12, 98 + i * 50, 196, 42, r=6); s.text(22, 116 + i * 50, l, 9, fill="#64748b"); s.text(22, 133 + i * 50, "0,000.00 SAR", 12, "700")
s.rect(12, 252, 196, 100, r=6); s.text(20, 270, "Spending by category", 10, "700")
for i in range(3): s.rect(20, 284 + i * 22, 180, 8, fill=SOFT, r=4, stroke=SOFT); s.rect(20, 284 + i * 22, 120 - i * 25, 8, fill=LINE, r=4, stroke=LINE)
s.rect(12, 362, 196, 66, r=6); s.text(20, 380, "Recent transactions", 10, "700"); s.line(20, 392, 200, 392, SOFT); s.text(20, 408, "Category / date", 9); s.text(200, 408, "-000.00", 9, "700", anchor="end")
s.save("07-mobile-dashboard", "Mobile dashboard")
print("wireframes written to", OUT)
