<?php
require_once __DIR__ . "/../auth.php";
postOnly();
require_once __DIR__ . "/../Model/User.php";

$name = textInput($_POST, "full_name");
$email = textInput($_POST, "email");
$password = $_POST["password"] ?? "";
$confirm = $_POST["confirm_password"] ?? "";
$phone = textInput($_POST, "phone");
$address = textInput($_POST, "address");
$errors = [];

if (strlen($name) < 2 || strlen($name) > 100) {
    $errors["name"] = "Name must be 2 to 100 characters.";
}
if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors["email"] = "Please enter a valid email address.";
}
if (!is_string($password) || strlen($password) < 8 || strlen($password) > 72 ||
    !preg_match("/[A-Z]/", $password) || !preg_match("/[a-z]/", $password)) {
    $errors["password"] = "Use 8 to 72 characters with uppercase and lowercase letters.";
}
if ($password !== $confirm) {
    $errors["confirm"] = "Passwords do not match.";
}
if (!preg_match("/^[0-9]{10,15}$/", $phone)) {
    $errors["phone"] = "Phone number must contain 10 to 15 digits.";
}
if (strlen($address) < 5 || strlen($address) > 500) {
    $errors["address"] = "Please enter a complete address.";
}
if (!isset($_POST["terms"])) {
    $errors["terms"] = "You must agree to the terms and conditions.";
}
if (!isset($errors["email"]) && getUserByEmail($email)) {
    $errors["email"] = "Email already registered.";
}

if (empty($errors)) {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    if (registerUser($name, $email, $hash, $phone, $address)) {
        $_SESSION["LoginMessage"] = "Registration successful. Please log in.";
        header("Location: ../View/login.php");
        exit;
    }
    $errors["form"] = "Could not save. Try again.";
}
require __DIR__ . "/../View/register.php";
