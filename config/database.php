<?php
declare(strict_types=1);

$settings = [
    'host' => '127.0.0.1',
    'dbname' => 'futsalbook_db',
    'username' => 'root',
    'password' => '',
];
$localConfigPath = __DIR__ . '/database.local.php';
if (is_file($localConfigPath)) {
    $localSettings = require $localConfigPath;
    if (!is_array($localSettings)) {
        throw new RuntimeException('config/database.local.php must return an array.');
    }
    $settings = array_replace($settings, $localSettings);
}

$host = $settings['host'];
$dbname = $settings['dbname'];
$username = $settings['username'];
$password = $settings['password'];

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('Database tidak dapat terhubung. Pastikan MySQL/XAMPP sudah aktif dan database futsalbook_db sudah diimpor.');
}
