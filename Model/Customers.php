
<?php
require_once __DIR__ . "/Database.php";

function getCustomers()
{
    global $conn;

    $sql = "SELECT * FROM customers ORDER BY customer_id ASC";

    $result = $conn->query($sql);

    if ($result === false) {
        die("Customer query failed: " . $conn->error);
    }

    return $result;
}

function searchCustomers($search)
{
    global $conn;

    $sql = "SELECT * FROM customers
            WHERE customer_id LIKE ?
            OR customer_name LIKE ?
            OR email LIKE ?
            ORDER BY customer_id ASC";

    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        die("Customer search failed: " . $conn->error);
    }

    $search = "%" . $search . "%";

    $stmt->bind_param("sss", $search, $search, $search);

    if (!$stmt->execute()) {
        die("Customer search execution failed: " . $stmt->error);
    }

    $result = $stmt->get_result();

    $stmt->close();

    return $result;
}

function updateCustomer($customerId, $name, $email, $phone)
{
    global $conn;

    $sql = "UPDATE customers
            SET customer_name = ?, email = ?, phone = ?
            WHERE customer_id = ?";

    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        return false;
    }

    $stmt->bind_param("ssss", $name, $email, $phone, $customerId);

    $success = $stmt->execute();

    $stmt->close();

    return $success;
}

function updateCustomerStatus($customerId, $status)
{
    global $conn;

    $sql = "UPDATE customers
            SET status = ?
            WHERE customer_id = ?";

    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        return false;
    }

    $stmt->bind_param("ss", $status, $customerId);

    $success = $stmt->execute();

    $stmt->close();

    return $success;
}

function deleteCustomer($customerId)
{
    global $conn;

    $sql = "DELETE FROM customers WHERE customer_id = ?";

    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        return false;
    }

    $stmt->bind_param("s", $customerId);

    $success = $stmt->execute();

    $stmt->close();

    return $success;
}
?>


