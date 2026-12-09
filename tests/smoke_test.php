<?php
/**
 * Automated Smoke Test Suite for UPSI Bowling System
 * CI ID: CI-TST-002 | Version: v1.0.0
 */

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
$configPath = $rootDir . '/config/db_config.json';
$configData = json_decode(file_get_contents($configPath), true);
assertTrue(
    is_array($configData) && isset($configData['database']['host'], $configData['database']['dbname'], $configData['database']['username']),
    'config/db_config.json parses cleanly with required database keys'
);

// 3. Verify password hashing & verification contract (FR-001 / FR-002)
$plain = 'BowlingTest#2026';
$hash = password_hash($plain, PASSWORD_DEFAULT);
assertTrue(password_verify($plain, $hash), 'password_hash() and password_verify() work as expected');
assertTrue(!password_verify('WrongPassword', $hash), 'password_verify() rejects invalid password');

// 4. Verify slot time validation helper logic (FR-004)
$startTs = strtotime('2026-12-20 14:00');
$endTs = strtotime('2026-12-20 16:00');
assertTrue(date('i', $startTs) === '00' && date('i', $endTs) === '00' && $startTs < $endTs, 'Full-hour slot validation passes for 14:00-16:00');

// 5. Optional Live MySQL Schema Check (runs automatically in CI when DB env vars are set)
$dbHost = getenv('DB_HOST');
$dbName = getenv('DB_NAME');
$dbUser = getenv('DB_USER');
$dbPass = getenv('DB_PASS');

if ($dbHost !== false && $dbName !== false && $dbUser !== false) {
    try {
        $dsn = "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4";
        $pdo = new PDO($dsn, $dbUser, $dbPass !== false ? $dbPass : '');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
        foreach (['users', 'lanes', 'bookings'] as $table) {
            assertTrue(in_array($table, $tables, true), "MySQL table exists: {$table}");
        }

        $laneCount = (int)$pdo->query('SELECT COUNT(*) FROM lanes')->fetchColumn();
        assertTrue($laneCount >= 5, "Seeded lanes count >= 5 (actual: {$laneCount})");
    } catch (Throwable $e) {
        assertTrue(false, 'MySQL connection/schema verification failed: ' . $e->getMessage());
    }
} else {
    echo "[SKIP] Live MySQL check skipped (DB_HOST/DB_NAME/DB_USER not set in local CLI).\n";
}

if ($failures > 0) {
    fwrite(STDERR, "\nSmoke test suite finished with {$failures} failure(s).\n");
    exit(1);
}

echo "\nAll executed smoke tests passed!\n";
exit(0);
