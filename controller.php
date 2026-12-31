<?php
// CONTROLLER: the only page the browser opens.
// It reads the request, asks the model for data, and picks a view.

require __DIR__ . "/model.php";
require __DIR__ . "/view.php";

// ---------- Session ----------
session_set_cookie_params(["httponly" => true, "samesite" => "Lax"]);
session_start();

if (!isset($_SESSION["csrf"])) {
    $_SESSION["csrf"] = bin2hex(random_bytes(32));
}

// ---------- Helpers ----------
function input(array $source, string $key): string
{
    $value = $source[$key] ?? "";
    return is_string($value) ? $value : "";
}

function sendJson(array $data, int $status = 200): void
{
    http_response_code($status);
    header("Content-Type: application/json; charset=UTF-8");
    header("Cache-Control: no-store");
    echo json_encode($data);
    exit;
}

function startUserSession(string $id): void
{
    session_regenerate_id(true);   // new session id after login
    $_SESSION["user_id"] = $id;
}

$currentUser = isset($_SESSION["user_id"]) ? findUserById($_SESSION["user_id"]) : null;
$action = input($_GET, "action");

// ---------- Actions that change something (AJAX / form POST) ----------
if (in_array($action, ["register", "login", "logout"], true)) {
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        sendJson(["success" => false, "message" => "POST required."], 405);
    }
    if (!hash_equals($_SESSION["csrf"], input($_POST, "csrf"))) {
        sendJson(["success" => false, "message" => "Session expired. Reload the page."], 403);
    }

    if ($action === "register") {
        $data = [
            "full_name"        => trim(input($_POST, "full_name")),
            "email"            => trim(input($_POST, "email")),
            "password"         => input($_POST, "password"),
            "confirm_password" => input($_POST, "confirm_password"),
            "phone"            => trim(input($_POST, "phone")),
            "address"          => trim(input($_POST, "address")),
            "terms"            => input($_POST, "terms"),
        ];
        $errors = validateRegistration($data);
        if ($errors) {
            sendJson(["success" => false, "errors" => $errors], 422);
        }
        $id = addUser($data);
        if ($id === "") {
            sendJson(["success" => false,
                      "errors" => ["emailError" => "This email is already registered."]], 409);
        }
        if ($id === null) {
            sendJson(["success" => false,
                      "message" => "Could not save. Check that the data folder is writable."], 500);
        }
        startUserSession($id);
        sendJson(["success" => true, "redirect" => "controller.php?page=profile"]);
    }

    if ($action === "login") {
        $email = trim(input($_POST, "email"));
        $user = findUserByEmail($email);
        if (!$user || !password_verify(input($_POST, "password"), $user["password"])) {
            sendJson(["success" => false, "message" => "Wrong email or password."], 401);
        }
        startUserSession($user["id"]);

        // ---------- Cookie: remember the email for 7 days ----------
        $expires = input($_POST, "remember") === "yes" ? time() + 86400 * 7 : time() - 3600;
        setcookie("remember_email", $user["email"],
                  ["expires" => $expires, "httponly" => true, "samesite" => "Lax"]);

        sendJson(["success" => true, "redirect" => "controller.php?page=profile"]);
    }

    // logout
    $_SESSION = [];
    $p = session_get_cookie_params();
    setcookie(session_name(), "", time() - 3600, $p["path"], $p["domain"], $p["secure"], $p["httponly"]);
    session_destroy();
    header("Location: controller.php?page=login");
    exit;
}

// ---------- Profile data for AJAX, as JSON or XML ----------
if ($action === "profile_json" || $action === "profile_xml") {
    if (!$currentUser) {
        sendJson(["success" => false, "message" => "Please log in."], 401);
    }
    $profile = publicProfile($currentUser);

    if ($action === "profile_json") {
        sendJson(["success" => true, "profile" => $profile]);
    }
    header("Content-Type: application/xml; charset=UTF-8");
    header("Cache-Control: no-store");
    echo profileToXml($profile);
    exit;
}

// ---------- Normal pages ----------
$page = input($_GET, "page");
if (!in_array($page, ["home", "register", "login", "profile"], true)) {
    $page = "home";
}

header("Cache-Control: no-store");
render($page, [
    "loggedIn" => $currentUser !== null,
    "name"     => $currentUser["name"] ?? "",
    "csrf"     => $_SESSION["csrf"],
    "remember" => input($_COOKIE, "remember_email"),
    "dark"     => input($_COOKIE, "theme") === "dark",
]);
