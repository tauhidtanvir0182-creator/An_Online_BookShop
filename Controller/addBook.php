<?php
require_once __DIR__ . "/../auth.php";
requireAdmin();
postOnly();
require_once __DIR__ . "/../Model/Book.php";

$title = textInput($_POST, "title");
$author = textInput($_POST, "author");
$category = textInput($_POST, "category");
$price = filter_var(textInput($_POST, "price"), FILTER_VALIDATE_INT);
$stock = filter_var(textInput($_POST, "stock"), FILTER_VALIDATE_INT);
$error = "";

if (strlen($title) < 2 || strlen($title) > 150) {
    $error = "Book title must be 2-150 characters.";
} elseif (strlen($author) < 2 || strlen($author) > 100) {
    $error = "Author name must be 2-100 characters.";
} elseif (!in_array($category, $categories)) {
    $error = "Please select a category.";
} elseif ($price === false || $price <= 0 || $price > 1000000) {
    $error = "Price must be a whole number from 1 to 1000000.";
} elseif ($stock === false || $stock < 0 || $stock > 100000) {
    $error = "Stock must be a whole number from 0 to 100000.";
} elseif (titleExists($title)) {
    $error = "This book already exists.";
}

$cover = "";
$file = $_FILES["cover"] ?? null;
if ($error === "" && $file !== null && $file["error"] !== UPLOAD_ERR_NO_FILE) {
    if ($file["error"] !== UPLOAD_ERR_OK || $file["size"] > 2 * 1024 * 1024) {
        $error = "Upload failed. Maximum size is 2 MB.";
    } else {
        $type = mime_content_type($file["tmp_name"]);
        $extension = "";
        if ($type === "image/jpeg") { $extension = ".jpg"; }
        elseif ($type === "image/png") { $extension = ".png"; }
        if ($extension === "") {
            $error = "Only JPG or PNG allowed.";
        } else {
            $name = bin2hex(random_bytes(16)) . $extension;
            if (move_uploaded_file($file["tmp_name"], __DIR__ . "/../uploads/" . $name)) {
                $cover = "../uploads/" . $name;
            } else {
                $error = "Could not save the cover.";
            }
        }
    }
}

if ($error !== "") {
    redirect("../View/manage.php", $error, "error-message");
}
addBook($title, $author, $category, $price, $stock, $cover, $_SESSION["userId"]);
redirect("../View/manage.php", "Book added.");
