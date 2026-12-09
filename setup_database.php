<?php
require 'config.php';

try {
    // 1. Users Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        full_name VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        role ENUM('user', 'admin') DEFAULT 'user',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    echo "Table 'users' checked/created.<br>";

    // 2. Lanes Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS lanes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        lane_name VARCHAR(50) NOT NULL,
        description TEXT,
        status ENUM('active', 'maintenance') DEFAULT 'active'
    )");
    echo "Table 'lanes' checked/created.<br>";

    // 3. Bookings Table (Updated for Time Range)
    $pdo->exec("CREATE TABLE IF NOT EXISTS bookings (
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
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (lane_id) REFERENCES lanes(id) ON DELETE CASCADE
    )");
    echo "Table 'bookings' checked/created.<br>";

    // 4. Seed Lanes (Optional: Only if empty)
    $stmt = $pdo->query("SELECT COUNT(*) FROM lanes");
    if ($stmt->fetchColumn() == 0) {
        $pdo->exec("INSERT INTO lanes (lane_name, description) VALUES 
            ('Lane 01', 'Standard Bowling Lane'),
            ('Lane 02', 'Standard Bowling Lane'),
            ('Lane 03', 'Standard Bowling Lane'),
            ('Lane 04', 'Standard Bowling Lane'),
            ('Lane 05', 'VIP Bowling Lane')
        ");
        echo "Seeded 5 initial lanes.<br>";
    }

    echo "<h3>Database successfully initialized!</h3>";
    echo "<a href='index.php'>Go to Home</a>";

} catch (PDOException $e) {
    die("Setup failed: " . $e->getMessage());
}
?>
