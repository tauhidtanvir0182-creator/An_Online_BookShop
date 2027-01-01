<?php
require_once __DIR__ . "/../auth.php";
postOnly();
require_once __DIR__ . "/../Model/User.php";

$username = textInput($_POST, "username");
$email = textInput($_POST, "email");
$password = $_POST["password"] ?? "";
$error = "";

if (!preg_match("/^[A-Za-z0-9_]{3,50}$/", $username)) {
    $error = "Username must be 3-50 letters, numbers or underscores.";
} elseif (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = "Enter a valid email address.";
} elseif (!is_string($password) || strlen($password) < 6 || strlen($password) > 72) {
    $error = "Password must be 6-72 characters.";
} elseif (findUser($username)) {
    $error = "Username already exists.";
}

if ($error !== "") {
    $_SESSION["old"] = [$username, $email];
    redirect("../View/register.php", $error, "error-message");
}
if (!createUser($username, $email, password_hash($password, PASSWORD_DEFAULT))) {
    redirect("../View/register.php", "Registration failed.", "error-message");
}
redirect("../View/login.php", "Registration successful. Please log in.");
