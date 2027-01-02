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

require_once __DIR__ . "/../Model/Inventory.php";

$bookId = textInput($_POST, "book_id");
$availableStock = textInput($_POST, "available_stock");

if ($bookId === "" || $availableStock === "" ||
    !ctype_digit($availableStock)) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid stock information."]);
    exit;
}

$success = updateBookStock($bookId, (int) $availableStock);

if (!$success) {
    http_response_code(400);
    echo json_encode(["error" => "Stock update failed."]);
    exit;
}

echo json_encode(["success" => true]);
?>