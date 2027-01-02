
<?php
require_once __DIR__ . "/../auth.php";
requireLogin();

require_once __DIR__ . "/../Model/Customers.php";

$customers = getCustomers();

$customerList = [];

$totalCustomers = 0;
$activeCustomers = 0;
$inactiveCustomers = 0;

while ($row = $customers->fetch_assoc()) {

    $customerList[] = $row;

    $totalCustomers++;

    if ($row["status"] === "Active") {
        $activeCustomers++;
    } elseif ($row["status"] === "Inactive") {
        $inactiveCustomers++;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="<?= e(csrfToken()) ?>">

    <title>Manage Customers | BookNest</title>

    <link rel="stylesheet" href="../assets/users.css">
    <script src="../assets/users.js" defer></script>
</head>

<body>

    <header>
        <div id="logo">
            <a href="admin.php">BookNest</a>
        </div>

        <ul>
            <li><a href="admin.php">Dashboard</a></li>
            <li><a href="users.php">Customers</a></li>
            <li><a href="orders.php">Orders</a></li>
            <li><a href="homepage.html">Visit Shop</a></li>
        </ul>
    </header>

    <hr>

    <main>

        <section id="welcome">
            <h1>Manage Customers</h1>
            <p>View and manage BookNest customer records.</p>
        </section>

        <hr>

        <section id="summary">

            <div class="sum1">
                <h3>Total Customers</h3>
                <input type="number" id="total"
                    value="<?= $totalCustomers ?>" readonly>
            </div>

            <div class="sum1">
                <h3>Active Customers</h3>
                <input type="number" id="actv"
                    value="<?= $activeCustomers ?>" readonly>
            </div>

            <div class="sum1">
                <h3>Inactive Customers</h3>
                <input type="number" id="inactv"
                    value="<?= $inactiveCustomers ?>" readonly>
            </div>

        </section>

        <hr>

        <section id="customer">

            <h2>Customer Records</h2>

            <div id="searchBox">

                <input
                    type="text"
                    id="searchInput"
                    placeholder="Search ID, Name or Email"
                >

                <button type="button" id="searchBtn">Search</button>

                <button type="button" id="resetBtn">Reset</button>

            </div>

            <p id="searchMessage"></p>

            <hr>

            <div id="table">

                <table>

                    <thead>
                        <tr>
                            <th>Customer ID</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody id="customerTableBody">

                        <?php foreach ($customerList as $row) { ?>

                            <tr>

                                <td><?= e($row["customer_id"]) ?></td>

                                <td><?= e($row["customer_name"]) ?></td>

                                <td><?= e($row["email"]) ?></td>

                                <td><?= e($row["phone"]) ?></td>

                                <td>
                                    <select class="status">

                                        <option value="Active"
                                            <?= $row["status"] === "Active" ? "selected" : "" ?>>
                                            Active
                                        </option>

                                        <option value="Inactive"
                                            <?= $row["status"] === "Inactive" ? "selected" : "" ?>>
                                            Inactive
                                        </option>

                                    </select>
                                </td>

                                <td>
                                    <button type="button" class="editBtn">
                                        Edit
                                    </button>

                                    <button type="button" class="deleteBtn">
                                        Delete
                                    </button>
                                </td>

                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        </section>

        <section id="back">
            <a href="admin.php">Back to Dashboard</a>
        </section>

    </main>

    <hr>

    <footer>
        <p>&copy; 2026 BookNest Admin Panel. All rights reserved.</p>
    </footer>

</body>
</html>
