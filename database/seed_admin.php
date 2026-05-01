<?php

declare(strict_types=1);

$dbConfig = require __DIR__ . '/../config/database.php';

$dsn = sprintf(
    'mysql:host=%s;port=%d;dbname=%s;charset=%s',
    $dbConfig['host'],
    $dbConfig['port'],
    $dbConfig['database'],
    $dbConfig['charset']
);

$pdo = new PDO($dsn, $dbConfig['username'], $dbConfig['password'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);

$username = 'admin';
$passwordHash = password_hash('admin123', PASSWORD_BCRYPT);

$stmt = $pdo->prepare('INSERT INTO admins (username, password) VALUES (:username, :password)
    ON DUPLICATE KEY UPDATE password = VALUES(password)');
$stmt->execute([
    'username' => $username,
    'password' => $passwordHash,
]);

echo 'Admin account seeded successfully. Username: admin, Password: admin123';
