<?php

tryDbConnection();

$requestBody = json_decode(file_get_contents("php://input"), true);
$userId = $requestBody['id'] ?? null;

if($userId !== null){
    $sqlQuery = $pdo->prepare("SELECT * FROM users WHERE id = :id");
    $sqlQuery->execute(['id' => $userId]);
    $user = $sqlQuery->fetch(PDO::FETCH_ASSOC);
    if($user){
        echo json_encode($user, JSON_PRETTY_PRINT);
    } else {
        http_response_code(404);
        echo json_encode(['status' => 'User not found', 'http_error_code' => http_response_code(404) . ' NOT FOUND'], JSON_PRETTY_PRINT);
    }
} else {
    $sqlQuery = $pdo->query("SELECT * FROM users");
    $users = $sqlQuery->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($users, JSON_PRETTY_PRINT);
}