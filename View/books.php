<?php
require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/Book.php";
$pageTitle = "Book Catalog";
$css = "books.css";
require __DIR__ . "/header.php";
?>
<section class="panel search-panel">
    <h2>Find a Book</h2>
    <form id="searchform" novalidate>
        <div class="search-layout">
            <div class="form-group">
                <label for="searchBook">Book title or author</label>
                <input type="text" id="searchBook" placeholder="Search by title or author">
            </div>
            <div class="form-group">
                <label for="searchCategory">Category</label>
                <select id="searchCategory">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $category) { ?>
                        <option value="<?= e($category) ?>"><?= e($category) ?></option>
                    <?php } ?>
                </select>
            </div>
            <button type="submit">Search Books</button>
            <button type="button" class="secondary-button" id="showAllButton">Show All</button>
        </div>
        <p id="searchMessage" class="message" aria-live="polite"></p>
    </form>
</section>
<section class="panel">
    <h2>Available Books</h2>
    <div class="table-wrap">
        <table id="booktable">
            <thead><tr><th>Cover</th><th>Book Title</th><th>Author</th><th>Category</th><th>Price</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach (getBooks() as $book) { ?>
                <tr>
                    <td><?php if ($book["cover"] !== "") { ?><img class="book-cover" src="<?= e($book["cover"]) ?>" alt="<?= e($book["title"]) ?> book cover"><?php } ?></td>
                    <td><?= e($book["title"]) ?></td>
                    <td><?= e($book["author"]) ?></td>
                    <td><?= e($book["category"]) ?></td>
                    <td><?= e($book["price"]) ?> BDT</td>
                    <td><span class="status <?= $book["stock"] > 0 ? "available" : "out-of-stock" ?>"><?= $book["stock"] > 0 ? "Available" : "Out of Stock" ?></span></td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . "/footer.php"; ?>
