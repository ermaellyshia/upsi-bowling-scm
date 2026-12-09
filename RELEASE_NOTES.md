# Release Notes — UPSI Bowling Lane Booking System

## `v1.0.0-prod` (Product Baseline) — 2026-12-08
### Included Baselines
- `v1.0.0-req`: Approved Software Requirements Specification (`docs/SRS.md`) and CI Register (`docs/CI_Register.md`).
- `v1.0.0-des`: Approved Software Design Document (`docs/SDD.md`) and MySQL schema (`database/schema.sql`).
- `v1.0.0-prod`: Frozen production source code, configuration templates, QA test plan (`tests/test_cases.md`), automated smoke tests (`tests/smoke_test.php`), and GitHub Actions CI workflow (`.github/workflows/ci.yml`).

### Core Features in `v1.0.0-prod`
- User registration (`signup.php`) and role-based authentication (`index.php`, `logout.php`).
- Active lane search, hourly slot booking with overlap validation, and booking cancellation (`user_dashboard.php`).
- Admin booking approval/rejection (`admin_dashboard.php`) and lane CRUD management (`admin_lanes.php`).
- Externalized database configuration via `config/db_config.json` and environment variables (`config.php`).

---

## `v1.1.0` (Planned Post-Baseline Change Releases)
- `CR-001`: Normalize email input during signup and login; match stored emails case-insensitively.
- `CR-002`: Add a printable QR Booking Pass to the My Bookings timeline.
- `CR-003`: Added a composite index on `bookings(lane_id, booking_date, status)` to support booking searches.
- Pending execution of Change Request `CR-004` via Controlled (`staging`) and Static (`main`) release promotion.
