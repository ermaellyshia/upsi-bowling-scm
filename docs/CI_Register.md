# Configuration Item (CI) Register
## UPSI Bowling Lane Booking System (`upsi-bowling-scm`)

- **Configuration Manager:** `@ermaellyshia`
- **Naming Convention:** `CI-<TYPE>-<NNN>` where `<TYPE>` is `DOC`, `DB`, `CFG`, `SRC`, `TST`, `REL`, or `SCM`
- **Versioning Convention:** Semantic Versioning (`vMAJOR.MINOR.PATCH`) aligned to Baselines (`v1.0.0-req`, `v1.0.0-des`, `v1.0.0-prod`, `v1.1.0`)

| CI ID | CI Name | File Path | Category | Baseline | Current Version | Owner | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `CI-DOC-001` | Software Requirements Specification | `docs/SRS.md` | Requirement Document | `v1.0.0-req` | `v1.0.0` | `@adifikri04` (PM) | Baselined |
| `CI-DOC-002` | Software Design Document (Architecture, ERD, Use Case) | `docs/SDD.md` | Design Document | `v1.0.0-des` | `v1.0.0` | `@taqimokhat` (Architect) | Baselined |
| `CI-DB-001` | MySQL Schema & Seed Script | `database/schema.sql`, `setup_database.php` | Design / Database Script | `v1.0.0-des` | `v1.0.0` | `@taqimokhat` (Architect) | Baselined |
| `CI-CFG-001` | Database Configuration & Loader | `config/db_config.json`, `config.php`, `.env.example` | Configuration File (JSON/PHP) | `v1.0.0-prod` | `v1.0.0` | `@ermaellyshia` (CM) | Baselined |
| `CI-CFG-002` | GitHub Actions CI/CD Workflow | `.github/workflows/ci.yml` | Configuration File (YAML) | `v1.0.0-prod` | `v1.0.0` | `@nuranisizzeti` (QA Lead) | Baselined |
| `CI-SRC-001` | Authentication & Login Controller | `index.php` | Source Code (PHP) | `v1.0.0-prod` | `v1.0.0` | `@meyarch` (Lead Dev) | Baselined |
| `CI-SRC-002` | User Registration & Logout Modules | `signup.php`, `logout.php` | Source Code (PHP) | `v1.0.0-prod` | `v1.0.0` | `@meyarch` (Lead Dev) | Baselined |
| `CI-SRC-003` | User Booking & Availability Dashboard | `user_dashboard.php` | Source Code (PHP) | `v1.0.0-prod` | `v1.0.0` | `@meyarch` (Lead Dev) | Baselined |
| `CI-SRC-004` | Admin Booking & Lane Management | `admin_dashboard.php`, `admin_lanes.php` | Source Code (PHP) | `v1.0.0-prod` | `v1.0.0` | `@meyarch` (Lead Dev) | Baselined |
| `CI-SRC-005` | Stylesheet & Static UI Assets | `assets/css/style.css`, `assets/img/*` | Source Code (CSS/Assets) | `v1.0.0-prod` | `v1.0.0` | `@meyarch` (Lead Dev) | Baselined |
| `CI-TST-001` | QA Test Cases & Verification Plan | `tests/test_cases.md` | Test Document | `v1.0.0-prod` | `v1.0.0` | `@nuranisizzeti` (QA Lead) | Baselined |
| `CI-TST-002` | Automated PHP & Schema Smoke Tests | `tests/smoke_test.php` | Test Script | `v1.0.0-prod` | `v1.0.0` | `@nuranisizzeti` (QA Lead) | Baselined |
| `CI-REL-001` | Release Notes | `RELEASE_NOTES.md` | Release Document | `v1.0.0-prod` | `v1.0.0` | `@ermaellyshia` (CM) | Baselined |
| `CI-SCM-001` | CSA Report & Traceability Matrix | `docs/CSA_Report_v1.1.0.md` | SCM Report | `v1.1.0` | `Planned` | `@ermaellyshia` (CM) | Pending CRs |

---

## Three-Tier System Library Architecture
1. **Dynamic Library (`feature/*`, `hotfix/*`):** Developer sandbox branches for active CR implementation prior to review.
2. **Controlled Library (`staging`):** Integration and QA verification branch; protected by CI checks and peer review before promotion.
3. **Static Library (`main` + Baseline Tags):** Protected production archive (`v1.0.0-req`, `v1.0.0-des`, `v1.0.0-prod`, `v1.1.0`). Direct commits are prohibited after baseline freeze.
