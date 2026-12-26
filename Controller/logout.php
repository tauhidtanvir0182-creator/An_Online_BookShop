<?php
require_once __DIR__ . "/../auth.php";
postOnly();
$_SESSION = [];
session_destroy();
setcookie(session_name(), "", time() - 3600, "/");
header("Location: ../View/login.php");
