<?php

require 'tools/tryDbConnection.php';

tryDbConnection();

$checkStatus = $_PARAMS = ["status"];
if(isset($_GET['status'])) {
    echo json_encode(['status' => 'API is ready for requests.'], JSON_PRETTY_PRINT);
    exit;
}

$requestMethod = $_SERVER['REQUEST_METHOD'];
switch ($requestMethod) {
    case 'GET':
        require 'routes/GET/listAndSearch.php';
        break;
    case 'POST':
        require 'routes/POST/registerUser.php';
        break;
    case 'PUT':
        require 'routes/PUT/editUser.php';
        break;  
    case 'DELETE':
        require 'routes/DELETE/deleteUser.php'; // TODO
        break;
    default:
        http_response_code(405);
        echo json_encode(['status' => 'Method not allowed', 'http_error_code' => http_response_code() . ' METHOD NOT ALLOWED'], JSON_PRETTY_PRINT);
        break;
}