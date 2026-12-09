# Configuration Status Accounting (CSA) Report v1.1.0
## UPSI Bowling Lane Booking System (`upsi-bowling-scm`)

| Item | Details |
| :--- | :--- |
| **Report ID** | CI-SCM-001 |
| **Report Version** | v1.1.0 |
| **Prepared by** | `@ermaellyshia` (Configuration Manager) |
| **Reviewed by** | `@adifikri04` (Project Manager) |
| **Report Date** | 9 December 2026 |
| **Previous Baseline** | `v1.0.0-prod` (commit `4740115`) |
| **Current Release** | `v1.1.0` |
| **Repository** | https://github.com/ermaellyshia/upsi-bowling-scm |
| **CSA Board** | DEQ3093 CSA Change Log (GitHub Projects) |

---

## 1. Purpose
This report records the configuration status of the UPSI Bowling Lane Booking System between the frozen Product Baseline `v1.0.0-prod` and release `v1.1.0`. It lists the current version of every Configuration Item, the outcome of all four Change Requests raised after the product baseline, and the CI pipeline runs that verified each change. It also gives an end-to-end traceability matrix so the project manager, lecturer and future maintainers can follow each requirement through design, code, testing and change control.

---

## 2. Baseline Summary

| Baseline Tag | Type | Commit | Contents | Created by | Date |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `v1.0.0-req` | Requirement Baseline | `7a44f9c` | `docs/SRS.md`, `docs/CI_Register.md` | `@ermaellyshia` | 8 Dec 2026 |
| `v1.0.0-des` | Design Baseline | `37027ed` | `docs/SDD.md`, `database/schema.sql` | `@ermaellyshia` | 9 Dec 2026 |
| `v1.0.0-prod` | Product Baseline | `4740115` | Source code, config, tests, CI workflow, `RELEASE_NOTES.md` | `@ermaellyshia` | 9 Dec 2026 |
| `v1.1.0` | Release | Assigned on merge of `staging` → `main` | CR-001, CR-002, CR-003 merged; CR-004 deferred | `@ermaellyshia` | Upon release |

---

## 3. System Library Status

| Library | Branch / Tag | Protection | Status |
| :--- | :--- | :--- | :--- |
| Static | `main` + baseline tags | Ruleset "Protect Static Main Library": PR + 1 approval, `lint-and-verify` required, deletions restricted, force pushes blocked | Active |
| Controlled | `staging` | Changes only via reviewed Pull Requests | Active |
| Dynamic | `hotfix/cr-001-login-auth`, `feature/cr-002-booking-pass`, `feature/cr-003-query-index`, `qa/regression-v1.1.0`, `docs/csa-report-v1.1.0` | None (developer sandbox) | Merged into `staging` |

---

## 4. Configuration Item Status (v1.1.0)

| CI ID | CI Name | File Path | v1.0.0-prod | v1.1.0 | Changed by CR | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `CI-DOC-001` | Software Requirements Specification | `docs/SRS.md` | v1.0.0 | v1.0.0 | – (CR-004 deferred) | Baselined, unchanged |
| `CI-DOC-002` | Software Design Document | `docs/SDD.md` | v1.0.0 | v1.0.0 | – | Baselined, unchanged |
| `CI-DB-001` | MySQL Schema & Seed Script | `database/schema.sql`, `setup_database.php` | v1.0.0 | **v1.1.0** | CR-003 | Modified & verified |
| `CI-CFG-001` | Database Configuration & Loader | `config/db_config.json`, `config.php`, `.env.example` | v1.0.0 | v1.0.0 | – | Baselined, unchanged |
| `CI-CFG-002` | GitHub Actions CI/CD Workflow | `.github/workflows/ci.yml` | v1.0.0 | v1.0.0 | – | Baselined, unchanged |
| `CI-SRC-001` | Authentication & Login Controller | `index.php` | v1.0.0 | **v1.1.0** | CR-001 | Modified & verified |
| `CI-SRC-002` | User Registration & Logout Modules | `signup.php`, `logout.php` | v1.0.0 | **v1.1.0** | CR-001 | Modified & verified |
| `CI-SRC-003` | User Booking & Availability Dashboard | `user_dashboard.php` | v1.0.0 | **v1.1.0** | CR-002 | Modified & verified |
| `CI-SRC-004` | Admin Booking & Lane Management | `admin_dashboard.php`, `admin_lanes.php` | v1.0.0 | v1.0.0 | – | Baselined, unchanged |
| `CI-SRC-005` | Stylesheet & Static UI Assets | `assets/` | v1.0.0 | v1.0.0 | – | Baselined, unchanged |
| `CI-TST-001` | QA Test Cases & Verification Plan | `tests/test_cases.md` | v1.0.0 | **v1.1.0** | Regression (CR-001–003) | Modified & verified |
| `CI-TST-002` | Automated PHP & Schema Smoke Tests | `tests/smoke_test.php` | v1.0.0 | **v1.1.0** | Regression (CR-001–003) | Modified & verified |
| `CI-REL-001` | Release Notes | `RELEASE_NOTES.md` | v1.0.0 | **v1.1.0** | CR-001, CR-002, CR-003 | Modified (merge conflict resolved) |
| `CI-SCM-001` | CSA Report & Traceability Matrix | `docs/CSA_Report_v1.1.0.md` | – | **v1.1.0** | – | New |

