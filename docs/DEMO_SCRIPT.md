# 10-minute demo script (every member speaks)

Before: start MySQL + Apache, run `php database/seed.php` once, open http://localhost/budget-tracker/ and log out.

| Min | Presenter | Say / show |
|---|---|---|
| 0:00–1:00 | Mohammed Al Kashram | Goal of the app. Show the MVC diagram from the report and the folder layout (`app/Core`, `Controllers`, `Models`, `Views`). |
| 1:00–4:00 | Mohammed Al Kashram | Open `schema.sql` (3 tables, foreign keys). Show `Router.php` (pattern → controller). Register a new user: explain `password_hash`, prepared statements in `User.php`, CSRF token (`csrf_field()`), `session_regenerate_id`. Log out, log in as demo user. |
| 4:00–7:00 | Saif Salih Al Sahli | Dashboard numbers → how `Transaction::totals()` and `expensesByCategory()` compute them. Add a transaction, edit it, delete it (CRUD). Use filters. Set a category limit so a bar turns red. Run `php tests/run_tests.php` and show 16/16. |
| 7:00–9:30 | Mohammed Ateeq Al Ramali | Wireframe vs final screen. Resize the browser: responsive layout + mobile menu. Submit an empty form: JavaScript validation (`app.js`). Show Lighthouse before/after table and the two improvements. |
| 9:30–10:00 | All three | One lesson each; Git branches and pull requests. |

Likely questions: *Why MVC?* (separation, parallel work) · *How do you stop SQL injection?* (PDO prepared statements) · *XSS?* (`e()` on every output) · *Why validate twice?* (JS = convenience, PHP = security) · *What happens to transactions when a category is deleted?* (`ON DELETE SET NULL`).
