
<?php
require_once __DIR__ . "/Database.php";

function getOrders()
{
    global $conn;

    $sql = "SELECT * FROM orders ORDER BY order_id DESC";

    return $conn->query($sql);
}

function searchOrders($search)
{
    global $conn;

    $sql = "SELECT * FROM orders
            WHERE CAST(order_id AS CHAR) LIKE ?
            OR customer_name LIKE ?
            ORDER BY order_id DESC";

    $stmt = $conn->prepare($sql);

    $search = "%" . $search . "%";

    $stmt->bind_param("ss", $search, $search);

    $stmt->execute();

    $result = $stmt->get_result();

    $stmt->close();

    return $result;
}

function updateOrderStatus($orderId, $status)
{
    global $conn;

    $sql = "UPDATE orders SET status = ? WHERE order_id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $status, $orderId);

    $success = $stmt->execute();

    $stmt->close();

    return $success;
}
?>
