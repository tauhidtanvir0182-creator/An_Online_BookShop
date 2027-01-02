
<?php
require_once __DIR__ . "/../auth.php";

header("Content-Type: application/json; charset=UTF-8");
header("Cache-Control: no-store");

if (!isset($_SESSION["LoggedInId"])) {
    http_response_code(403);
    echo json_encode(["error" => "Access denied."]);
    exit;
}

require_once __DIR__ . "/../Model/Orders.php";

$search = textInput($_GET, "search");

$orders = [];

if ($search !== "") {

    $result = searchOrders($search);

    while ($row = $result->fetch_assoc()) {

        $orders[] = [
            "order_id" => $row["order_id"],
            "customer_name" => $row["customer_name"],
            "order_date" => date("d M Y", strtotime($row["order_date"])),
            "amount" => number_format((float) $row["amount"], 2),
            "status" => $row["status"]
        ];
    }
}

echo json_encode($orders);
?>
