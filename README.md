# UPSI Bowling Lane Booking System (`upsi-bowling-scm`)

A PHP 8.x + MySQL web application for bowling lane reservations and administration, managed under **DEQ3093 Software Configuration Management (SCM)** standards.

## SCM Team & Roles
| No. | GitHub Username | Assigned SCM Role | Key Responsibilities |
| :--- | :--- | :--- | :--- |
| 1 | `@adifikri04` | Project Manager (PM) | Schedule, resources, PM approvals, CSA coordination |
| 2 | `@ermaellyshia` | Configuration Manager | CI Register, baselines, branch protection, CSA report |
| 3 | `@meyarch` | Lead Developer | Check-out/check-in, branching, PRs, merge conflict resolution |
| 4 | `@nuranisizzeti` | QA Lead | Controlled Library (`staging`) testing, regression tests, CI/CD checks |
| 5 | `@taqimokhat` | System / Security Architect | Technical & security impact analysis as CCB member |

## Three-Tier System Library Architecture
- **Dynamic Library (`feature/*`, `hotfix/*`):** Active development branches for Change Requests.
- **Controlled Library (`staging`):** Integration and QA testing branch verified by GitHub Actions CI.
- **Static Library (`main` + Baseline Tags):** Protected release branch (`v1.0.0-req`, `v1.0.0-des`, `v1.0.0-prod`).

## Local Setup (Laragon / XAMPP)
1. Copy `.env.example` or create `config/db_config.local.json` with your local MySQL credentials.
2. Create the `upsi_bowling` database and import `database/schema.sql` (or visit `setup_database.php`).
3. Verify locally:
   ```bash
   php -l index.php
   php tests/smoke_test.php
   ```
