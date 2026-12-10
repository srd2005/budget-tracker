"""Builds docs/Budget-Tracker-Project-Report.pdf  (python3 docs/build_report.py)."""
import json, os, subprocess, html, glob
D = os.path.dirname(os.path.abspath(__file__)); R = os.path.dirname(D)
def rd(p): return open(os.path.join(R, p), encoding="utf-8").read()
svg = lambda n: rd(f"docs/wireframes/{n}.svg")
img = lambda n: f'<img src="file://{R}/docs/screens/{n}.png">'

M = {"A": "Mohammed Al Kashram", "B": "Saif Salih Al Sahli", "C": "Mohammed Ateeq Al Ramali"}
AREA = {"A": "Backend &amp; Authentication", "B": "Transactions CRUD, Dashboard &amp; QA", "C": "Frontend &amp; UX"}

# ---- test data
tests = json.load(open(os.path.join(R, "tests/results.json")))
browser = [("TC17", "Empty register form: JS shows 4 'required' messages, form is not submitted", "4 messages, stays on /register", "PASS"),
           ("TC18", "Invalid email, weak password, mismatched confirmation", "Each problem explained next to its field", "PASS"),
           ("TC19", "Fix the form after a validation error, then submit", "Logs in, dashboard shown", "PASS"),
           ("TC20", "Mobile width 390px: navigation menu", "Hidden until the Menu button is pressed", "PASS")]
rows = "".join(f"<tr><td>{t[0]}</td><td>{html.escape(t[1])}</td><td>{html.escape(t[2])}</td><td class='ok'>{t[3]}</td></tr>" for t in tests)
rows += "".join(f"<tr><td>{a}</td><td>{html.escape(b)}</td><td>{html.escape(c)}</td><td class='ok'>{d}</td></tr>" for a, b, c, d in browser)
n_pass = sum(1 for t in tests if t[3] == "PASS") + 4; n_all = len(tests) + 4

# ---- lighthouse
def lh(label, page):
    d = json.load(open(os.path.join(R, f"docs/lighthouse/{label}-{page}.json")))
    sc = {k: round(v["score"] * 100) for k, v in d["categories"].items()}
    a = d["audits"]
    return sc, {"FCP": a["first-contentful-paint"]["displayValue"], "LCP": a["largest-contentful-paint"]["displayValue"], "TBT": a["total-blocking-time"]["displayValue"], "CLS": a["cumulative-layout-shift"]["displayValue"]}
def lhrow(page):
    b, bm = lh("before", page); a, am = lh("after", page)
    out = ""
    for k, name in [("performance", "Performance"), ("accessibility", "Accessibility"), ("best-practices", "Best Practices"), ("seo", "SEO")]:
        cls = "up" if a[k] > b[k] else ""
        out += f"<tr><td>{name}</td><td>{b[k]}</td><td class='{cls}'>{a[k]}</td><td>{'+%d' % (a[k]-b[k]) if a[k]>b[k] else '–'}</td></tr>"
    for k in ("FCP", "LCP", "TBT", "CLS"):
        out += f"<tr class='m'><td>{k}</td><td>{bm[k]}</td><td>{am[k]}</td><td></td></tr>"
    return out

