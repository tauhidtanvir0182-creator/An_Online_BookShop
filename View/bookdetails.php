<?php
require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/Book.php";
$book = getBook((int) textInput($_GET, "id"));
if (!$book) { redirect("../View/books.php", "Book not found.", "error-message"); }
$pageTitle = "Book Details";
$css = "bookdetails.css";
require __DIR__ . "/header.php";
?>
<section class="panel book-detail">
<?php if ($book["cover_image"] !== "") { ?><img class="detail-cover" src="<?= e($book["cover_image"]) ?>" alt="<?= e($book["title"]) ?> book cover"><?php } else { ?><div class="detail-cover no-cover">Book Cover</div><?php } ?>
<div>
<h2><?= e($book["title"]) ?></h2>
<p><strong>Author:</strong> <?= e($book["author"]) ?></p>
<p><strong>Category:</strong> <?= e($book["category"]) ?></p>
<p><strong>Price:</strong> <?= e($book["price"]) ?> BDT</p>
<p><strong>Stock:</strong> <?= e($book["stock_quantity"]) ?></p>
<p><?= e($book["description"]) ?></p>
<p class="status <?= $book["stock_quantity"] > 0 ? "available" : "out-of-stock" ?>"><?= $book["stock_quantity"] > 0 ? "Available" : "Out of Stock" ?></p>
</div>
</section>
<p><a class="button-link" href="../View/books.php">Back to Catalog</a></p>
<?php require __DIR__ . "/footer.php"; ?>
