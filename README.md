# CampusHub — Handouts, Past Questions & Lecturer Finder
PHP + MySQL, green/white UI. Setup: import `db/campus_portal.sql`, copy settings to `config.local.php` if needed, put folder in `htdocs`, open `/campus-portal/`. First registered account becomes Admin. Run tests: `php tests/run_tests.php`.
Docs are in `docs/` (SRS, UML, design, roles, GitHub guide).
SMS: default `sms=log` (saved to sms_log); set `sms=arkesel` + `sms_key` for real texts. Payment is a sandbox stand-in (see handouts.php) — swap for Paystack/Hubtel test mode.
