
<?php
require_once __DIR__ . "/../auth.php";

postOnly();

require_once __DIR__ . "/../Model/Authentication.php";

$adminId = textInput($_POST, "admin");
$password = $_POST["password"] ?? "";

$MAX_ATTEMPTS = 3;
$LOCK_TIME = 60;

// Check existing login lock

$failedAttempts = $_SESSION["LoginAttempts"] ?? 0;
$lockedUntil = $_SESSION["LoginLockedUntil"] ?? 0;

if (time() < $lockedUntil) {

    $remainingTime = $lockedUntil - time();

    $_SESSION["LoginError"] =
        "Login locked! Try again in " . $remainingTime . " seconds.";

    $_SESSION["LoginAdminId"] = $adminId;

    header("Location: ../View/Admin.php");
    exit;
}

// Reset attempts if lock time has expired

if ($lockedUntil != 0 && time() >= $lockedUntil) {

    $failedAttempts = 0;

    unset($_SESSION["LoginAttempts"]);
    unset($_SESSION["LoginLockedUntil"]);
}

// Authenticate admin

$authentication = new Authentication();

$account = null;

if (is_string($password)) {
    $account = $authentication->authenticateAdmin($adminId, $password);
}

// If login is incorrect

if (!$account) {

    $failedAttempts++;

    $_SESSION["LoginAttempts"] = $failedAttempts;
    $_SESSION["LoginAdminId"] = $adminId;

    if ($failedAttempts >= $MAX_ATTEMPTS) {

        $_SESSION["LoginLockedUntil"] = time() + $LOCK_TIME;

      $_SESSION["LoginError"] =
    "Login locked! Try again in 60 seconds."; 

    } else {

        $left = $MAX_ATTEMPTS - $failedAttempts;

        $_SESSION["LoginError"] =
            "Invalid Admin ID or Password! Attempts left: " . $left;

    }

    header("Location: ../View/Admin.php");
    exit;
}

// Successful login

unset($_SESSION["LoginAttempts"]);
unset($_SESSION["LoginLockedUntil"]);

session_regenerate_id(true);

$_SESSION = [];

$_SESSION["LoggedInId"] = $account["id"];
$_SESSION["LoggedInUsername"] = $account["admin_id"];
$_SESSION["Role"] = $account["role"];

header("Location: ../View/Admin.php");
exit;
?>
