# GitHub Workflow Guide
**Note:** GitHub stores and shares the code. It cannot run PHP/MySQL (GitHub Pages is static only). For the live demo, run on XAMPP, or use a free PHP host such as InfinityFree.

## One-time setup (Project Manager)
1. Create a GitHub account (everyone), then a new **private/public repo** `campus-portal` with a README.
2. Settings → Collaborators → add every teammate by username.
3. Settings → Branches → protect `main`: require a pull request and 1 approval.
4. Upload the project: on your computer `git init`, `git add .`, `git commit -m "Initial commit"`, `git branch -M main`, `git remote add origin <repo-url>`, `git push -u origin main`.
5. Create a **Project board** (Projects → Board) with columns To do / In progress / Review / Done, and add Issues for each feature.

## Every member (first time)
```
git clone <repo-url>
cd campus-portal
git config user.name "Your Name"
git config user.email "your-github-email"
```
Copy settings to a local `config.local.php` (never committed) and import `db/campus_portal.sql`.

## Daily workflow
```
git checkout main && git pull
git checkout -b feature/past-questions
# ...work...
git add .
git commit -m "Add past questions search"
git push -u origin feature/past-questions
```
Then open a **Pull Request** on GitHub, link its Issue (`Closes #5`), and ask the Lead Developer (and one other member) to review. Merge after approval, then `git pull` on `main`.

## Rules
- Branch names: `feature/...`, `fix/...`, `docs/...`.
- Commit messages: short, present tense ("Fix phone validation").
- Never commit passwords, API keys or `config.local.php`.
- Commit often. Each member's commit history is graded, so everyone must push their own work from their own account.
- Resolve merge conflicts by pulling `main` into your branch first.

## Automated checks
`.github/workflows/ci.yml` runs a PHP syntax check and `tests/run_tests.php` on every push and pull request; the Tester watches the Actions tab.

## Week 8 submission checklist
- [ ] Repo link with commits from every member
- [ ] `docs/` folder: SRS, UML, design, test plan + results, risk register, sprint plans
- [ ] CI passing (green tick)
- [ ] 10-minute demo and slides
- [ ] Individual one-page reflections

See `WORK_SPLIT.md` for each member's branch, files and exact commands.