In total, 14 CIs are tracked. 8 were modified or added in v1.1.0 and 6 remain unchanged.

---

## 5. Change Request Log (Full Lifecycle)

| CR | Title | Issue | Requester / Submitted by | Priority | Approval Path | Decision | Branch | PR | Final Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| CR-001 | Login auth bug rejecting valid users (email case/whitespace) | #1 | `@nuranisizzeti` | Critical | PM fast-track (`@adifikri04`) | Approved | `hotfix/cr-001-login-auth` | #5 | Closed |
| CR-002 | Printable QR Booking Pass in My Bookings | #2 | `@adifikri04` | Medium | CCB vote | Approved | `feature/cr-002-booking-pass` | #6 | Closed |
| CR-003 | Composite index on `bookings(lane_id, booking_date, status)` | #3 | `@taqimokhat` | High | CCB vote | Approved | `feature/cr-003-query-index` | #7 | Closed |
| CR-004 | Live FPX Online Payment Gateway | #4 | `@ermaellyshia` | Low / High-risk | CCB vote | Deferred | – | – | Decided (retained, not deleted) |

### 5.1 Lifecycle Dates

| CR | Submitted | Evaluated | Decided | Implemented | Verified | Closed |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| CR-001 | 9 Dec | 9 Dec | 9 Dec | 9 Dec | 9 Dec | Upon v1.1.0 release |
| CR-002 | 9 Dec | 9 Dec | 9 Dec | 9 Dec | 9 Dec | Upon v1.1.0 release |
| CR-003 | 9 Dec | 9 Dec | 9 Dec | 9 Dec | 9 Dec | Upon v1.1.0 release |
| CR-004 | 9 Dec | 9 Dec | 9 Dec | N/A | N/A | N/A (retained as Deferred) |

---

## 6. CR Summary Statistics

