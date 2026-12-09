<?php

$configFile = __DIR__ . '/config/db_config.local.json';
if (!file_exists($configFile)) {
    $configFile = __DIR__ . '/config/db_config.json';
}

$fileConfig = [];
if (file_exists($configFile)) {
    $decoded = json_decode(file_get_contents($configFile), true);
    if (is_array($decoded) && isset($decoded['database'])) {
        $fileConfig = $decoded['database'];
    }
}

$host = getenv('DB_HOST') ?: ($fileConfig['host'] ?? '127.0.0.1');
$port = getenv('DB_PORT') ?: ($fileConfig['port'] ?? 3306);
$dbname = getenv('DB_NAME') ?: ($fileConfig['dbname'] ?? 'upsi_bowling');
$username = getenv('DB_USER') ?: ($fileConfig['username'] ?? 'root');
$password = getenv('DB_PASS') !== false ? getenv('DB_PASS') : ($fileConfig['password'] ?? '');
$charset = $fileConfig['charset'] ?? 'utf8mb4';

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=$charset";
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>
