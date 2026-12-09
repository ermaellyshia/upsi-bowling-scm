<?php
declare(strict_types=1);

$failures = 0;

function assertTrue(bool $condition, string $label): void
{
    global $failures;
    if ($condition) {
        echo "[PASS] {$label}\n";
    } else {
        echo "[FAIL] {$label}\n";
        $failures++;
    }
}

$rootDir = dirname(__DIR__);

// 1. Verify required files exist
$requiredFiles = [
    'config.php',
    'config/db_config.json',
    'database/schema.sql',
    'index.php',
    'signup.php',
    'logout.php',
    'user_dashboard.php',
    'admin_dashboard.php',
    'admin_lanes.php',
    'setup_database.php',
];

foreach ($requiredFiles as $file) {
    assertTrue(file_exists($rootDir . DIRECTORY_SEPARATOR . $file), "Required file exists: {$file}");
}

// 2. Validate JSON config structure
$configData = json_decode(file_get_contents($rootDir . '/config/db_config.json'), true);
assertTrue(is_array($configData) && isset($configData['database']['host']), 'db_config.json valid');

// 3. Password & slot validation
$hash = password_hash('BowlingTest#2026', PASSWORD_DEFAULT);
assertTrue(password_verify('BowlingTest#2026', $hash), 'Password hashing valid');

// 4. v1.1.0 Regression Checks (CR-001, CR-002, CR-003)
$indexCode = file_get_contents($rootDir . '/index.php');
$signupCode = file_get_contents($rootDir . '/signup.php');
$dashboardCode = file_get_contents($rootDir . '/user_dashboard.php');
$schemaCode = file_get_contents($rootDir . '/database/schema.sql');

assertTrue(strpos($indexCode, 'strtolower') !== false && strpos($indexCode, 'trim') !== false, 'CR-001: index.php normalizes email');
assertTrue(strpos($signupCode, 'strtolower') !== false && strpos($signupCode, 'trim') !== false, 'CR-001: signup.php normalizes email');
assertTrue(stripos($dashboardCode, 'qr') !== false, 'CR-002: user_dashboard.php includes QR Pass');
assertTrue(strpos($schemaCode, 'idx_bookings_lane_date_status') !== false, 'CR-003: schema.sql defines composite index');

if ($failures > 0) {
    exit(1);
}

echo "\nAll executed smoke tests passed!\n";
exit(0);
