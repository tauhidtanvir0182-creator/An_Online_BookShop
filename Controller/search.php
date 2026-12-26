<?php
require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/Book.php";
header("Content-Type: application/json; charset=UTF-8");

$search = textInput($_GET, "search");
$category = textInput($_GET, "category");
echo json_encode(getBooks($search, $category));
