
<?php
require_once __DIR__ . "/../auth.php";

header("Content-Type: application/json; charset=UTF-8");
header("Cache-Control: no-store");

if (!isset($_SESSION["LoggedInId"])) {
    http_response_code(403);
    echo json_encode(["error" => "Access denied."]);
    exit;
}

require_once __DIR__ . "/../Model/Customers.php";

$search = textInput($_GET, "search");

$customers = [];

if ($search !== "") {

    $result = searchCustomers($search);

    while ($row = $result->fetch_assoc()) {

        $customers[] = [
            "customer_id" => $row["customer_id"],
            "customer_name" => $row["customer_name"],
            "email" => $row["email"],
            "phone" => $row["phone"],
            "status" => $row["status"]
        ];
    }
}

echo json_encode($customers);
?>
