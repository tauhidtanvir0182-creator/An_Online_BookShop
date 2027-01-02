
<?php
require_once __DIR__ . "/../auth.php";

postOnly();

require_once __DIR__ . "/../Model/Customers.php";

$customerId = textInput($_POST, "customer_id");
$name = textInput($_POST, "customer_name");
$email = textInput($_POST, "email");
$phone = textInput($_POST, "phone");

if (
    $customerId === "" ||
    $name === "" ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !preg_match("/^[0-9]{11}$/", $phone)
) {
    http_response_code(400);
    exit("Invalid customer information. Please go back and try again.");
}

if (updateCustomer($customerId, $name, $email, $phone)) {
    header("Location: ../View/users.php");
    exit;
}

http_response_code(500);
exit("Unable to update customer information.");
?>
