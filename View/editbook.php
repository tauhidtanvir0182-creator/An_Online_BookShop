<?php
require_once __DIR__ . "/../auth.php";
requireAdmin();
require_once __DIR__ . "/../Model/Book.php";
if (!isset($book)) {
    $book = getBook((int) textInput($_GET, "id"));
    if (!$book) { redirect("../View/manage.php", "Book not found.", "error-message"); }
}
$pageTitle = "Edit Book";
$css = "manage.css";
require __DIR__ . "/header.php";
?>
<section class="panel">
<?php require __DIR__ . "/bookform.php"; ?>
<a href="../View/manage.php">Cancel</a>
</section>
<?php require __DIR__ . "/footer.php"; ?>
