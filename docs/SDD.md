# Software Design Document (SDD)
## UPSI Bowling Lane Booking System (`upsi-bowling-scm`)

- **Configuration Item ID:** `CI-DOC-002`
- **Version:** `v1.0.0`
- **Baseline:** `v1.0.0-des` (Design Baseline)
- **Prepared By:** System / Security Architect (`@taqimokhat`)

---

## 1. System Architecture Diagram
The application follows a classic three-tier web architecture using PHP 8.x on Apache/Laragon, Bootstrap 5 for presentation, and MySQL 8.0 via PDO for persistence.

```mermaid
flowchart LR
    Client["Client Browser (Bootstrap 5 + JS)"] -->|HTTP/HTTPS| Auth["Auth Layer (index.php, signup.php, logout.php)"]
    Client -->|HTTP/HTTPS| UserUI["User Module (user_dashboard.php)"]
    Client -->|HTTP/HTTPS| AdminUI["Admin Module (admin_dashboard.php, admin_lanes.php)"]
    Auth --> Config["Config & Session Layer (config.php + config/db_config.json)"]
    UserUI --> Config
    AdminUI --> Config
    Config -->|PDO Prepared Statements| DB[("MySQL Database: upsi_bowling")]
```

---

## 2. UML Use Case Diagram

```mermaid
flowchart LR
    User(["Regular User"])
    Admin(["System Administrator"])

    subgraph UPSI Bowling System
        UC1["UC-01: Register Account"]
        UC2["UC-02: Login / Logout"]
        UC3["UC-03: Search Active Lanes by Date"]
        UC4["UC-04: Book Hourly Bowling Slot"]
        UC5["UC-05: View My Bookings & Cancel"]
        UC6["UC-06: Approve / Reject Bookings"]
        UC7["UC-07: Manage Lanes (CRUD)"]
    end

    User --> UC1
    User --> UC2
    User --> UC3
    User --> UC4
    User --> UC5

    Admin --> UC2
    Admin --> UC6
    Admin --> UC7
```

---

## 3. Entity-Relationship Diagram (ERD)

```mermaid
erDiagram
    USERS {
        int id PK
        varchar full_name
        varchar email UK
        varchar password
        enum role "user | admin"
        timestamp created_at
    }

    LANES {
        int id PK
        varchar lane_name
        text description
        enum status "active | maintenance"
    }

    BOOKINGS {
        int id PK
        int user_id FK
        int lane_id FK
        date booking_date
        time start_time
        time end_time
        text description
        enum status "pending | approved | rejected"
        timestamp created_at
    }

    USERS ||--o{ BOOKINGS : "places"
    LANES ||--o{ BOOKINGS : "reserved_for"
```

---

## 4. Module & File Design Mapping
| Module | File(s) | Responsibilities |
| :--- | :--- | :--- |
| **Configuration & DB** | `config.php`, `config/db_config.json`, `database/schema.sql`, `setup_database.php` | Loads environment/JSON DB parameters, establishes PDO connection, starts PHP session, initializes schema and seed lanes. |
| **Authentication** | `index.php`, `signup.php`, `logout.php` | Validates user credentials (`password_verify`), creates user accounts (`password_hash`), sets session role (`user` or `admin`), destroys session on logout. |
| **User Booking Portal** | `user_dashboard.php` | Displays active lanes for a selected date, validates hourly slots and future timestamps, checks overlap (`? < end_time AND ? > start_time` excluding `rejected`), lists personal bookings, and allows cancellation. |
| **Admin Portal** | `admin_dashboard.php`, `admin_lanes.php` | Lists all bookings ordered by status/date, approves/rejects pending bookings, and performs full CRUD operations on `lanes`. |
| **Presentation** | `assets/css/style.css`, `assets/img/*` | Custom theme variables, glass auth cards, navbar styling, and brand assets. |
