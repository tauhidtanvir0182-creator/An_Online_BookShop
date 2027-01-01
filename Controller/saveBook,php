<?php
require_once __DIR__ . "/../auth.php";
requireAdmin();
postOnly();
require_once __DIR__ . "/../Model/Book.php";

$id = (int) textInput($_POST, "book_id");
$old = $id > 0 ? getBook($id) : null;
if ($id > 0 && !$old) {
    redirect("../View/manage.php", "Book not found.", "error-message");
}
$book = [];
foreach (["title", "author", "ISBN", "category", "description", "price", "stock_quantity"] as $key) {
    $book[$key] = textInput($_POST, $key);
}
$book["cover_image"] = $old["cover_image"] ?? "";
$errors = [];

if (strlen($book["title"]) < 2 || strlen($book["title"]) > 150) {
    $errors["title"] = "Title must be 2-150 characters.";
} elseif (titleTaken($book["title"], $id)) {
    $errors["title"] = "This book already exists.";
}
if (strlen($book["author"]) < 2 || strlen($book["author"]) > 100) {
    $errors["author"] = "Author must be 2-100 characters.";
}
if ($book["ISBN"] !== "" && !preg_match("/^[0-9X-]{10,17}$/", $book["ISBN"])) {
    $errors["ISBN"] = "ISBN must be 10-17 digits or hyphens.";
}
if (!in_array($book["category"], $categories)) {
    $errors["category"] = "Please select a category.";
}
if (strlen($book["description"]) > 1000) {
    $errors["description"] = "Description is too long.";
}
if (!preg_match("/^[0-9]{1,6}$/", $book["price"]) || $book["price"] < 1) {
    $errors["price"] = "Price must be a whole number above 0.";
}
if (!preg_match("/^[0-9]{1,5}$/", $book["stock_quantity"])) {
    $errors["stock_quantity"] = "Stock must be a whole number, 0 or more.";
}

$file = $_FILES["cover"] ?? null;
if (empty($errors) && $file !== null && $file["error"] !== UPLOAD_ERR_NO_FILE) {
    if ($file["error"] !== UPLOAD_ERR_OK || $file["size"] > 2 * 1024 * 1024) {
        $errors["cover"] = "Upload failed. Maximum size is 2 MB.";
    } else {
        $type = mime_content_type($file["tmp_name"]);
        if ($type === "image/jpeg") { $extension = ".jpg"; }
        elseif ($type === "image/png") { $extension = ".png"; }
        else { $errors["cover"] = "Only JPG or PNG allowed."; }
        if (empty($errors)) {
            $name = bin2hex(random_bytes(16)) . $extension;
            if (move_uploaded_file($file["tmp_name"], __DIR__ . "/../uploads/" . $name)) {
                $book["cover_image"] = "../uploads/" . $name;
            } else {
                $errors["cover"] = "Could not save the cover.";
            }
        }
    }
}

if (empty($errors)) {
    if (saveBook($id, $book, $_SESSION["userId"])) {
        redirect("../View/manage.php", $id > 0 ? "Book updated." : "Book added.");
    }
    $errors["form"] = "Could not save the book.";
}
if ($id > 0) {
    $book["book_id"] = $id;
    require __DIR__ . "/../View/editbook.php";
} else {
    require __DIR__ . "/../View/manage.php";
}
