<?php
/**
 * Automated Smoke Test Suite for UPSI Bowling System
 * CI ID: CI-TST-002 | Version: v1.1.0
 */

// ... existing code ...
        $laneCount = (int)$pdo->query('SELECT COUNT(*) FROM lanes')->fetchColumn();
        assertTrue($laneCount >= 5, "Seeded lanes count >= 5 (actual: {$laneCount})");

        // CR-003: Verify composite index exists in live MySQL bookings table
        $indexes = $pdo->query("SHOW INDEX FROM bookings WHERE Key_name = 'idx_bookings_lane_date_status'")->fetchAll(PDO::FETCH_ASSOC);
        assertTrue(count($indexes) > 0, 'CR-003: Composite index idx_bookings_lane_date_status exists in MySQL bookings table');
    } catch (Throwable $e) {
        assertTrue(false, 'MySQL connection/schema verification failed: ' . $e->getMessage());
    }
} else {
    echo "[SKIP] Live MySQL check skipped (DB_HOST/DB_NAME/DB_USER not set in local CLI).\n";
}

// 6. v1.1.0 Regression Checks (CR-001, CR-002, CR-003)
$indexCode = file_get_contents($rootDir . '/index.php');
$signupCode = file_get_contents($rootDir . '/signup.php');
$dashboardCode = file_get_contents($rootDir . '/user_dashboard.php');
$schemaCode = file_get_contents($rootDir . '/database/schema.sql');

assertTrue(
    strpos($indexCode, 'strtolower') !== false && strpos($indexCode, 'trim') !== false,
    'CR-001: index.php normalizes email case and whitespace'
);
assertTrue(
    strpos($signupCode, 'strtolower') !== false && strpos($signupCode, 'trim') !== false,
    'CR-001: signup.php normalizes email case and whitespace'
);
assertTrue(
    stripos($dashboardCode, 'qr') !== false,
    'CR-002: user_dashboard.php includes QR Booking Pass feature'
);
assertTrue(
    strpos($schemaCode, 'idx_bookings_lane_date_status') !== false,
    'CR-003: database/schema.sql defines composite index idx_bookings_lane_date_status'
);

if ($failures > 0) {
    fwrite(STDERR, "\nSmoke test suite finished with {$failures} failure(s).\n");
    exit(1);
}

echo "\nAll executed smoke tests passed!\n";
exit(0);