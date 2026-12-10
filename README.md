# Budget Tracker

Personal budget and expense tracker — group project for *Web Application Development* (Option 2, Banking).
Users register, log in, record income and expenses, group them into categories, set optional monthly limits and see a monthly dashboard.

**Stack:** PHP 8 (own small MVC, PDO) · MySQL / MariaDB · HTML5 / CSS3 / JavaScript (no frameworks)
**Team:** Saif Salih Al Sahli (id202304091) · Mohammed Ateeq Al Ramali (id202304064)

## Features
- Register / log in / log out (password hashing, session regeneration, CSRF protection on every POST)
- Full CRUD on transactions (income / expense, amount, date, category, note) with filters by month, type and category
- Categories with optional monthly limits; dashboard bars turn red when a limit is exceeded
- Dashboard: income, expenses, balance, spending by category, recent transactions
- Responsive layout (mobile menu), JavaScript form validation + the same rules on the server
- Every user only sees their own data

## Setup (XAMPP / Windows or Mac)
1. Install [XAMPP](https://www.apachefriends.org/) (PHP 8.1+) and start **Apache** and **MySQL**.
2. Copy this folder to `htdocs/budget-tracker` (Mac: `/Applications/XAMPP/htdocs`).
3. Create the database: open <http://localhost/phpmyadmin> → **Import** → choose `database/schema.sql` → Go
   (or run `mysql -u root < database/schema.sql`).
4. Check `config/config.php`. Defaults are XAMPP's: user `root`, empty password, database `budget_tracker`.
   Different values can be set with the environment variables `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`.
5. Open <http://localhost/budget-tracker/> and create an account.
6. *(Optional, for the demo)* load sample data: `php database/seed.php` → log in as `demo@example.com` / `Demo1234`.

### Without XAMPP (PHP built-in server)
```bash
mysql -u root < database/schema.sql
php database/seed.php                       # optional demo data
php -S 127.0.0.1:8080 -t public public/index.php
# open http://127.0.0.1:8080
```
Requires PHP 8.1+ with the `pdo_mysql` extension.

## Architecture (MVC)
```
public/index.php        front controller (only web-accessible PHP file) + assets/css, assets/js
app/Core/               Router, Database (PDO singleton), base Controller
app/Controllers/        Auth, Dashboard, Transaction, Category   (request -> model -> view)
app/Models/             User, Category, Transaction              (all SQL, prepared statements)
app/Views/              layout.php + page templates              (all output escaped with e())
database/schema.sql     tables: users, categories, transactions
tests/                  run_tests.php (16 HTTP tests), browser_validation_test.py (4), lighthouse.sh
docs/                   report PDF, wireframes, Lighthouse reports, demo script
```

## Tests
```bash
# use a separate database for tests
mysql -u root -e "CREATE DATABASE budget_tracker_test CHARACTER SET utf8mb4"
sed 's/budget_tracker;/budget_tracker_test;/; s/CREATE DATABASE IF NOT EXISTS budget_tracker /-- /' database/schema.sql | mysql -u root budget_tracker_test
DB_NAME=budget_tracker_test php -S 127.0.0.1:8081 -t public public/index.php &
php tests/run_tests.php http://127.0.0.1:8081                       # 16 automated cases
pip install playwright && playwright install chromium               # browser tests (needs demo seed on :8080)
python3 tests/browser_validation_test.py http://127.0.0.1:8080
tests/lighthouse.sh before|after                                    # Lighthouse (needs Node + Chrome)
```

## Git workflow
`main` is always runnable. Work happens on short-lived branches (`feature/…`, `fix/…`, `perf/…`, `a11y/…`, `test/…`) that are merged into `main` through a pull request reviewed by another team member. See `docs/GIT_WORKFLOW.md`.

## Deliverables
`docs/Budget-Tracker-Project-Report.pdf` (plan, wireframes, test report, Lighthouse, team records) · `docs/Peer-Rating-Form.pdf` · this repository.
