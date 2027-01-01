<?php
require_once __DIR__ . "/../auth.php";
requireAdmin();
postOnly();
require_once __DIR__ . "/../Model/Book.php";
if (deleteBook((int) textInput($_POST, "id"))) {
    redirect("../View/manage.php", "Book deleted.");
}
redirect("../View/manage.php", "Delete failed.", "error-message");
