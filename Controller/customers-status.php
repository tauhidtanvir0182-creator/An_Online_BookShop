
<?php
require_once __DIR__ . "/../auth.php";

header("Content-Type: application/json; charset=UTF-8");
header("Cache-Control: no-store");

if (!isset($_SESSION["LoggedInId"])) {
    http_response_code(403);
    echo json_encode(["error" => "Access denied."]);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["error" => "POST required."]);
    exit;
}

checkCsrf();

require_once __DIR__ . "/../Model/Customers.php";

$customerId = textInput($_POST, "customer_id");
$status = textInput($_POST, "status");

if (
    $customerId === "" ||
    !in_array($status, ["Active", "Inactive"], true)
) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid customer information."]);
    exit;
}

if (updateCustomerStatus($customerId, $status)) {
    echo json_encode(["success" => true]);
} else {
    http_response_code(500);
    echo json_encode(["error" => "Unable to update customer status."]);
}
?>
