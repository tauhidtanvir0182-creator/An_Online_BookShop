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
         AND category LIKE ? ORDER BY book_id"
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
    $stmt = $conn->prepare("SELECT * FROM books WHERE book_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $book = $result->fetch_assoc();
    $stmt->close();
    return $book;
}

function titleTaken($title, $id) {
    global $conn;
    $stmt = $conn->prepare("SELECT book_id FROM books WHERE title = ?");
    $stmt->bind_param("s", $title);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $taken = $row && $row["book_id"] != $id;
    $stmt->close();
    return $taken;
}

function saveBook($id, $b, $userId) {
    global $conn;
    if ($id > 0) {
        $stmt = $conn->prepare("UPDATE books SET title = ?, author = ?, category = ?,
            description = ?, price = ?, stock_quantity = ?, cover_image = ? WHERE book_id = ?");
        $last = $id;
    } else {
        $stmt = $conn->prepare("INSERT INTO books (title, author, category, description,
            price, stock_quantity, cover_image, added_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $last = $userId;
    }
    $stmt->bind_param("ssssiisi", $b["title"], $b["author"], $b["category"],
        $b["description"], $b["price"], $b["stock_quantity"], $b["cover_image"], $last);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}

function deleteBook($id) {
    global $conn;
    $stmt = $conn->prepare("DELETE FROM books WHERE book_id = ?");
    $stmt->bind_param("i", $id);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}