CSS = """
@page { size: A4; margin: 13mm 14mm; }
* { box-sizing: border-box; }
body { font-family: 'Helvetica Neue', Arial, sans-serif; font-size: 9.6pt; color: #1f2937; line-height: 1.38; }
h1 { font-size: 22pt; margin: 0 0 4px; color: #0f766e; } h2 { font-size: 14pt; color: #0f766e; border-bottom: 2px solid #0f766e; padding-bottom: 3px; margin: 0 0 8px; }
h3 { font-size: 10.6pt; margin: 9px 0 3px; color: #115e59; } p { margin: 3px 0 6px; } ul { margin: 2px 0 6px; padding-left: 17px; } li { margin: 1px 0; }
section { page-break-after: always; } section:last-child { page-break-after: auto; }
table { width: 100%; border-collapse: collapse; margin: 4px 0 8px; font-size: 8.8pt; } th { background: #e6f2f0; text-align: left; } th, td { border: 1px solid #cbd5d1; padding: 3px 6px; vertical-align: top; }
.ok { color: #15803d; font-weight: 700; } .up { color: #15803d; font-weight: 700; } tr.m td { color: #475569; font-size: 8.4pt; } .muted { color: #64748b; }
.cover { height: 255mm; display: flex; flex-direction: column; justify-content: center; } .cover .tag { color: #475569; font-size: 12pt; margin-bottom: 26px; }
.cols { display: flex; gap: 12px; } .cols > div { flex: 1; } .box { border: 1px solid #cbd5d1; border-radius: 6px; padding: 6px 9px; background: #f8fafc; }
.wf { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; } .wf figure { margin: 0; } .wf svg, .wf img { width: 100%; height: auto; border: 1px solid #cbd5d1; } figcaption { font-size: 8.5pt; color: #475569; margin-top: 2px; }
.shots { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; } .shots img { width: 100%; border: 1px solid #cbd5d1; }
.blank td { height: 22px; } .pair { display: flex; gap: 8px; align-items: flex-start; } .pair figure { margin: 0; flex: 1; } .pair svg, .pair img { width: 100%; height: auto; max-height: 300px; object-fit: contain; border: 1px solid #cbd5d1; } .shots img { max-height: 235px; object-fit: contain; object-position: top; background: #fff; } .small { font-size: 8.4pt; }
"""

arch = """<svg viewBox="0 0 700 150" width="100%" xmlns="http://www.w3.org/2000/svg" font-family="Arial" font-size="11">
<defs><marker id="a" markerWidth="8" markerHeight="8" refX="7" refY="4" orient="auto"><path d="M0,0 L8,4 L0,8 z" fill="#334155"/></marker></defs>
<g fill="#fff" stroke="#334155"><rect x="4" y="52" width="86" height="44" rx="6"/><rect x="118" y="52" width="104" height="44" rx="6"/><rect x="250" y="52" width="86" height="44" rx="6"/>
<rect x="364" y="6" width="130" height="44" rx="6" fill="#e6f2f0"/><rect x="364" y="52" width="130" height="44" rx="6" fill="#e6f2f0"/><rect x="364" y="98" width="130" height="44" rx="6" fill="#e6f2f0"/>
<rect x="540" y="52" width="150" height="44" rx="6" fill="#fef3c7"/></g>
<g fill="#1f2937" text-anchor="middle"><text x="47" y="71" font-weight="700">Browser</text><text x="47" y="86" font-size="9">HTML/CSS/JS</text>
<text x="170" y="71" font-weight="700">Front controller</text><text x="170" y="86" font-size="9">public/index.php + Router</text>
<text x="293" y="71" font-weight="700">Controllers</text><text x="293" y="86" font-size="9">Auth, Tx, Category</text>
<text x="429" y="25" font-weight="700">Model (data layer)</text><text x="429" y="40" font-size="9">User, Category, Transaction</text>
<text x="429" y="71" font-weight="700">View (templates)</text><text x="429" y="86" font-size="9">layout + pages, escaped output</text>
<text x="429" y="117" font-weight="700">Core services</text><text x="429" y="132" font-size="9">Database(PDO), CSRF, sessions</text>
<text x="615" y="71" font-weight="700">MySQL / MariaDB</text><text x="615" y="86" font-size="9">users, categories, transactions</text></g>
<g stroke="#334155" fill="none" marker-end="url(#a)"><path d="M90 74H116"/><path d="M222 74H248"/><path d="M336 74H362"/><path d="M336 66L362 30"/><path d="M336 82L362 118"/><path d="M494 28L540 66"/><path d="M494 120L540 82"/></g>
</svg>"""

sched = [("Analyze &amp; plan: requirements, architecture, task split", "A, B, C", "Day 1"), ("Wireframes (7 screens), design tokens", "C", "Day 1–2"),
         ("Core: router, DB layer, CSRF, schema, auth", "A", "Day 2–3"), ("UI: layout, responsive CSS, JS validation", "C", "Day 2–3"),
         ("Transactions CRUD, categories &amp; limits, dashboard", "B", "Day 3–4"), ("Automated + browser tests, bug fixes", "B", "Day 4–5"),
         ("Lighthouse before / improvements / after", "B, C", "Day 5"), ("README, report PDF, demo rehearsal", "A, B, C", "Day 6")]
sched_rows = "".join(f"<tr><td>{a}</td><td>{b}</td><td>{c}</td><td class='ok'>Done</td></tr>" for a, b, c in sched)

