<?php

tryDbConnection();

$requestBody = json_decode(file_get_contents("php://input"), true);
$userId = $requestBody['id'] ?? null;
$userName = $requestBody['name'] ?? null;
$userPhone = $requestBody['phone_number'] ?? null;

$sqlQuery = $pdo->prepare("SELECT 1 FROM `users` WHERE `id` = :userId"); //     ]
$sqlQuery->execute(['userId' => $userId]);                               //     |-- checks if user id exists
$userExists = $sqlQuery->fetch();                                        //     ]

if ($userExists && ($userName || $userPhone !== null)){
    $fieldsToEdit = [];
    $requestBodyParameters = ['userId' => $userId];

    if ($userName){
        $requestBodyParameters['userName'] = $userName;
        $fieldsToEdit[] = "`name` = :userName";
    }
    if ($userPhone){
        $requestBodyParameters['userPhone'] = $userPhone;
        $fieldsToEdit[] = "`phone_number` = :userPhone";
    }

    $sqlQuery = $pdo->prepare("UPDATE `users` SET " . implode(', ', $fieldsToEdit) . " WHERE `id` = :userId");
    $sqlQuery->execute($requestBodyParameters);
    $updatedUser = $pdo->query("SELECT * FROM users WHERE id = " . $userId)->fetch(PDO::FETCH_ASSOC);
    echo json_encode(['status' => 'User updated successfully', 'updated_user' => $updatedUser], JSON_PRETTY_PRINT);
} else {
    if(!$userExists){
        echo json_encode(['status' => 'User with ID ' . $userId . ' does not exist.', 'useful_warning' => 'An existing user ID is required for editing.', 'http_error_code' => '404 NOT FOUND'], JSON_PRETTY_PRINT);
        exit;
    }

    echo json_encode(['status' => 'No fields provided for editing.', 'http_error_code' => '400 BAD REQUEST'], JSON_PRETTY_PRINT);
    exit;
}