<?php
require_once __DIR__ . "/../auth.php";
postOnly();
require_once __DIR__ . "/../Model/User.php";

$username = textInput($_POST, "username");
$password = $_POST["password"] ?? "";
$user = findUser($username);

if (!$user || !is_string($password) || !password_verify($password, $user["password_hash"])) {
    $_SESSION["oldUsername"] = $username;
    redirect("../View/login.php", "Wrong username or password.", "error-message");
}

session_regenerate_id(true);
$_SESSION = ["userId" => $user["id"], "username" => $user["username"], "role" => $user["role"]];

if (isset($_POST["remember"])) {
    setcookie("rememberedUser", $user["username"], time() + 86400 * 7, "/", "", false, true);
} else {
    setcookie("rememberedUser", "", time() - 3600, "/", "", false, true);
}

redirect("../View/books.php", "Login successful.");
