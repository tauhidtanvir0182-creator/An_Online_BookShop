<?php
require_once __DIR__ . "/../auth.php";
requireAdmin();
require_once __DIR__ . "/../Model/Book.php";
$pageTitle = "Book Management";
$css = "manage.css";
$books = getBooks();
require __DIR__ . "/header.php";
?>
<section class="panel">
    <h2 id="addheading">Add New Book</h2>
    <form id="addform" action="../Controller/addBook.php" method="post" enctype="multipart/form-data" novalidate>
        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
        <div class="form-grid">
            <div class="form-group"><label for="title">Book Title</label>
                <input type="text" id="title" name="title" placeholder="Enter book title">
                <p id="titleError" class="error-message"></p></div>
            <div class="form-group"><label for="author">Author</label>
                <input type="text" id="author" name="author" placeholder="Enter author name">
                <p id="authorError" class="error-message"></p></div>
            <div class="form-group"><label for="category">Category</label>
                <select id="category" name="category">
                    <option value="">Select a category</option>
                    <?php foreach ($categories as $category) { ?>
                        <option value="<?= e($category) ?>"><?= e($category) ?></option>
                    <?php } ?>
                </select>
                <p id="categoryError" class="error-message"></p></div>
            <div class="form-group"><label for="price">Price (BDT)</label>
                <input type="number" id="price" name="price" placeholder="Example: 500">
                <p id="priceError" class="error-message"></p></div>
            <div class="form-group"><label for="stock">Stock Quantity</label>
                <input type="number" id="stock" name="stock" placeholder="Example: 10">
                <p id="stockError" class="error-message"></p></div>
            <div class="form-group"><label for="cover">Cover (optional JPG/PNG, max 2 MB)</label>
                <input type="file" id="cover" name="cover" accept="image/jpeg,image/png"></div>
        </div>
        <div class="form-actions">
            <button type="submit">Add Book</button>
            <button type="reset" class="secondary-button">Clear Form</button>
        </div>
    </form>
</section>
<section class="panel">
    <h2 id="editheading">Update Existing Book</h2>
    <form id="editform" action="../Controller/updateBook.php" method="post" novalidate>
        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
        <div class="form-grid">
            <div class="form-group"><label for="book">Select Book</label>
                <select id="book" name="book">
                    <option value="">Choose a book</option>
                    <?php foreach ($books as $book) { ?>
                        <option value="<?= e($book["id"]) ?>"><?= e($book["title"]) ?></option>
                    <?php } ?>
                </select>
                <p id="bookError" class="error-message"></p></div>
            <div class="form-group"><label for="quantity">Remaining Quantity</label>
                <input type="number" id="quantity" name="quantity" placeholder="Enter new stock quantity">
                <p id="quantityError" class="error-message"></p></div>
            <div class="form-group"><label for="editprice">New Price (BDT)</label>
                <input type="number" id="editprice" name="editprice" placeholder="Leave blank to keep current price">
                <p id="editpriceError" class="error-message"></p></div>
        </div>
        <div class="form-actions">
            <button type="submit">Update Book</button>
            <button type="reset" class="secondary-button">Clear Form</button>
        </div>
    </form>
</section>
<section class="panel">
    <h2>Delete Book</h2>
    <?php foreach ($books as $book) { ?>
        <form action="../Controller/deleteBook.php" method="post" onsubmit="return confirm('Delete this book?')">
            <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="id" value="<?= e($book["id"]) ?>">
            <p><?= e($book["title"]) ?> <button type="submit">Delete</button></p>
        </form>
    <?php } ?>
</section>
<?php require __DIR__ . "/footer.php"; ?>
