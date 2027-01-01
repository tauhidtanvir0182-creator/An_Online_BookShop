<?php
require_once __DIR__ . "/../auth.php";
requireAdmin();
require_once __DIR__ . "/../Model/Book.php";
$pageTitle = "Book Management";
$css = "manage.css";
require __DIR__ . "/header.php";
?>
<section class="panel">
<h2>Add New Book</h2>
<?php require __DIR__ . "/bookform.php"; ?>
</section>
<section class="panel">
    <h2>All Books</h2>
    <?php unset($book); foreach (getBooks() as $book) { ?>
        <form action="../Controller/deleteBook.php" method="post" onsubmit="return confirm('Delete this book?')">
            <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="id" value="<?= e($book["book_id"]) ?>">
            <p><?= e($book["title"]) ?> <a href="../View/editbook.php?id=<?= e($book["book_id"]) ?>">Edit</a> <button type="submit">Delete</button></p>
        </form>
    <?php } ?>
</section>
<?php require __DIR__ . "/footer.php"; ?>
