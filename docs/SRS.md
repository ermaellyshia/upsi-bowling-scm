# Software Requirements Specification (SRS)
## UPSI Bowling Lane Booking System (`upsi-bowling-scm`)

- **Configuration Item ID:** `CI-DOC-001`
- **Version:** `v1.0.0`
- **Baseline:** `v1.0.0-req` (Requirement Baseline)
- **Course:** DEQ3093 Software Configuration Management
- **Prepared By:** Project Manager (`adifikri04`) & SCM Team

---

## 1. Introduction
### 1.1 Purpose
The UPSI Bowling Lane Booking System is a PHP and MySQL web application designed to digitize lane reservations, availability lookup, and administrative booking approvals for UPSI Sports Bowl users and administrators.

### 1.2 Scope
The system provides:
- Student/User registration and role-based login authentication.
- Date-based bowling lane availability viewing and hourly slot booking with conflict detection.
- Personal booking history tracking and self-cancellation for pending/approved bookings.
- Administrative panel for approving/rejecting bookings and managing lane records (CRUD).

---

## 2. User Requirements
| User Role | Description | Key Capabilities |
| :--- | :--- | :--- |
| **Regular User (Student/Staff)** | Registered customer booking lanes | Register account, log in, search active lanes by date, submit hourly bookings, view booking status, cancel bookings, log out |
| **System Administrator** | Facility staff managing operations | Log in to Admin Panel, approve or reject pending bookings, add/edit/delete bowling lanes, log out |

---

## 3. Functional Requirements
| Req ID | Requirement Title | Description | Mapped Source File |
| :--- | :--- | :--- | :--- |
| **FR-001** | User Registration | Users shall be able to register with full name, unique email address, and password hashed via `password_hash()`. | `signup.php` |
| **FR-002** | Role-Based Authentication | Users and administrators shall authenticate via email and password (`password_verify()` for DB users; session-based routing to user or admin dashboard). | `index.php`, `logout.php` |
| **FR-003** | Active Lane Discovery | Authenticated users shall be able to select a target date (`>= current date`) and view all `active` bowling lanes. | `user_dashboard.php` |
| **FR-004** | Hourly Slot Validation & Overlap Prevention | Bookings shall enforce full-hour slots (`:00`), `start_time < end_time` (supporting midnight `00:00` as `24:00:00`), future-only slots, and reject overlapping non-rejected bookings for the same lane and date. | `user_dashboard.php` |
| **FR-005** | My Bookings & Cancellation | Users shall view their booking timeline ordered by date/time descending and cancel their own `pending` or `approved` bookings. | `user_dashboard.php` |
| **FR-006** | Admin Booking Approval Workflow | Administrators shall view all user bookings and approve or reject `pending` bookings. | `admin_dashboard.php` |
| **FR-007** | Admin Lane CRUD Management | Administrators shall create, view, edit, and delete bowling lanes. | `admin_dashboard.php`, `admin_lanes.php` |

---

## 4. Non-Functional Requirements
| Req ID | Category | Specification |
| :--- | :--- | :--- |
| **NFR-001** | Security | Passwords in MySQL shall be stored using PHP `password_hash(..., PASSWORD_DEFAULT)` and verified with `password_verify()`. Database queries shall use PDO prepared statements to prevent SQL injection, and output shall use `htmlspecialchars()` to mitigate XSS. |
| **NFR-002** | Configuration & Maintainability | Database connection settings shall be externalized from source logic via environment variables or JSON config (`config/db_config.json`) without committing live production secrets. |
| **NFR-003** | Reliability & Data Integrity | Relational integrity between `users`, `lanes`, and `bookings` shall be enforced with MySQL foreign keys (`ON DELETE CASCADE`). |
| **NFR-004** | Usability & Responsiveness | The web UI shall use Bootstrap 5 and custom CSS (`assets/css/style.css`) for responsive desktop and mobile rendering. |
| **NFR-005** | Performance | Availability and overlap checks on `bookings` by `lane_id`, `booking_date`, and `status` shall execute promptly under concurrent booking requests. |

---

## 5. SCM Team & Approval Sign-off
| Role | GitHub Username | Baseline Sign-off |
| :--- | :--- | :--- |
| Project Manager (PM) | `@adifikri04` | Approved (`v1.0.0-req`) |
| Configuration Manager | `@ermaellyshia` | Baselined (`v1.0.0-req`) |
| Lead Developer | `@meyarch` | Reviewed |
| QA Lead | `@nuranisizzeti` | Reviewed |
| System / Security Architect | `@taqimokhat` | Reviewed |
