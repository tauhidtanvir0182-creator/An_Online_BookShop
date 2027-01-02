
<?php
require_once __DIR__ . "/../Model/Authentication.php";

$errors = [];

$name = "";
$gender = "";
$email = "";
$phone = "";
$adminId = "";
$role = "";
$message = "";
$terms = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Get Form Data
    $name = trim($_POST["name"] ?? "");
    $gender = trim($_POST["gender"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $adminId = trim($_POST["admin_id"] ?? "");
    $role = trim($_POST["role"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";
    $message = trim($_POST["message"] ?? "");
    $terms = $_POST["terms"] ?? "";

    // Name Validation
    if (strlen($name) < 2 || !preg_match("/^[A-Za-z ]+$/", $name)) {
        $errors["name"] = "Enter a valid name.";
    }

    // Gender Validation
    if (!in_array($gender, ["Male", "Female", "Other"])) {
        $errors["gender"] = "Please select your gender.";
    }

    // Email Validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Enter a valid email address.";
    }

    // Phone Validation
    if (!preg_match("/^[0-9]{11}$/", $phone)) {
        $errors["phone"] = "Phone number must contain 11 digits.";
    }

    // Admin ID Validation
    if (strlen($adminId) < 3) {
        $errors["admin_id"] = "Admin ID must be at least 3 characters.";
    }

    // Role Validation
    if (!in_array($role, ["Administrator", "Inventory Manager", "Order Manager"])) {
        $errors["role"] = "Please select an admin role.";
    }

    // Password Validation
    if (
        strlen($password) < 8 ||
        !preg_match("/[A-Z]/", $password) ||
        !preg_match("/[a-z]/", $password) ||
        !preg_match("/[0-9]/", $password) ||
        !preg_match("/[^A-Za-z0-9\s]/", $password)
    ) {
        $errors["password"] = "Password must contain uppercase, lowercase, number and special character.";
    }

    // Confirm Password Validation
    if ($password !== $confirmPassword) {
        $errors["confirm_password"] = "Passwords do not match.";
    }

    // Terms Validation
    if ($terms !== "accepted") {
        $errors["terms"] = "You must accept the Terms and Conditions.";
    }

    // Message Validation
    if (strlen($message) > 500) {
        $errors["message"] = "Message cannot exceed 500 characters.";
    }

    // Registration
    if (empty($errors)) {

        $authentication = new Authentication();

        if ($authentication->isAdminIdExists($adminId)) {

            $errors["admin_id"] = "This Admin ID already exists.";

        } else {

            $registered = $authentication->registerAdmin(
                $name,
                $gender,
                $email,
                $phone,
                $adminId,
                $role,
                $password,
                $message
            );

            if ($registered) {

                header("Location: ../View/Admin .php?success=1");
                exit;

            } else {

                $errors["database"] = "Registration failed.";

            }
        }
    }

    // Show PHP Validation Errors
    require __DIR__ . "/../View/admin-register.php";
    exit;
}

// Redirect if Controller is opened directly
header("Location: ../View/admin-register.php");
exit;

