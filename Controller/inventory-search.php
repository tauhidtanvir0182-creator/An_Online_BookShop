
<?php
require_once __DIR__ . "/../auth.php";

header("Content-Type: application/json; charset=UTF-8");
header("Cache-Control: no-store");

if (!isset($_SESSION["LoggedInId"])) {
    http_response_code(403);
    echo json_encode(["error" => "Access denied."]);
    exit;
}

require_once __DIR__ . "/../Model/Inventory.php";

$search = textInput($_GET, "search");

$books = [];

if ($search !== "") {
    $result = searchBooks($search);

    while ($row = $result->fetch_assoc()) {
        $books[] = [
            "book_id" => $row["book_id"],
            "book_name" => $row["book_name"],
            "category" => $row["category"],
            "total_stock" => (int) $row["total_stock"],
            "available_stock" => (int) $row["available_stock"]
        ];
    }
}

echo json_encode($books);
?>