| Metric | Count |
| :--- | :--- |
| Total CRs submitted | 4 |
| Approved | 3 (75%) |
| Deferred / Rejected | 1 (25%) |
| Approved via PM fast-track | 1 (CR-001) |
| Approved via CCB vote | 2 (CR-002, CR-003) |
| Implemented & verified | 3 |
| Merge conflicts encountered | 1 (`RELEASE_NOTES.md`, PR #7) |
| Merge conflicts resolved | 1 |
| CIs affected by approved CRs | 6 (`CI-SRC-001`, `CI-SRC-002`, `CI-SRC-003`, `CI-DB-001`, `CI-REL-001`, plus test CIs in regression) |

---

## 7. End-to-End Traceability Matrix

> Test IDs are from `tests/test_cases.md` (`CI-TST-001`). `TC-REG-01` to `TC-REG-04` are the v1.1.0 regression test cases added for CR-001, CR-002 and CR-003 (all Pass).

| Requirement (`CI-DOC-001`) | Design (`CI-DOC-002`) | Code (CI) | Test (`CI-TST-001/002`) | CR | Status in v1.1.0 |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **FR-001** User Registration | UC-01 Register Account; `USERS` entity | `CI-SRC-002` `signup.php` | TC-001, TC-002, **TC-REG-02** | CR-001 | Modified (email normalised) & verified |
| **FR-002** Role-Based Authentication | UC-02 Login / Logout; Auth Layer | `CI-SRC-001` `index.php`, `CI-SRC-002` `logout.php` | TC-003, TC-004, TC-005, **TC-REG-01** | CR-001 | Modified (case/whitespace fix) & verified |
| **FR-003** Active Lane Discovery | UC-03 Search Active Lanes by Date; `LANES` entity | `CI-SRC-003` `user_dashboard.php` | TC-006 | – | Unchanged |
| **FR-004** Hourly Slot Validation & Overlap Prevention | UC-04 Book Hourly Bowling Slot; `BOOKINGS` entity | `CI-SRC-003` `user_dashboard.php`, `CI-DB-001` `schema.sql` | TC-007, TC-008, TC-009, **TC-REG-04** | CR-003 | Overlap query optimised by composite index & verified |
| **FR-005** My Bookings & Cancellation | UC-05 View My Bookings & Cancel; `BOOKINGS` entity | `CI-SRC-003` `user_dashboard.php` | TC-010, **TC-REG-03** | CR-002 | Enhanced (printable QR Booking Pass) & verified |
| **FR-006** Admin Booking Approval Workflow | UC-06 Approve / Reject Bookings; Admin Portal | `CI-SRC-004` `admin_dashboard.php` | TC-011 | – | Unchanged |
| **FR-007** Admin Lane CRUD Management | UC-07 Manage Lanes (CRUD); `LANES` entity | `CI-SRC-004` `admin_dashboard.php`, `admin_lanes.php` | TC-012 | – | Unchanged |
| **NFR-001** Security | Auth Layer; PDO prepared statements | `CI-SRC-001`, `CI-SRC-002`, `CI-CFG-001` | TC-002, TC-003, TC-004 | CR-001 | Maintained (`password_verify()` unchanged) |
| **NFR-002** Configuration & Maintainability | Config & Session Layer | `CI-CFG-001` `config/db_config.json`, `config.php` | TC-013 + `lint-and-verify` (JSON validation step) | – | Unchanged |
| **NFR-003** Reliability & Data Integrity | ERD foreign keys (`USERS`/`LANES` → `BOOKINGS`) | `CI-DB-001` `schema.sql` | `lint-and-verify` (MySQL schema import step) | – | Unchanged |
| **NFR-004** Usability & Responsiveness | Presentation module | `CI-SRC-005` `assets/css/style.css` | Manual UI review (no automated test case) | – | Unchanged |
| **NFR-005** Performance | `BOOKINGS` entity (`lane_id`, `booking_date`, `status`) | `CI-DB-001` `schema.sql`, `setup_database.php` | TC-008, **TC-REG-04** + MySQL import step | CR-003 | Satisfied by `idx_bookings_lane_date_status` |
| *(Proposed)* Online FPX payment | Not designed | Not implemented | – | CR-004 | Deferred; would require SRS revision |

7 of 7 functional requirements trace to design, code and at least one test case (TC-001 to TC-012). 4 of 5 non-functional requirements are verified by a test case or an automated CI step; NFR-004 (Usability) relies on manual UI review and is a recommended addition to the test suite.

### 7.1 v1.1.0 Regression Results

| Test ID | CR | Scenario | Result |
| :--- | :--- | :--- | :--- |
| TC-REG-01 | CR-001 | Login with uppercase & whitespace email | Pass |
| TC-REG-02 | CR-001 | Signup email normalisation | Pass |
| TC-REG-03 | CR-002 | Printable QR Booking Pass display | Pass |
| TC-REG-04 | CR-003 | Composite index verification | Pass |

All 13 baseline test cases (TC-001 to TC-013) were retained in the suite for regression, and all 4 new regression test cases passed. Approved CRs affected FR-001, FR-002, FR-004, FR-005, NFR-001 and NFR-005; the deferred CR-004 has no trace beyond the change request, as expected.

---

## 8. Pipeline Verification Evidence

| Run | Trigger | Branch / PR | Result | Notes |
| :--- | :--- | :--- | :--- | :--- |
| #1 | Push | `main` (`4740115`) | Pass | Initial `lint-and-verify` run for `v1.0.0-prod` |
| #2 | Push | `staging` (branch created) | Pass | Controlled Library verified on creation |
| #3, #4 | Pull Request / merge | PR #5 (CR-001) → `staging` | Pass | |
| #5, #6 | Pull Request / merge | PR #6 (CR-002) → `staging` | Pass | |
| #7, #8 | Pull Request / merge | PR #7 (CR-003) → `staging` | Pass | Includes MySQL 8.0 schema import with new index; merge conflict resolved before run #7 |
| #10, #11 | Pull Request / merge | PR #8 (regression) → `staging` | Pass | Updated test cases and smoke tests for CR-001–003 |
| Pending | Pull Request | `staging` → `main` | Pending | Release gate for `v1.1.0` (required by `main` ruleset) |

Screenshots of the Actions tab and the run logs are included in the PDF report.

---

## 9. Outstanding Items
- **CR-004 (Live FPX Payment Gateway)** is deferred and retained on the CSA board for future review. A future SRS revision is required before it can be reconsidered.
- The header of `tests/test_cases.md` should be updated from `v1.0.0` to `v1.1.0` to match the CI Register, since regression test cases TC-REG-01 to TC-REG-04 were added in this release.
- NFR-004 (Usability & Responsiveness) has no automated test case; adding one is recommended for the next release.

---

## 10. Approval

| Role | Name | Decision | Date |
| :--- | :--- | :--- | :--- |
| Configuration Manager | `@ermaellyshia` | Prepared | 9 December 2026 |
| Project Manager | `@adifikri04` | Approved via PR review | Upon PR approval |
