-- UPSI Bowling Lane Booking System - MySQL Schema
-- CI ID: CI-DB-001 | Version: v1.0.0 | Baseline: v1.0.0-des

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS lanes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    lane_name VARCHAR(50) NOT NULL,
    description TEXT,
    status ENUM('active', 'maintenance') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    lane_id INT NOT NULL,
    booking_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    description TEXT,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_bookings_lane_date_status (lane_id, booking_date, status),
    CONSTRAINT fk_bookings_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_bookings_lane FOREIGN KEY (lane_id) REFERENCES lanes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Initial seed data (idempotent when table is empty)
INSERT INTO lanes (lane_name, description)
SELECT * FROM (
    SELECT 'Lane 01' AS lane_name, 'Standard Bowling Lane' AS description
    UNION ALL SELECT 'Lane 02', 'Standard Bowling Lane'
    UNION ALL SELECT 'Lane 03', 'Standard Bowling Lane'
    UNION ALL SELECT 'Lane 04', 'Standard Bowling Lane'
    UNION ALL SELECT 'Lane 05', 'VIP Bowling Lane'
) AS seed_lanes
WHERE NOT EXISTS (SELECT 1 FROM lanes LIMIT 1);
