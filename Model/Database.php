<?php
mysqli_report(MYSQLI_REPORT_OFF);
$conn = new mysqli("localhost", "root", "", "booknest_db");
if ($conn->connect_error) {
    http_response_code(500);
    die("Setup needed: start MySQL and import database.sql.");
}
$conn->set_charset("utf8mb4");
