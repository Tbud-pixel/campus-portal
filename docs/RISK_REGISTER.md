# Risk Register — CampusHub
Likelihood (L) and Impact (I) scored 1–5; **Score = L × I**. Review every week at the team meeting.
| ID | Risk | L | I | Score | Mitigation | Owner | Status |
|---|---|---|---|---|---|---|---|
| R1 | A member is inactive or unavailable | 3 | 4 | 12 | Weekly check-in; split features so work can be reassigned; PM escalates to lecturer early | PM | Open |
| R2 | Merge conflicts / lost work in GitHub | 3 | 3 | 9 | Small branches, pull `main` often, pull-request reviews | Lead Dev | Open |
| R3 | Nobody commits from some accounts (grading risk) | 3 | 4 | 12 | Each member owns one feature and one issue; PM checks Insights → Contributors weekly | PM | Open |
| R4 | SMS API key invalid, no credit or no network | 4 | 3 | 12 | Default `log` provider; SMS failure never blocks purchase; demo with log page | Support Dev | Open |
| R5 | Payment gateway sandbox not ready | 3 | 3 | 9 | Use built-in sandbox stand-in; document gateway swap as future work | Lead Dev | Open |
| R6 | Security flaw (SQL injection, XSS, upload abuse) | 2 | 5 | 10 | Prepared statements, escaping, PDF-only uploads, security test cases TC-18/21/22/23 | Tester | Open |
| R7 | Scope creep | 4 | 3 | 12 | Freeze at 5 core features; extras go to "future work" list | PM | Open |
| R8 | Demo-day failure (laptop, DB, internet) | 3 | 5 | 15 | Rehearse twice; keep DB dump and a screen recording as backup; no internet needed | PM | Open |
| R9 | Documentation incomplete at Week 8 | 3 | 4 | 12 | Doc Lead updates docs each sprint, not at the end | Doc Lead | Open |
| R10 | Different PHP/MySQL setups cause "works on my machine" | 3 | 3 | 9 | Same XAMPP version, `config.local.php` per person, CI runs tests | Lead Dev | Open |
| R11 | Power cuts / lost laptop | 3 | 3 | 9 | Push to GitHub daily | Everyone | Open |
| R12 | Exam period reduces availability | 4 | 3 | 12 | Front-load development in Weeks 1–5 | PM | Open |
