<?php
require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/Book.php";
$pageTitle = "Book Details";
$css = "bookdetails.css";
require __DIR__ . "/header.php";
?>
<div class="details-grid">
    <?php foreach (getBooks() as $book) { ?>
        <section class="panel book-detail">
            <?php if ($book["cover"] !== "") { ?><img class="detail-cover" src="<?= e($book["cover"]) ?>" alt="<?= e($book["title"]) ?> book cover"><?php } ?>
            <div>
                <h2><?= e($book["title"]) ?></h2>
                <p><strong>Author:</strong> <?= e($book["author"]) ?></p>
                <p><strong>Category:</strong> <?= e($book["category"]) ?></p>
                <p><strong>Price:</strong> <?= e($book["price"]) ?> BDT</p>
                <p><strong>Stock:</strong> <?= e($book["stock"]) ?></p>
                <p class="status <?= $book["stock"] > 0 ? "available" : "out-of-stock" ?>"><?= $book["stock"] > 0 ? "Available" : "Out of Stock" ?></p>
            </div>
        </section>
    <?php } ?>
</div>
<p><a class="button-link" href="books.php">Back to Catalog</a></p>
<?php require __DIR__ . "/footer.php"; ?>
