
<?php
require_once __DIR__ . "/../auth.php";

postOnly();

require_once __DIR__ . "/../Model/Customers.php";

$customerId = textInput($_POST, "customer_id");

if ($customerId === "") {
    http_response_code(400);
    exit("Invalid customer ID.");
}

if (deleteCustomer($customerId)) {
    header("Location: ../View/users.php");
    exit;
}

http_response_code(500);
exit("Unable to delete customer.");
?>
