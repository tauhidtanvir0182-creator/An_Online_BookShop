<?php
require_once __DIR__ . "/Database.php";

function findUser($username) {
    global $conn;
    $stmt = $conn->prepare("SELECT id, username, password_hash, role FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    return $user;
}

function createUser($username, $email, $hash) {
    global $conn;
    $stmt = $conn->prepare("INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $hash);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}
