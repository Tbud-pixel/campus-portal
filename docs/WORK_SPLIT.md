# Work Split, Roles & GitHub Publishing Plan

The project is split into **5 modules**, one per member. Every member owns specific files (nobody edits another person's file), so merge conflicts are avoided. Each member also holds a **rotating role** from `TEAM_ROLES.md` (Project Manager, Lead Developer, Tester, Documentation Lead), which is separate from the module they own.

Replace Member A–E with real names. Each member must be able to explain and demo their own files.

## 1. Overview

| Member | Name | Module | Requirements | Branch | PR reviewed by |
|---|---|---|---|---|---|
| A | Tabiri Bright (Tbud-pixel) | Foundation & Authentication | FR-1, FR-2, FR-3 | `feature/foundation-auth` | Prince Baeta |
| B | Prince Baeta (Prince-Baeta) | Handouts & Payments | FR-4, FR-5, FR-5a, FR-7 | `feature/handouts-payments` | Bimbali Malachi |
| C | Bimbali Malachi (Malachi700) | SMS Service, Testing & CI | FR-6 | `feature/sms-testing-ci` | Tabiri Bright |
| D | Mawuli Kwame Agbo (MAWULI925) | Past Questions & Requirements Documents | FR-8 | `feature/past-questions-docs` | Akum Lydia |
| E | Akum Lydia (Odeneho233) | Lecturers & Admin Panel | FR-9, FR-10, FR-11, FR-12 | `feature/lecturers-admin` | Mawuli Kwame Agbo |


## 2. Merge order
1. **Member A** merges first (foundation: config, layout, login). Everything else needs it.
2. **Member C** merges next (SMS service and tests; `functions.php` loads `sms.php` automatically when present).
3. **Members B, D, E** merge in any order after A and C.
4. Everyone then runs the app from `main` and the Tester records the results.

## 3. One-time setup (done by the current Project Manager)
```
# create an empty repo "campus-portal" on GitHub, add all 5 members as collaborators
# Settings > Branches: protect main (require a pull request and 1 approval)
```
Each member then creates a GitHub Issue for their module (e.g. "Module B: Handouts & Payments") and puts it on the project board.

## 4. Member cards

### Member A: Foundation & Authentication
- **Name:** ________  **Rotating role:** see `TEAM_ROLES.md`
- **Timeline:** Week 1-2 (merges FIRST)
- **Requirements:** FR-1, FR-2, FR-3  ·  **Tests to run and record:** TC-01 to TC-07
- **Demo part:** Register, log in, log out, and show that pages are protected.
- **Branch:** `feature/foundation-auth`  ·  **Reviewer:** Member B
- **Definition of done:**
  - App opens at `localhost/campus-portal/` and shows the green/white layout
  - Register rejects bad phone numbers, short passwords and duplicate index numbers
  - Logged-out users are sent to login; first account becomes Admin
  - `config.local.php` is git-ignored and `config.sample.php` explains every setting
- **Files you own:**
  - `config.php`
  - `config.sample.php`
  - `init.php`
  - `header.php`
  - `functions.php`
  - `login.php`
  - `register.php`
  - `logout.php`
  - `index.php`
  - `db/campus_portal.sql`
  - `.gitignore`
  - `README.md`
  - `docs/TEAM_ROLES.md`
  - `docs/GITHUB_GUIDE.md`
  - `docs/WORK_SPLIT.md`
  - `docs/REFLECTION_TEMPLATE.md`
  - `uploads/.gitkeep`

**Your Git commands** (after Member A has merged, except Member A):
```
git clone <repo-url> campus-portal
cd campus-portal
git checkout -b feature/foundation-auth
# unzip member-A-files.zip INTO this folder (choose "replace" if asked)
git status
git add config.php
git commit -m "Add database config with local override"
git add config.sample.php
git commit -m "Add sample config"
git add init.php
git commit -m "Add session, login guard and output buffering"
git add header.php
git commit -m "Add green/white layout and navigation"
git add functions.php
git commit -m "Add helpers: escape, Ghana phone normaliser, DB helpers"
git add login.php
git commit -m "Add login page"
git add register.php
git commit -m "Add registration with validation"
git add logout.php
git commit -m "Add logout"
git add index.php
git commit -m "Add home page"
git add db/campus_portal.sql
git commit -m "Add database schema and sample data"
git add .gitignore
git commit -m "Ignore local config and uploads"
git add README.md
git commit -m "Add setup instructions"
git add docs/TEAM_ROLES.md
git commit -m "Add team roles"
git add docs/GITHUB_GUIDE.md
git commit -m "Add GitHub guide"
git add docs/WORK_SPLIT.md
git commit -m "Add work split"
git add docs/REFLECTION_TEMPLATE.md
git commit -m "Add reflection template"
git add uploads/.gitkeep
git commit -m "Add upload folders"
git push -u origin feature/foundation-auth
```
Then on GitHub: **Compare & pull request** → title "Module A: Foundation & Authentication" → write `Closes #<issue number>` → ask Member B to review. Merge when approved, then:
```
git checkout main
git pull
```

### Member B: Handouts & Payments
- **Name:** ________  **Rotating role:** see `TEAM_ROLES.md`
- **Timeline:** Week 3-4
- **Requirements:** FR-4, FR-5, FR-5a, FR-7  ·  **Tests to run and record:** TC-07b, TC-08, TC-09 to TC-10, TC-12, TC-13
- **Demo part:** Request a handout, show Pending with the index-number reference, Admin confirms, download unlocks.
- **Branch:** `feature/handouts-payments`  ·  **Reviewer:** Member C
- **Definition of done:**
  - Handouts list and search work; no Buy button when no PDF is uploaded
  - Buying creates a Pending request, never a Paid one
  - Admin can confirm or reject on the Payments page
  - Download works only for Paid purchases (direct file URL is blocked by `.htaccess`)
- **Files you own:**
  - `handouts.php`
  - `download.php`
  - `payments.php`
  - `uploads/handouts/.htaccess`
  - `uploads/handouts/.gitkeep`
  - `docs/UML.md`

**Your Git commands** (after Member A has merged, except Member A):
```
git clone <repo-url> campus-portal
cd campus-portal
git checkout -b feature/handouts-payments
# unzip member-B-files.zip INTO this folder (choose "replace" if asked)
git status
git add handouts.php
git commit -m "Add handout list, search and purchase request"
git add download.php
git commit -m "Add paid-only download"
git add payments.php
git commit -m "Add admin payment confirmation page"
git add docs/UML.md
git commit -m "Add UML diagrams"
git add uploads/handouts/.htaccess uploads/handouts/.gitkeep
git commit -m "Add upload folders"
git push -u origin feature/handouts-payments
```
Then on GitHub: **Compare & pull request** → title "Module B: Handouts & Payments" → write `Closes #<issue number>` → ask Member C to review. Merge when approved, then:
```
git checkout main
git pull
```

### Member C: SMS Service, Testing & CI
- **Name:** ________  **Rotating role:** see `TEAM_ROLES.md`
- **Timeline:** Week 3-4 (merge right after A)
- **Requirements:** FR-6  ·  **Tests to run and record:** AT-1 to AT-6, TC-11, TC-25, TC-25b
- **Demo part:** Show the SMS Log after a confirmed payment, run the automated tests, and show the green CI tick.
- **Branch:** `feature/sms-testing-ci`  ·  **Reviewer:** Member A
- **Definition of done:**
  - `php tests/run_tests.php` prints PASS for every test
  - GitHub Actions runs on every push and shows a green tick
  - SMS Log page lists messages; `sms_log` is created automatically if missing
  - TEST_PLAN results columns are filled with real results
- **Files you own:**
  - `sms.php`
  - `sms_log.php`
  - `tests/run_tests.php`
  - `.github/workflows/ci.yml`
  - `docs/TEST_PLAN.md`
  - `docs/CODE_REVIEW.md`

**Your Git commands** (after Member A has merged, except Member A):
```
git clone <repo-url> campus-portal
cd campus-portal
git checkout -b feature/sms-testing-ci
# unzip member-C-files.zip INTO this folder (choose "replace" if asked)
git status
git add sms.php
git commit -m "Add SMS service and receipt/instruction messages"
git add sms_log.php
git commit -m "Add admin SMS log page"
git add tests/run_tests.php
git commit -m "Add automated tests"
git add .github/workflows/ci.yml
git commit -m "Add CI: syntax check and tests"
git add docs/TEST_PLAN.md
git commit -m "Add test plan"
git add docs/CODE_REVIEW.md
git commit -m "Add code review log"
git push -u origin feature/sms-testing-ci
```
Then on GitHub: **Compare & pull request** → title "Module C: SMS Service, Testing & CI" → write `Closes #<issue number>` → ask Member A to review. Merge when approved, then:
```
git checkout main
git pull
```

### Member D: Past Questions & Requirements Documents
- **Name:** ________  **Rotating role:** see `TEAM_ROLES.md`
- **Timeline:** Week 3-4
- **Requirements:** FR-8  ·  **Tests to run and record:** TC-14, TC-15
- **Demo part:** Search a course, open a past question; present the problem and the requirements.
- **Branch:** `feature/past-questions-docs`  ·  **Reviewer:** Member E
- **Definition of done:**
  - Past questions search by course code or title and show "None found." when empty
  - Past question PDFs open from `uploads/pq/`
  - SRS, design document and demo script match what the system really does
- **Files you own:**
  - `past_questions.php`
  - `uploads/pq/.gitkeep`
  - `docs/SRS.md`
  - `docs/DESIGN.md`
  - `docs/DEMO_SCRIPT.md`

**Your Git commands** (after Member A has merged, except Member A):
```
git clone <repo-url> campus-portal
cd campus-portal
git checkout -b feature/past-questions-docs
# unzip member-D-files.zip INTO this folder (choose "replace" if asked)
git status
git add past_questions.php
git commit -m "Add past questions search"
git add docs/SRS.md
git commit -m "Add SRS"
git add docs/DESIGN.md
git commit -m "Add design document"
git add docs/DEMO_SCRIPT.md
git commit -m "Add demo script"
git add uploads/pq/.gitkeep
git commit -m "Add upload folders"
git push -u origin feature/past-questions-docs
```
Then on GitHub: **Compare & pull request** → title "Module D: Past Questions & Requirements Documents" → write `Closes #<issue number>` → ask Member E to review. Merge when approved, then:
```
git checkout main
git pull
```

### Member E: Lecturers & Admin Panel
- **Name:** ________  **Rotating role:** see `TEAM_ROLES.md`
- **Timeline:** Week 3-4
- **Requirements:** FR-9, FR-10, FR-11, FR-12  ·  **Tests to run and record:** TC-16 to TC-21
- **Demo part:** Lecturer status and phone, then Admin uploads a handout, adds a lecturer and shows sales.
- **Branch:** `feature/lecturers-admin`  ·  **Reviewer:** Member D
- **Definition of done:**
  - Lecturers page shows status, office, hours and a tap-to-call phone link
  - Admin can add courses, handouts, past questions and lecturers, and update status
  - Non-admins get 403 on `admin.php`; uploads accept PDF only
  - Risk register and sprint plans are updated every sprint
- **Files you own:**
  - `lecturers.php`
  - `admin.php`
  - `docs/RISK_REGISTER.md`
  - `docs/SPRINT_PLANS.md`

**Your Git commands** (after Member A has merged, except Member A):
```
git clone <repo-url> campus-portal
cd campus-portal
git checkout -b feature/lecturers-admin
# unzip member-E-files.zip INTO this folder (choose "replace" if asked)
git status
git add lecturers.php
git commit -m "Add lecturer directory"
git add admin.php
git commit -m "Add admin panel"
git add docs/RISK_REGISTER.md
git commit -m "Add risk register"
git add docs/SPRINT_PLANS.md
git commit -m "Add sprint plans"
git push -u origin feature/lecturers-admin
```
Then on GitHub: **Compare & pull request** → title "Module E: Lecturers & Admin Panel" → write `Closes #<issue number>` → ask Member D to review. Merge when approved, then:
```
git checkout main
git pull
```

## 5. Member A starts from an empty repo
Member A uses the commands in `GITHUB_GUIDE.md` (clone, branch, add the files above, push, open the PR). The other members clone after A has merged.

## 6. Keep contributing after the first merge (Weeks 3–8)
Commit history is graded per member, so keep committing real work on your own branches, for example:
- run your test cases and commit the filled-in results,
- fix bugs found by the Tester (`fix/...` branches),
- update your documents each sprint,
- add improvements from the sprint plan.

## 7. Rules
- Only edit your own files. If you find a problem in someone else's file, open an Issue and tag them.
- Never commit `config.local.php`, passwords or API keys.
- Short, present-tense commit messages; one logical change per commit.
- Pull `main` before starting new work.

## 8. Final integration (Week 7–8)
- [ ] All 5 PRs merged; CI shows a green tick
- [ ] Fresh clone runs: import `db/campus_portal.sql`, copy `config.sample.php` to `config.local.php`, register
- [ ] Tester has filled `TEST_PLAN.md`; Project Manager has updated risk register and sprint plans
- [ ] Project Manager tags the release: `git tag v1.0-submission` then `git push origin v1.0-submission`
- [ ] Repo link, slides and individual reflections submitted
