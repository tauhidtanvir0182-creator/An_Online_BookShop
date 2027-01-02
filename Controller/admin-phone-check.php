
<?php
require_once __DIR__ . "/../auth.php";

header("Content-Type: application/json; charset=UTF-8");
header("Cache-Control: no-store");

require_once __DIR__ . "/../Model/Authentication.php";

$phone = textInput($_GET, "phone");

if (!preg_match("/^[0-9]{11}$/", $phone)) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid phone number."]);
    exit;
}

$authentication = new Authentication();

$exists = $authentication->isPhoneExists($phone);

echo json_encode(["exists" => $exists]);
?>