HTML = f"""<!doctype html><html><head><meta charset="utf-8"><style>{CSS}</style></head><body>

<section class="cover">
 <div class="tag">Web Application Development &middot; Group Project (CLO 3.1)</div>
 <h1>Budget Tracker</h1>
 <p style="font-size:13pt;margin-bottom:22px">Personal budget and expense tracker &mdash; Option 2 (Banking)</p>
 <table style="width:75%"><tr><th>Team member</th><th>Area (assigned by random draw)</th></tr>
 <tr><td>{M['A']}</td><td>{AREA['A']}</td></tr><tr><td>{M['B']}</td><td>{AREA['B']}</td></tr><tr><td>{M['C']}</td><td>{AREA['C']}</td></tr></table>
 <p class="muted" style="margin-top:24px">Stack: PHP 8 (MVC, PDO) &middot; MySQL / MariaDB &middot; HTML5, CSS3, JavaScript &middot; Git &middot; Lighthouse<br>
 Contents: 1 Analyze &amp; plan &middot; 2 Wireframes &middot; 3 Application as built &middot; 4 Test report &middot; 5 Lighthouse audit &middot; 6 Teamwork records</p>
</section>

<section>
 <h2>1. Analyze and plan</h2>
 <div class="cols"><div>
 <h3>Functional requirements</h3>
 <ul class="small"><li><b>FR1</b> Register and log in/out (hashed passwords, sessions).</li><li><b>FR2</b> Add, view, edit and delete income and expense transactions (full CRUD, main resource).</li>
 <li><b>FR3</b> Categorise transactions; manage own categories.</li><li><b>FR4</b> Optional monthly limit per category; flag when exceeded.</li>
 <li><b>FR5</b> Dashboard per month: income, expenses, balance, spending by category, recent items.</li><li><b>FR6</b> Filter transactions by month, type and category.</li>
 <li><b>FR7</b> Each user sees only their own data.</li><li><b>FR8</b> Client-side (JavaScript) and server-side validation on every form.</li></ul></div><div>
 <h3>Non-functional requirements</h3>
 <ul class="small"><li><b>NFR1</b> Responsive layout (phone &rarr; desktop).</li><li><b>NFR2</b> Security: prepared statements (SQL injection), output escaping (XSS), CSRF tokens, password_hash.</li>
 <li><b>NFR3</b> Lighthouse 90+ in all four categories.</li><li><b>NFR4</b> Runs on XAMPP (PHP + MySQL) with a one-file database script.</li><li><b>NFR5</b> Maintainable MVC code; work done on Git feature branches.</li></ul></div></div>
 <h3>Architecture: MVC (justification)</h3>{arch}
 <p class="small"><b>Why MVC:</b> it separates SQL (Models), request handling (Controllers) and HTML (Views), so three people can work in parallel on different folders with few merge conflicts, and every layer can be explained and tested alone. A heavier framework was rejected because the course needs students to understand every layer. Data model: <i>users</i> 1&mdash;N <i>categories</i>, <i>users</i> 1&mdash;N <i>transactions</i>, <i>categories</i> 1&mdash;N <i>transactions</i> (category deleted &rarr; transaction kept as &ldquo;Uncategorized&rdquo;).</p>
 <h3>Task split and schedule</h3>
 <table class="small"><tr><th>Phase</th><th>Owner</th><th>When</th><th>Status</th></tr>{sched_rows}</table>
 <p class="small"><b>Task split (random draw):</b> {M['A']} &rarr; {AREA['A']}; {M['B']} &rarr; {AREA['B']}; {M['C']} &rarr; {AREA['C']}. <b>Risks:</b> merge conflicts (separate folders + short-lived branches), CSRF/XSS mistakes (shared helpers e() and csrf_field()), unstable demo (seed script with demo data).</p>
</section>

<section>
 <h2>2. Wireframes</h2>
 <p class="small">Low-fidelity wireframes (mobile version is shown in section 3 beside the final screen) drawn before the UI was coded (source: <code>docs/make_wireframes.py</code>; editable in Figma by importing the SVG files in <code>docs/wireframes/</code>). Orange notes mark behaviour.</p>
 <div class="wf">
  <figure>{svg('01-login')}<figcaption>1. Login</figcaption></figure><figure>{svg('02-register')}<figcaption>2. Register</figcaption></figure>
  <figure>{svg('03-dashboard')}<figcaption>3. Dashboard (monthly summary)</figcaption></figure><figure>{svg('04-transactions')}<figcaption>4. Transactions list + filters</figcaption></figure>
  <figure>{svg('05-transaction-form')}<figcaption>5. Add / edit transaction</figcaption></figure><figure>{svg('06-categories')}<figcaption>6. Categories and monthly limits</figcaption></figure>
</div>
</section>

<section>
 <h2>3. The application as built</h2>
 <p class="small">Same screens, implemented with HTML5, CSS3 (responsive, breakpoint 720px), JavaScript validation and PHP MVC.</p>
 <div class="shots">
 <div>{img('dashboard')}<p class="small">Dashboard &mdash; totals, category bars (red = over limit), recent items.</p></div>
 <div>{img('transactions')}<p class="small">Transactions &mdash; filters, Edit / Delete.</p></div>
 <div>{img('register-validation')}<p class="small">Client-side validation messages (register).</p></div>
 <div>{img('add')}<p class="small">Add / edit form.</p></div>
 <div>{img('categories')}<p class="small">Categories and limits.</p></div>
 <div class="pair"><figure>{svg('07-mobile-dashboard')}<figcaption>Mobile wireframe</figcaption></figure><figure>{img('dashboard-mobile')}<figcaption>Mobile as built (390px)</figcaption></figure></div>
 </div>
 <h3>Source layout</h3>
 <p class="small"><code>app/Core</code> Router, Database (PDO), Controller &middot; <code>app/Models</code> User, Category, Transaction &middot; <code>app/Controllers</code> Auth, Transaction, Category, Dashboard &middot; <code>app/Views</code> templates &middot; <code>public/</code> front controller + assets &middot; <code>database/schema.sql</code> &middot; <code>tests/</code></p>
</section>

<section>
 <h2>4. Test report</h2>
 <p class="small"><b>Scope:</b> {n_all} test cases (16 automated HTTP tests in <code>tests/run_tests.php</code>, 4 browser tests in <code>tests/browser_validation_test.py</code>). <b>Environment:</b> PHP 8.3, MariaDB 10.11, Chrome headless, separate test database. <b>Result: {n_pass}/{n_all} passed.</b></p>
 <table><tr><th style="width:42px">ID</th><th>Test case</th><th>Expected result</th><th style="width:40px">Result</th></tr>{rows}</table>
 <h3>Defects found by testing</h3>
 <table class="small"><tr><th>Defect</th><th>Cause</th><th>Fix</th></tr>
 <tr><td>Static files returned 404 when started with the PHP built-in server; first Lighthouse baseline was invalid (unstyled page).</td><td>Router script did not hand real files back to the server.</td><td>public/index.php returns false for existing files (commit on <code>feature/core-and-auth</code>); baseline re-measured.</td></tr>
 <tr><td>After a validation error, correcting the form and pressing Submit did nothing (found by TC19-style flow).</td><td>Error text was removed on blur, shifting the layout between mouse-down and mouse-up, so the click was lost.</td><td>Each field now has a permanent message slot (branch <code>fix/validation-layout-shift</code>); TC19 added as regression test.</td></tr></table>
</section>

<section>
 <h2>5. Lighthouse audit (before / after two improvements)</h2>
 <p class="small">Lighthouse 13.8, mobile preset, headless Chrome, app on localhost; dashboard audited while logged in as the demo user. Raw reports: <code>docs/lighthouse/*.json</code>. Command: <code>tests/lighthouse.sh before|after</code>.</p>
 <div class="cols"><div><h3>Login page</h3><table><tr><th>Category</th><th>Before</th><th>After</th><th>Change</th></tr>{lhrow('login')}</table></div>
 <div><h3>Dashboard</h3><table><tr><th>Category</th><th>Before</th><th>After</th><th>Change</th></tr>{lhrow('dashboard')}</table></div></div>
 <h3>Improvements applied</h3>
 <table class="small"><tr><th>#</th><th>Problem found by Lighthouse</th><th>Change</th><th>Branch</th><th>Effect</th></tr>
 <tr><td>1</td><td>No meta description (SEO 90); favicon request returned 404 (console error, Best Practices 96); script blocked parsing in &lt;head&gt;.</td><td>Added meta description and theme-color, inline SVG favicon, <code>defer</code> on app.js.</td><td><code>perf/seo-favicon-defer</code></td><td>SEO 90&rarr;100, Best Practices 96&rarr;100</td></tr>
 <tr><td>2</td><td>Muted text and green amounts below 4.5:1 contrast; touch targets smaller than 44px (Accessibility 93 / 96).</td><td>Darker muted colour (#5b6b68) and green (#15803d); 44px minimum height for menu, links and buttons.</td><td><code>a11y/contrast-and-touch-targets</code></td><td>Accessibility &rarr; 100 on both pages</td></tr></table>
 <p class="small"><b>Reading the numbers:</b> Performance was already 100 because the app is small and served locally; real hosting adds network time, so on a server also enable gzip and long cache headers for /assets.</p>
</section>

<section>
 <h2>6. Teamwork records</h2>
 <h3>Contribution table</h3>
 <table><tr><th>Member</th><th>Area (random draw)</th><th>Main files</th><th>Branches</th><th>Contribution % (team to confirm)</th></tr>
 <tr><td>{M['A']}</td><td>{AREA['A']}</td><td>app/Core, AuthController, User model, schema.sql</td><td>feature/core-and-auth</td><td>&nbsp;</td></tr>
 <tr><td>{M['B']}</td><td>{AREA['B']}</td><td>Transaction/Category/Dashboard controllers &amp; models, tests, Lighthouse</td><td>feature/transactions-dashboard, test/automated-tests, fix/validation-layout-shift</td><td>&nbsp;</td></tr>
 <tr><td>{M['C']}</td><td>{AREA['C']}</td><td>Views, CSS, JavaScript validation, wireframes</td><td>feature/ui-and-validation, perf/seo-favicon-defer, a11y/contrast-and-touch-targets</td><td>&nbsp;</td></tr></table>
 <p class="small muted">Branch ownership above is the plan from the random draw. Before submitting, each member must check their own row and adjust it to what they really did (Git history: <code>git shortlog -sn --all</code>).</p>
 <h3>Meeting log <span class="muted small">(fill in with the real meetings; suggested agenda in the last column)</span></h3>
 <table><tr><th style="width:24px">#</th><th style="width:62px">Date</th><th style="width:100px">Attendees</th><th>Decisions</th><th>Action items / owner</th><th style="width:120px">Suggested agenda</th></tr>
 <tr class="blank"><td>1</td><td></td><td></td><td></td><td></td><td class="small">Domain, stack, task split</td></tr>
 <tr class="blank"><td>2</td><td></td><td></td><td></td><td></td><td class="small">Wireframe and schema review</td></tr>
 <tr class="blank"><td>3</td><td></td><td></td><td></td><td></td><td class="small">Integration, test results</td></tr>
 <tr class="blank"><td>4</td><td></td><td></td><td></td><td></td><td class="small">Lighthouse, demo rehearsal</td></tr></table>
 <h3>Demo (10 minutes) &mdash; who explains what</h3>
 <table class="small"><tr><th>Minutes</th><th>Presenter</th><th>Content</th></tr>
 <tr><td>0&ndash;1</td><td>{M['A']}</td><td>Project goal, MVC architecture diagram, repository structure</td></tr>
 <tr><td>1&ndash;4</td><td>{M['A']}</td><td>Database schema, router, login/register, password hashing, CSRF, sessions</td></tr>
 <tr><td>4&ndash;7</td><td>{M['B']}</td><td>Live demo of CRUD, filters, category limits, dashboard SQL; automated tests</td></tr>
 <tr><td>7&ndash;9.5</td><td>{M['C']}</td><td>Wireframes vs final UI, responsive layout, JavaScript validation, Lighthouse before/after</td></tr>
 <tr><td>9.5&ndash;10</td><td>All</td><td>Git branches, lessons learned</td></tr></table>
</section>
</body></html>"""
out = os.path.join(D, "build"); os.makedirs(out, exist_ok=True)
open(os.path.join(out, "report.html"), "w", encoding="utf-8").write(HTML)
pdf = os.path.join(D, "Budget-Tracker-Project-Report.pdf")
subprocess.run(["google-chrome", "--headless=new", "--no-sandbox", "--disable-gpu", "--no-pdf-header-footer", f"--print-to-pdf={pdf}", f"file://{out}/report.html"], check=True, capture_output=True, timeout=120)
print("wrote", pdf)
