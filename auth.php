<?php
session_name("BookNestBooksSession");
session_set_cookie_params(["httponly" => true, "samesite" => "Lax"]);
session_start();

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

function textInput($source, $key) {
    $value = $source[$key] ?? "";
    return is_string($value) ? trim($value) : "";
}

function csrfToken() {
    if (!isset($_SESSION["csrf"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf"];
}

function postOnly() {
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        http_response_code(405);
        exit("POST required.");
    }
    if (!hash_equals(csrfToken(), textInput($_POST, "csrf"))) {
        http_response_code(403);
        exit("Invalid form request. Reload the page and try again.");
    }
}

function isAdmin() {
    return ($_SESSION["role"] ?? "") === "admin";
}

function requireAdmin() {
    if (!isset($_SESSION["userId"])) {
        redirect("../View/login.php");
    }
    if (!isAdmin()) {
        http_response_code(403);
        exit("Access denied.");
    }
}

function redirect($page, $message = "", $type = "success-message") {
    if ($message !== "") { $_SESSION["flash"] = [$message, $type]; }
    header("Location: " . $page);
    exit;
}
