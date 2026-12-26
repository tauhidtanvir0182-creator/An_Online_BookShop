<?php
require_once __DIR__ . "/Database.php";

$categories = ["Fiction", "Comics", "Fantasy", "Comedy"];

function getBooks($search = "", $category = "") {
    global $conn;
    $pattern = "%" . $search . "%";
    if ($category === "") {
        $category = "%";
    }
    $stmt = $conn->prepare(
        "SELECT * FROM books WHERE (title LIKE ? OR author LIKE ?)
         AND category LIKE ? ORDER BY id"
    );
    $stmt->bind_param("sss", $pattern, $pattern, $category);
    $stmt->execute();
    $result = $stmt->get_result();
    $books = [];
    while ($row = $result->fetch_assoc()) {
        $books[] = $row;
    }
    $stmt->close();
    return $books;
}

function getBook($id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM books WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $book = $result->fetch_assoc();
    $stmt->close();
    return $book;
}

function titleExists($title) {
    global $conn;
    $stmt = $conn->prepare("SELECT id FROM books WHERE title = ?");
    $stmt->bind_param("s", $title);
    $stmt->execute();
    $result = $stmt->get_result();
    $exists = $result->num_rows > 0;
    $stmt->close();
    return $exists;
}

function addBook($title, $author, $category, $price, $stock, $cover, $userId) {
    global $conn;
    $stmt = $conn->prepare(
        "INSERT INTO books (title, author, category, price, stock, cover, added_by)
         VALUES (?, ?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("sssiisi", $title, $author, $category, $price, $stock, $cover, $userId);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}

function updateBook($id, $price, $stock) {
    global $conn;
    $stmt = $conn->prepare("UPDATE books SET price = ?, stock = ? WHERE id = ?");
    $stmt->bind_param("iii", $price, $stock, $id);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}

function deleteBook($id) {
    global $conn;
    $stmt = $conn->prepare("DELETE FROM books WHERE id = ?");
    $stmt->bind_param("i", $id);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}
