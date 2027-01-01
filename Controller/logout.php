<?php
require_once __DIR__ . "/../auth.php";
postOnly();
session_unset();
setcookie(session_name(), "", time() - 3600, "/Akash%20Book%20Nest/");
session_destroy();
header("Location: ../View/login.php");
exit;
