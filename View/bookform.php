<p class="error-message"><?= e($errors["form"] ?? "") ?></p>
<form action="../Controller/saveBook.php" method="post" enctype="multipart/form-data" onsubmit="return checkBook()" novalidate>
<input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
<input type="hidden" name="book_id" value="<?= e($book["book_id"] ?? "") ?>">
<div class="form-grid">
<div class="form-group"><label for="title">Book Title</label>
<input type="text" id="title" name="title" value="<?= e($book["title"] ?? "") ?>">
<p id="titleError" class="error-message"><?= e($errors["title"] ?? "") ?></p></div>
<div class="form-group"><label for="author">Author</label>
<input type="text" id="author" name="author" value="<?= e($book["author"] ?? "") ?>">
<p id="authorError" class="error-message"><?= e($errors["author"] ?? "") ?></p></div>
<div class="form-group"><label for="ISBN">ISBN (optional)</label>
<input type="text" id="ISBN" name="ISBN" value="<?= e($book["ISBN"] ?? "") ?>">
<p id="ISBNError" class="error-message"><?= e($errors["ISBN"] ?? "") ?></p></div>
<div class="form-group"><label for="category">Category</label>
<select id="category" name="category">
<option value="">Select a category</option>
<?php foreach ($categories as $category) { ?>
<option value="<?= e($category) ?>" <?php if (($book["category"] ?? "") === $category) echo "selected"; ?>><?= e($category) ?></option>
<?php } ?>
</select>
<p id="categoryError" class="error-message"><?= e($errors["category"] ?? "") ?></p></div>
<div class="form-group"><label for="price">Price (BDT)</label>
<input type="number" id="price" name="price" value="<?= e($book["price"] ?? "") ?>">
<p id="priceError" class="error-message"><?= e($errors["price"] ?? "") ?></p></div>
<div class="form-group"><label for="stock_quantity">Stock Quantity</label>
<input type="number" id="stock_quantity" name="stock_quantity" value="<?= e($book["stock_quantity"] ?? "") ?>">
<p id="stock_quantityError" class="error-message"><?= e($errors["stock_quantity"] ?? "") ?></p></div>
<div class="form-group"><label for="description">Description</label>
<textarea id="description" name="description"><?= e($book["description"] ?? "") ?></textarea>
<p class="error-message"><?= e($errors["description"] ?? "") ?></p></div>
<div class="form-group"><label for="cover">Cover (optional JPG/PNG, max 2 MB)</label>
<input type="file" id="cover" name="cover" accept="image/jpeg,image/png">
<p class="error-message"><?= e($errors["cover"] ?? "") ?></p></div>
</div>
<button type="submit">Save Book</button>
</form>
