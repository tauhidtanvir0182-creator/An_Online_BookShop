<?php
require_once __DIR__ . "/../auth.php";
requireAdmin();
postOnly();
require_once __DIR__ . "/../Model/Book.php";

$book = getBook((int) textInput($_POST, "book"));
$stock = filter_var(textInput($_POST, "quantity"), FILTER_VALIDATE_INT);
$newPrice = textInput($_POST, "editprice");

if (!$book) {
    redirect("../View/manage.php", "Please select a book.", "error-message");
}
if ($newPrice === "") {
    $price = $book["price"];
} else {
    $price = filter_var($newPrice, FILTER_VALIDATE_INT);
}

if ($stock === false || $stock < 0 || $stock > 100000 || $price === false || $price <= 0 || $price > 1000000) {
    redirect("../View/manage.php", "Enter a valid quantity and price.", "error-message");
}
updateBook($book["id"], $price, $stock);
redirect("../View/manage.php", "Book updated.");
