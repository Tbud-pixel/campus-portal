# Test Plan & Results — CampusHub
**Tester (current): ** Malachi  **Date: ** 7th December 2026 **Environment: ** XAMPP, PHP 8.x, MySQL, Chrome (phone + laptop)

## 1. Scope & approach
- **Unit (automated):** helper functions in `functions.php` via `php tests/run_tests.php`.
- **Functional (manual):** each requirement in the SRS is exercised through the browser.
- **Security checks:** SQL injection, XSS, access control, file upload.
- **Entry:** database imported, app opens on localhost. **Exit:** all High-priority cases Pass, no open critical defects.

## 2. Automated tests
| ID | What it checks | Expected |
|---|---|---|
| AT-1 | `normalize_gh_phone('0244123456')` | `233244123456` |
| AT-2 | `normalize_gh_phone('+233244123456')` | `233244123456` |
| AT-3 | `normalize_gh_phone('123')` | `null` |
| AT-4 | `receipt_text(...)` contains `GHS 10.00` | true |
| AT-5 | `e('<b>')` escapes HTML | `&lt;b&gt;` |
| AT-6 | `receipt_text` includes `Ref: <index>`; `pay_instructions` includes MoMo number | true |

**Result (paste real output of `php tests/run_tests.php`):**
```
Run on: 7 December 2026, PHP 8.x (XAMPP), command: php tests/run_tests.php
PASS phone 0244123456
PASS phone +233...
PASS phone invalid
PASS receipt text
PASS escape html
PASS receipt has index ref
PASS pay instructions
Result: 7 of 7 passed, 0 failed

```
CI run link: https://github.com/Tbud-pixel/campus-portal/actions (GitHub Actions)

## 3. Manual test cases
Fill **Actual** and **Status** (Pass/Fail) while testing.
| ID | Req | Steps | Expected | Actual | Status |
|---|---|---|---|---|---|
| TC-01 | FR-1 | Register with valid details | Account created, redirected to login | | |
| TC-02 | FR-2 | Register with phone `123` | "Invalid Ghana phone number" | | |
| TC-03 | FR-2 | Register same index number twice | "Index number already registered" | | |
| TC-04 | FR-1 | Register with password `abc` | "Password needs 6+ characters" | | |
| TC-05 | FR-3 | Login with correct details | Home page shown | | |
| TC-06 | FR-3 | Login with wrong password | Error message, no session | | |
| TC-07 | FR-3 | Open `handouts.php` while logged out | Redirected to login | | |
| TC-07b | FR-5 | View a handout with no PDF uploaded | Shows "Coming soon", no Buy button | | |
| TC-08 | FR-4 | Search handouts for `ICT231` | Only matching handouts listed | | |
| TC-09 | FR-5 | (Admin uploaded a PDF) Student clicks Buy | "Request received" with MoMo number and own index number as reference; row shows Pending, no Download | | |
| TC-09b | FR-5 | Student opens the handouts page again | Still Pending; no second request possible | | |
| TC-09c | FR-5a | Admin opens Payments and clicks Confirm paid | Moves to "Recently confirmed"; student now sees Download | | |
| TC-09d | FR-5a | Admin rejects another pending request | Request removed; student sees Buy again | | |
| TC-10 | FR-7 | Student opens `download.php?id=` while still Pending | 403 "Not available" | | |
| TC-11 | FR-6 | After TC-09 and TC-09c open SMS Log | Instruction SMS (with index number) and receipt "(Ref: index number)" listed | | |
| TC-12 | FR-7 | Open `download.php?id=` for an unpaid handout | 403 "Not available" | | |
| TC-13 | FR-7 | Download a paid handout (PDF uploaded) | PDF downloads | | |
| TC-14 | FR-8 | Search past questions by course | Matching rows, "Open" works | | |
| TC-15 | FR-8 | Search for nonsense text | "None found." | | |
| TC-16 | FR-9 | Open Lecturers page | Status, office, hours, phone shown; phone link dials | | |
| TC-17 | FR-10 | Admin adds course, handout (PDF), past question, lecturer | Each appears on its public page | | |
| TC-18 | FR-10 | Admin uploads a `.exe` file | File rejected (not stored) | | |
| TC-19 | FR-11 | Admin changes lecturer status to Away | Lecturers page shows Away | | |
| TC-20 | FR-12 | Admin opens dashboard after a sale | Sales count/amount correct | | |
| TC-21 | NFR | Student opens `admin.php` | 403 "Admins only" | | |
| TC-22 | NFR | Login with index `' OR 1=1 --` | Login fails (no SQL injection) | | |
| TC-23 | NFR | Register name `<script>alert(1)</script>` | Shown as text, no popup | | |
| TC-24 | NFR | Use site on a phone | Layout readable, no sideways scrolling | | |
| TC-25 | NFR | Set wrong SMS key (`arkesel`) and buy | Purchase still succeeds; SMS failure does not block | | |

## 4. Defect log
| ID | Found in | Description | Severity | Raised by | Status |
|---|---|---|---|---|---|
| D-01 | | | | | |
(Log each failure as a GitHub Issue labelled `bug` and link it here.)

## 5. Summary (fill at the end)
Total cases __ · Passed __ · Failed __ · Pass rate __% · Open defects __
