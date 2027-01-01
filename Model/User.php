<?php
require_once __DIR__ . "/Database.php";

function databaseError() {
    http_response_code(500);
    die("Setup needed: import database.sql in phpMyAdmin.");
}

function registerUser($name, $email, $hash, $phone, $address) {
    global $conn;
    $stmt = $conn->prepare("INSERT INTO customers
        (full_name, email, password_hash, phone, address) VALUES (?, ?, ?, ?, ?)");
    if (!$stmt) { return false; }
    $stmt->bind_param("sssss", $name, $email, $hash, $phone, $address);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}

function getUserByEmail($email) {
    global $conn;
    $stmt = $conn->prepare("SELECT customer_id, email, password_hash FROM customers WHERE email = ?");
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("s", $email);
    if (!$stmt->execute()) { databaseError(); }
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $user;
}

function getUser($id) {
    global $conn;
    $stmt = $conn->prepare("SELECT full_name, email, phone, address FROM customers WHERE customer_id = ?");
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("i", $id);
    if (!$stmt->execute()) { databaseError(); }
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $user;
}

function updateUser($id, $name, $email, $phone, $address) {
    global $conn;
    $stmt = $conn->prepare("UPDATE customers SET full_name = ?, email = ?, phone = ?, address = ? WHERE customer_id = ?");
    if (!$stmt) { return false; }
    $stmt->bind_param("ssssi", $name, $email, $phone, $address, $id);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}
