# Software Requirements Specification — CampusHub
**Version 1.0 · Group __ · [Course code] · [School]**

## 1. Introduction
**Purpose.** CampusHub is a web portal that lets students buy course handouts, find past exam questions, and check lecturer availability and phone numbers.
**Problem.** Students queue for printed handouts, hunt for past questions in WhatsApp groups, and cannot tell whether a lecturer is in their office.
**Scope.** Student registration/login, handout shop with payment and SMS receipt, past-question library, lecturer directory with live status, and an admin panel. Out of scope: real money settlement, mobile app, printed-handout delivery.

## 2. Users
| User | Description |
|---|---|
| Student | Registers with index number and phone; buys, downloads, searches. |
| Admin | Uploads content, manages lecturers, views sales. First registered account. |

## 3. Functional requirements
| ID | Requirement | Priority |
|---|---|---|
| FR-1 | A student shall register with name, index number, Ghana phone number and password (min 6 chars). | High |
| FR-2 | The system shall reject duplicate index numbers and invalid phone numbers. | High |
| FR-3 | Users shall log in and out; pages shall be inaccessible without login. | High |
| FR-4 | A student shall search handouts by title or course code. | High |
| FR-5 | A student shall request a handout; it stays Pending and the student is told the MoMo number and to use their index number as the payment reference. | High |
| FR-5a | Admin shall list pending payments and confirm (marks Paid) or reject (cancels) each one. | High |
| FR-6 | The system shall send an SMS with payment instructions on request, and an SMS receipt (with the index-number reference) when payment is confirmed; and record it in the SMS log, which Admin can view. | High |
| FR-7 | Only a student who has paid may download that handout. | High |
| FR-8 | A student shall search past questions by course and open the PDF. | High |
| FR-9 | A student shall view lecturers with status (Available / In class / Away), office, hours and phone. | High |
| FR-10 | Admin shall add courses, handouts, past questions (PDF upload) and lecturers. | High |
| FR-11 | Admin shall update a lecturer's status. | Medium |
| FR-12 | Admin shall see total sales count and amount. | Medium |

## 4. Non-functional requirements
- **Security:** passwords hashed (bcrypt); all SQL uses prepared statements; output escaped; uploads restricted to PDF; admin pages role-checked.
- **Usability:** works on a phone screen; green/white theme; max 3 taps to any feature.
- **Performance:** pages load in under 3 s on campus Wi-Fi with 200 records.
- **Reliability:** failed SMS must not block a purchase (message is logged).
- **Portability:** runs on XAMPP/WAMP (PHP 8+, MySQL 5.7+).

## 5. External interfaces
- **SMS API (Arkesel):** HTTPS POST with API key; used for payment receipts. Provider `log` used for demos/tests.
- **Payment (sandbox):** simulated charge in `handouts.php`; replaceable by Paystack/Hubtel test mode.

## 6. Use cases (summary)
| ID | Use case | Actor | Main flow |
|---|---|---|---|
| UC-1 | Register | Student | Fill form → validate → account created |
| UC-2 | Buy handout | Student | Search → Buy → pay → SMS receipt → download unlocked |
| UC-3 | View past questions | Student | Search course → open PDF |
| UC-4 | Find lecturer | Student | Search name → see status/phone |
| UC-5 | Manage content | Admin | Add course/handout/PQ/lecturer; update status |

## 7. Assumptions & constraints
Students own a Ghana mobile number; handouts are PDFs; hosted locally or on a free PHP host; no framework (plain PHP + MySQL).
