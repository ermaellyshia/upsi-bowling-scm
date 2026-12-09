# QA Test Cases & Verification Plan
## UPSI Bowling Lane Booking System (`upsi-bowling-scm`)

- **Configuration Item ID:** `CI-TST-001`
- **Version:** `v1.0.0`
- **Baseline:** `v1.0.0-prod`
- **Maintained By:** QA Lead (`@nuranisizzeti`)

---

## Functional & Regression Test Suite

| Test ID | Mapped Req | Test Scenario | Input / Precondition | Expected Result | Status (v1.0.0-prod) |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **TC-001** | `FR-001` | Valid user registration | New full name, unique email, valid password on `signup.php` | User record inserted with `password_hash()` and redirected to `index.php?registered=1` | Pass |
| **TC-002** | `FR-001` | Duplicate email registration | Existing email submitted on `signup.php` | Registration blocked; displays `"Email already exists."` | Pass |
| **TC-003** | `FR-002` | Valid user login | Registered user email + matching password on `index.php` | `password_verify()` passes; session populated; redirected to `user_dashboard.php` | Pass |
| **TC-004** | `FR-002` | Invalid password login | Valid email + wrong password on `index.php` | Login rejected; displays `"Invalid email or password."` | Pass |
| **TC-005** | `FR-002` | Admin login & logout | Admin credentials on `index.php`, then click Logout (`logout.php`) | Redirected to `admin_dashboard.php`; logout destroys session and returns to `index.php` | Pass |
| **TC-006** | `FR-003` | Search active lanes by date | Select valid future date on `user_dashboard.php` | Displays all lanes with `status = 'active'` | Pass |
| **TC-007** | `FR-004` | Valid hourly lane booking | Future date, `14:00`–`16:00`, non-overlapping lane | Booking inserted with `status = 'pending'`; success alert displayed | Pass |
| **TC-008** | `FR-004` | Overlapping booking rejection | Same lane, date, and overlapping time window (`status != 'rejected'`) | Booking rejected; displays `"Slot unavailable! There is an overlapping booking."` | Pass |
| **TC-009** | `FR-004` | Invalid time range / non-hour slot | `start_time >= end_time` or minutes `!= '00'` | Booking rejected with validation error alert | Pass |
| **TC-010** | `FR-005` | Cancel own booking | Click Cancel on `pending` or `approved` booking in `My Bookings` | Row deleted from `bookings`; confirmation alert displayed | Pass |
| **TC-011** | `FR-006` | Admin approve/reject booking | Click Approve or Reject on `pending` booking in `admin_dashboard.php` | Booking `status` updated to `approved` or `rejected` | Pass |
| **TC-012** | `FR-007` | Admin lane CRUD | Create, edit, and delete lane in `admin_dashboard.php` / `admin_lanes.php` | `lanes` table reflects create, update, and delete operations | Pass |
| **TC-013** | `NFR-002` | Configuration & syntax validation | Run `php -l` on all PHP files and validate `config/db_config.json` | Zero PHP syntax errors; valid JSON structure | Pass |


## v1.1.0 Regression Test Cases (CR-001, CR-002, CR-003)

| Test ID | Related CR | Test Scenario | Steps to Execute | Expected Result | Status |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **TC-REG-01** | `CR-001` | Login with uppercase & whitespace email | Enter `  Student@UPSI.EDU.MY  ` with valid password in `index.php` | Email is normalized (`strtolower(trim())`) and user logs in successfully | Pass |
| **TC-REG-02** | `CR-001` | Signup email normalization | Register a new account with mixed-case/padded email in `signup.php` | Email is stored in lowercase without leading/trailing whitespace | Pass |
| **TC-REG-03** | `CR-002` | Printable QR Booking Pass display | Log in as user, go to My Bookings in `user_dashboard.php`, and click QR Pass button | Printable QR Booking Pass modal/view renders with booking details | Pass |
| **TC-REG-04** | `CR-003` | Database composite index verification | Inspect `database/schema.sql` and `setup_database.php` | Composite index `idx_bookings_lane_date_status (lane_id, booking_date, status)` exists | Pass |
