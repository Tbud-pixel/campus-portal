# Design Document — CampusHub
## Architecture
Simple 3-tier, no framework: **Browser → PHP pages (one per feature) → MySQL**, plus an external SMS API.
| Layer | Files |
|---|---|
| Presentation | `header.php` (nav + green/white CSS), `index.php`, `handouts.php`, `past_questions.php`, `lecturers.php`, `admin.php`, `login.php`, `register.php` |
| Logic | `functions.php` (phone normaliser, DB helpers), `sms.php` (SMS service, receipts), `download.php` (access check) |
| Data | `config.php`, `db/campus_portal.sql` |
| Tests | `tests/run_tests.php` |
## Key design decisions
- **Shared header** loads config, session and the login guard, so every page is protected by default.
- **Prepared statements** in `db_all/db_one/db_run` prevent SQL injection.
- **SMS provider switch** (`log` vs `arkesel`) lets us demo and test without spending credits.
- **Files in `uploads/`** are served via `download.php` for paid handouts (access checked in the database).
## UI
Green `#1b7a3d` primary, white background, light-green `#e8f5ec` cards. Responsive single column on phones.
## Known limitations / future work
Real MoMo gateway, lecturer self-service login, email/OTP verification, protect `uploads/` from direct URL access for paid handouts.
