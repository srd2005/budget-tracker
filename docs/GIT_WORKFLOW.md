# Git workflow (feature branches + reviewed pull requests)

## One-time: publish the repository
```bash
git remote add origin https://github.com/<your-account>/budget-tracker.git
git push -u origin main --all        # pushes main and every branch
```
On GitHub: **Settings → Branches → Add rule** for `main` → tick *Require a pull request before merging* and *Require approvals (1)*.
Add the other two members under **Settings → Collaborators**.

## Every change from now on
```bash
git checkout main && git pull
git checkout -b feature/<short-name>      # e.g. fix/readme-typo, feature/export-csv
# ...edit, test...
git add -A && git commit -m "feat: what changed and why"
git push -u origin feature/<short-name>
```
Open a **Pull Request** on GitHub → a *different* member reviews it (comments on lines, then **Approve**) → **Merge**.
The review comments are the evidence for the "reviewed pull requests" criterion, so make real ones (naming, validation, security).

## Branches already in this repository (all merged into main)
| Branch | Content |
|---|---|
| feature/core-and-auth | router, PDO layer, CSRF, register/login/logout |
| feature/ui-and-validation | layout, responsive CSS, JavaScript validation |
| feature/transactions-dashboard | transactions CRUD, categories + limits, dashboard |
| test/automated-tests | HTTP tests, Lighthouse runner, baseline results |
| perf/seo-favicon-defer | Lighthouse improvement #1 |
| a11y/contrast-and-touch-targets | Lighthouse improvement #2 |
| fix/validation-layout-shift | bug found while testing |

## Authorship
The commits in this repository were created with a shared identity ("Budget Tracker Team"). Each member should make their own next commits from their own account. Check who did what with `git shortlog -sn --all` and put the real numbers in the contribution table of the report.
