<?php

tryDbConnection();

$requestBody = json_decode(file_get_contents("php://input"), true);
$userId = $requestBody['id'] ?? null;

$sqlQuery = $pdo->prepare("SELECT 1 FROM `users` WHERE `id` = :userId");
$sqlQuery->execute(['userId' => $userId]);
$userExists = $sqlQuery->fetch();

$sqlQuery = $pdo->prepare("SELECT * FROM `users` WHERE `id` = :userId");
$sqlQuery->execute(['userId' => $userId]);
$deletedUser = $sqlQuery->fetch(PDO::FETCH_ASSOC);

if($userExists){
    $sqlQuery = $pdo->prepare("DELETE FROM `users` WHERE `id` = :userId");
    $sqlQuery->execute(['userId' => $userId]);
    echo json_encode(['status' => 'User with ID ' . $userId . ' deleted successfully.', 'deleted_user' => $deletedUser], JSON_PRETTY_PRINT);
} else {
    echo json_encode(['status' => 'User with ID ' . $userId . ' does not exist.', 'useful_warning' => 'An existing user ID is required for removal.', 'http_error_code' => '404 NOT FOUND'], JSON_PRETTY_PRINT);
    exit;
}