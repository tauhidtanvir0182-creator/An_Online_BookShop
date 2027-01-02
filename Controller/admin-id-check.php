
<?php
require_once __DIR__ . "/../auth.php";

header("Content-Type: application/json; charset=UTF-8");
header("Cache-Control: no-store");

require_once __DIR__ . "/../Model/Authentication.php";

$adminId = textInput($_GET, "admin_id");

if ($adminId === "" || strlen($adminId) > 50) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid Admin ID."]);
    exit;
}

$authentication = new Authentication();

$exists = $authentication->isAdminIdExists($adminId);

echo json_encode(["exists" => $exists]);
?>
