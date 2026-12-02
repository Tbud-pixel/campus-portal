# Code Review Log
Static review (PHP not run in the review environment). Re-test each fix with the matching test case.
| # | Bug found | Impact | Fix | Test |
|---|---|---|---|---|
| 1 | `header.php` printed HTML before `header('Location')` in login/register | Login and register redirects fail ("headers already sent") | New `init.php` with `ob_start()`; `header.php` now includes it | TC-01, TC-05 |
| 2 | `download.php` included the HTML layout before sending the PDF | Corrupted download | Uses `init.php` and clears the buffer before sending | TC-13 |
| 3 | Uploads served directly by URL | Anyone with the link could skip payment | Handouts stored in `uploads/handouts/` (denied by `.htaccess`, served only by `download.php`); past questions in `uploads/pq/` | TC-12 |
| 4 | A handout without a PDF could be bought | Student pays, gets nothing | Shows "Coming soon"; purchase blocked | TC-07b |
| 5 | Session id not renewed on login | Session fixation | `session_regenerate_id(true)` | TC-05 |
| 6 | `curl` missing or slow network in Arkesel mode | Fatal error or hanging purchase | `function_exists` guard + 8 s timeout | TC-25 |
| 7 | Invalid status / year values reached MySQL | Fatal DB error in PHP 8.1+ | Status whitelist; year min/max | TC-19 |
| 8 | README referenced a missing `config.sample.php` | Setup confusion | File added | Setup |
| 9 | `sms_log` table missing or unreadable broke the purchase; no page to view the log | Fatal error after paying; receipts unverifiable | `ensure_sms_table()` self-heals; logging errors are caught; new Admin **SMS Log** page | TC-11, TC-25b |
| 10 | Import and connection depended on `utf8mb4` | Import errors on some XAMPP/MySQL versions | No charset in `CREATE DATABASE`; `config.php` falls back to `utf8` | Setup |
## Known limitations (future work)
No CSRF tokens; uploads checked by extension only (not file contents); payment is a sandbox; `.htaccess` needs Apache (XAMPP default).
