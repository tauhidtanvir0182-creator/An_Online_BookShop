<?php
require_once __DIR__ . "/../auth.php";
requireLogin();
postOnly();
require_once __DIR__ . "/../Model/User.php";

$name = textInput($_POST, "full_name");
$email = textInput($_POST, "email");
$phone = textInput($_POST, "phone");
$address = textInput($_POST, "address");
$message = "";

if (strlen($name) < 2 || strlen($name) > 100) {
    $message = "Name must be 2 to 100 characters.";
} elseif (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $message = "Please enter a valid email address.";
} elseif (!preg_match("/^[0-9]{10,15}$/", $phone)) {
    $message = "Phone number must contain 10 to 15 digits.";
} elseif (strlen($address) < 5 || strlen($address) > 500) {
    $message = "Please enter a complete address.";
} else {
    $other = getUserByEmail($email);
    if ($other && $other["id"] != $_SESSION["LoggedInId"]) {
        $message = "Email already registered.";
    } elseif (updateUser($_SESSION["LoggedInId"], $name, $email, $phone, $address)) {
        $message = "Profile updated.";
    } else {
        $message = "Could not update. Try again.";
    }
}

$_SESSION["ProfileMessage"] = $message;
if ($message !== "Profile updated.") {
    $_SESSION["ProfileOld"] = ["full_name" => $name, "email" => $email,
        "phone" => $phone, "address" => $address];
}
header("Location: ../View/profile.php");
exit;
