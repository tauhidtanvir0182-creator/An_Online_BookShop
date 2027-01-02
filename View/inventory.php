<?php
require_once __DIR__ . "/../auth.php";

requireLogin();

require_once __DIR__ . "/../Model/Inventory.php";

$books = getBooks();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <meta name="csrf-token" content="<?= e(csrfToken()) ?>">
    <title>BookNest | Review Inventory</title>

   <link rel="stylesheet" href="../assets/inventory.css">
    <script src="../assets/inventory.js" defer></script>
</head>

<body>

    <header>
        <h1>BookNest Admin</h1>
    </header>

    <main>
        <section id="welcome">
            <h2>Review Inventory</h2>
            <p>Check book availability and stock levels.</p>
        </section>

        <hr>
        <section id="summary">

            <div class="sum">
                <h3>Total Books</h3>
                <input type="number" id="total" value="0" readonly>
            </div>

            <div class="sum">
                <h3>In Stock</h3>
                <input type="number" id="instock" value="0" readonly>
            </div>

            <div class="sum">
                <h3>Low Stock</h3>
                <input type="number" id="low" value="0" readonly>
            </div>

            <div class="sum">
                <h3>Out of Stock</h3>
                <input type="number" id="out" value="0" readonly>
            </div>

        </section>

        <hr>
        <section id="inventory">

            <h2>Book Inventory</h2>

            <div id="searchBox">

                <input type="text" id="searchInput"
                placeholder="Search ID, Book Name or Category">

                <button type="button" id="searchBtn">Search</button>

                <button type="button" id="resetBtn">Reset</button>

            </div>

            <p id="searchMessage"></p>

            <hr>
            <div id="table">

                <table>

                    <thead>
                        <tr>
                            <th>Book ID</th>
                            <th>Book Name</th>
                            <th>Category</th>
                            <th>Total Stock</th>
                            <th>Available Stock</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                   <tbody>

    <?php while ($book = $books->fetch_assoc()): ?>

        <tr>
            <td><?= e($book["book_id"]) ?></td>
            <td><?= e($book["book_name"]) ?></td>
            <td><?= e($book["category"]) ?></td>
            <td><?= e($book["total_stock"]) ?></td>
            <td class="available"><?= e($book["available_stock"]) ?></td>
            <td class="stockStatus"></td>
            <td>
                <button type="button" class="editBtn">Edit Stock</button>
            </td>
        </tr>

    <?php endwhile; ?>

</tbody>

                </table>

            </div>

        </section>

        <section id="back">
            <a href="admin.html">Back to Dashboard</a>
        </section>

    </main>

    <hr>

    <footer>
        <p>&copy; 2026 BookNest Admin Panel. All rights reserved.</p>
    </footer>

</body>
</html>

