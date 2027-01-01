<?php
require_once __DIR__ . "/../auth.php";
postOnly();
require_once __DIR__ . "/../Model/User.php";

$email = textInput($_POST, "email");
$password = $_POST["password"] ?? "";
$user = null;
if (filter_var($email, FILTER_VALIDATE_EMAIL) && is_string($password) && $password !== "") {
    $user = getUserByEmail($email);
}
if (!$user && filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION["NoAccount"] = true;
    $_SESSION["LoginEmail"] = $email;
    header("Location: ../View/login.php");
    exit;
}
if (!$user || !password_verify($password, $user["password_hash"])) {
    $_SESSION["LoginError"] = "Wrong email or password.";
    $_SESSION["LoginEmail"] = $email;
    $_SESSION["LoginRemember"] = isset($_POST["remember"]);
    header("Location: ../View/login.php");
    exit;
}
session_regenerate_id(true);
$_SESSION = [];
$_SESSION["LoggedInId"] = $user["customer_id"];
if (isset($_POST["remember"])) {
    setcookie("RememberedEmail", $user["email"], time() + 86400 * 7, "/Akash%20Book%20Nest/", "", false, true);
} else {
    setcookie("RememberedEmail", "", time() - 3600, "/Akash%20Book%20Nest/", "", false, true);
}
header("Location: ../View/profile.php");
exit;
