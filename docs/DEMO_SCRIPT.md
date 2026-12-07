# 10-Minute Demo & Presentation Plan
| Time | Slide / Action | Speaker |
|---|---|---|
| 0:00–0:45 | **Title + team** and roles | PM |
| 0:45–1:45 | **Problem**: queues for handouts, scattered past questions, unreachable lecturers | PM |
| 1:45–2:45 | **Solution & features** (5 core features) | Doc Lead |
| 2:45–3:45 | **Design**: architecture, ER and sequence diagram | Lead Dev |
| 3:45–7:15 | **Live demo** (below) | Lead Dev + Support Dev |
| 7:15–8:15 | **Testing**: test results, CI green tick, defects found/fixed | Tester |
| 8:15–9:00 | **Process**: sprints, risk register, GitHub contributions graph | PM |
| 9:00–10:00 | **Lessons, limits, future work** (real MoMo, lecturer logins) | All |

## Live demo order (3.5 min)
1. Register a student → login.
2. Search handouts → Request (shows MoMo number + index-number reference) → Admin Payments: Confirm → SMS Log receipt → Download PDF.
3. Past questions: search a course, open a PDF.
4. Lecturers: show status and tap phone.
5. Admin: change lecturer status, upload a handout, show sales.

## Backup plan
Screen recording of the full flow; DB dump ready; run locally (no internet needed); SMS provider set to `log`.
