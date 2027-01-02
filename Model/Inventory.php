<?php
require_once __DIR__ . "/Database.php";

function getBooks()
{
    global $conn;

    $result = $conn->query(
        "SELECT * FROM books ORDER BY id"
    );

    if (!$result) {
        http_response_code(500);
        die("Database operation failed.");
    }

    return $result;
}

function searchBooks($search)
{
    global $conn;

    $search = "%" . $search . "%";

    $stmt = $conn->prepare(
        "SELECT * FROM books
         WHERE book_id LIKE ?
         OR book_name LIKE ?
         OR category LIKE ?
         ORDER BY id"
    );

    if (!$stmt) {
        http_response_code(500);
        die("Database operation failed.");
    }

    $stmt->bind_param("sss", $search, $search, $search);

    if (!$stmt->execute()) {
        http_response_code(500);
        die("Database operation failed.");
    }

    $result = $stmt->get_result();

    if (!$result) {
        http_response_code(500);
        die("Database operation failed.");
    }

    $stmt->close();

    return $result;
}

function updateBookStock($bookId, $availableStock)
{
    global $conn;

    $stmt = $conn->prepare(
        "SELECT total_stock FROM books WHERE book_id = ?"
    );

    if (!$stmt) {
        return false;
    }

    $stmt->bind_param("s", $bookId);
    $stmt->execute();

    $result = $stmt->get_result();
    $book = $result->fetch_assoc();

    $stmt->close();

    if (!$book || $availableStock < 0 ||
        $availableStock > (int) $book["total_stock"]) {
        return false;
    }

    $stmt = $conn->prepare(
        "UPDATE books SET available_stock = ? WHERE book_id = ?"
    );

    if (!$stmt) {
        return false;
    }

    $stmt->bind_param("is", $availableStock, $bookId);

    $success = $stmt->execute();

    $stmt->close();

    return $success;
}
?>