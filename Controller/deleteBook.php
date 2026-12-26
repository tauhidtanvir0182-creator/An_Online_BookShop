<?php
require_once __DIR__ . "/../auth.php";
requireAdmin();
postOnly();
require_once __DIR__ . "/../Model/Book.php";
deleteBook((int) textInput($_POST, "id"));
redirect("../View/manage.php", "Book deleted.");
