<?php
require_once __DIR__ . "/../auth.php";
header("Content-Type: application/json; charset=UTF-8");
header("Cache-Control: no-store");
require_once __DIR__ . "/../Model/User.php";
$email = textInput($_GET, "email");
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid email."]);
    exit;
}
echo json_encode(["exists" => getUserByEmail($email) ? true : false]);
