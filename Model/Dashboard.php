
<?php
require_once __DIR__ . "/Database.php";

function getDashboardSummary()
{
    global $conn;

    $books = $conn->query("SELECT COUNT(*) AS total FROM books");
    $customers = $conn->query("SELECT COUNT(*) AS total FROM customers");
    $orders = $conn->query("SELECT COUNT(*) AS total FROM orders");
    $sales = $conn->query("SELECT SUM(amount) AS total FROM orders");

    return [
        "totalBooks" => $books->fetch_assoc()["total"],
        "totalCustomers" => $customers->fetch_assoc()["total"],
        "totalOrders" => $orders->fetch_assoc()["total"],
        "totalSales" => $sales->fetch_assoc()["total"] ?? 0
    ];
}

function getRecentOrders()
{
    global $conn;

    $sql = "SELECT order_id, customer_name, amount, status
            FROM orders
            ORDER BY order_id DESC
            LIMIT 3";

    return $conn->query($sql);
}
?>
