<?php

$host = getenv('DB_HOST') ?: 'mysql-php-crud-api';
$db   = getenv('DB_NAME') ?: 'crud_db';
$user = getenv('DB_USER') ?: 'admin';
$pass = getenv('DB_PASS') ?: 'admin';

try {
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS $db");
    $pdo->exec("USE $db");
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(90) NOT NULL,
        phone_number INT(20) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP);
    )");
    fwrite(STDOUT, "[ .. ] DB init/verify completed sucessfully.\n");
} catch (Exception $e) {
    $e->getMessage();
    if($e->getCode() == 42000) {
        fwrite(STDERR, "[ OK ] DB init/verify completed.\n");
    } else {    
    fwrite(STDERR, "[ XX ] DB init failed: " . $e . "\n");
    exit(1);
    };
};  