<?php

function tryDbConnection() {
    header("Content-Type: application/json; charset=UTF-8");
    $host = getenv('DB_HOST') ?: 'mysql-php-crud-api';
    $db   = getenv('DB_NAME') ?: 'crud_db';
    $user = getenv('DB_USER') ?: 'admin';
    $pass = getenv('DB_PASS') ?: 'admin';
    $dbInfo = "mysql:host=$host;dbname=$db;charset=utf8mb4";
    global $pdo;

    try {
        $pdo = new PDO($dbInfo, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['status' => 'MySQL database connection failed.', 'error_message' => $e->getMessage(), 'http_error_code' => http_response_code(500) . ' INTERNAL SERVER ERROR'], JSON_PRETTY_PRINT);
        exit;
    }
}