# 10-minute demo script (both members speak)

Before: start MySQL + Apache, run `php database/seed.php` once, open http://localhost/budget-tracker/ and log out.

| Min | Presenter | Say / show |
|---|---|---|
| 0:00–1:00 | Saif Salih Al Sahli | Goal of the app. Show the MVC diagram from the report and the folder layout (`app/Core`, `Controllers`, `Models`, `Views`). |
| 1:00–5:00 | Saif Salih Al Sahli | Open `schema.sql` (3 tables, foreign keys). Show `Router.php` (pattern → controller). Register a new user: `password_hash`, prepared statements in `User.php`, CSRF token, `session_regenerate_id`. Log in as the demo user. Dashboard numbers → `Transaction::totals()` and `expensesByCategory()`. Add, edit, delete a transaction; filters; set a category limit so a bar turns red. |
| 5:00–9:00 | Mohammed Ateeq Al Ramali | Wireframe (Figma) vs final screen. Resize the browser: responsive layout + mobile menu. Submit an empty form: JavaScript validation (`app.js`). Run `php tests/run_tests.php` (16/16) and mention the 4 browser tests. Show the Lighthouse before/after table and the two improvements. |
| 9:00–10:00 | Both | One lesson each; Git branches and pull requests. |

Likely questions: *Why MVC?* (separation, parallel work) · *How do you stop SQL injection?* (PDO prepared statements) · *XSS?* (`e()` on every output) · *Why validate twice?* (JS = convenience, PHP = security) · *What happens to transactions when a category is deleted?* (`ON DELETE SET NULL`).
