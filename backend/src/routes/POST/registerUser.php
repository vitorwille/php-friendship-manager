<?php

tryDbConnection();

$requestBody = json_decode(file_get_contents("php://input"), true);
$userName = $requestBody['name'] ?? null;
$userPhone = $requestBody['phone_number'] ?? null;

if($userName && $userPhone !== null){
    $sqlQuery = $pdo->prepare("INSERT INTO 'users' ('name','phone_number') VALUES (:userName, :userPhone)");
    $sqlQuery->execute(['userName' => $userName, 'userPhone' => $userPhone]);
    $user = PDO::PARAM_INT ? $pdo->query("SELECT * FROM users WHERE id = " . $pdo->lastInsertId())->fetch(PDO::FETCH_ASSOC) : null;
    echo json_encode(['status' => 'User registered successfully', 'registered_user' => $user], JSON_PRETTY_PRINT);
} else {
    if(!$userName) { $emptyFields[] = 'name'; }
    if(!$userPhone) { $emptyFields[] = 'phone_number'; }
    if(!$userName || !$userPhone){
        echo json_encode(['status' => 'Fields ' . implode(', ', $emptyFields) . ' are required.', 'http_error_code' => '400 BAD REQUEST'], JSON_PRETTY_PRINT);
        exit;
    }
    echo json_encode(['status' => 'Database internal error. User was not registered.', 'http_error_code' => http_response_code], JSON_PRETTY_PRINT);
    exit;
}