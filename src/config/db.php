<?php

// Database configuration
$host = getenv('DB_HOST') ?: 'db';
$dbname = getenv('DB_NAME') ?: 'book_management';
$username = getenv('DB_USER') ?: 'bookuser';
$password = getenv('DB_PASSWORD') ?: 'bookpass';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );

} catch (PDOException $e) {
    error_log("Database connection failed: " . $e->getMessage());

    die("Database connection failed.");
}
