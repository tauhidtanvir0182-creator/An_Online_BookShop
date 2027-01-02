
<?php
require_once __DIR__ . "/../auth.php";

$loginError = $_SESSION["LoginError"] ?? "";
$loginAdminId = $_SESSION["LoginAdminId"] ?? "";

unset($_SESSION["LoginError"]);
unset($_SESSION["LoginAdminId"]);

$isLoggedIn = isset($_SESSION["LoggedInId"]);

if ($isLoggedIn) {
    require_once __DIR__ . "/../Model/Dashboard.php";

    $summary = getDashboardSummary();
    $recentOrders = getRecentOrders();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | BookNest</title>

    <link rel="stylesheet" href="../assets/Admin.css">
    <script src="../assets/Admin.js" defer></script>
</head>

<body>

    <?php if (!$isLoggedIn): ?>

        <!-- Admin Login Section -->

        <div id="login">

            <h1>BookNest</h1>
            <h2>Admin Login</h2>

            <p>Sign in to access the admin dashboard.</p>

            <form action="../Controller/admin-login.php" method="POST">

                <input type="hidden" name="csrf"
                       value="<?= e(csrfToken()) ?>">

                <p id="jsMessage" style="color:red;"></p>

                <label for="admin">Admin ID:</label>

                <input type="text"
                       id="admin"
                       name="admin"
                       placeholder="Enter admin ID"
                       value="<?= e($loginAdminId) ?>">

                <br><br>

                <label for="password">Password:</label>

                <input type="password"
                       id="password"
                       name="password"
                       placeholder="Enter password">

                <br><br>

                <button type="submit" id="loginBtn">
                    Login
                </button>

                <p id="phpMessage" style="color:red;">
                    <?= e($loginError) ?>
                </p>

            </form>

            <p>
                Don't have an admin account?
                <a href="admin-register.php">Register here</a>
            </p>

            <p>
                <a href="homepage.html">Back to BookNest</a>
            </p>

        </div>

    <?php else: ?>

        <!-- Admin Dashboard Section -->

        <div id="adminPanel">

            <header>

                <ul>

                    <li>
                        <a href="Admin.php">Dashboard</a>
                    </li>

                    <li>
                        <a href="users.php">Customers</a>
                    </li>

                    <li>
                        <a href="orders.php">Orders</a>
                    </li>

                    <li>
                        <a href="homepage.html">Visit Shop</a>
                    </li>

                    <li>
                        <form action="../Controller/logout.php" method="POST">

                            <input type="hidden" name="csrf"
                                   value="<?= e(csrfToken()) ?>">

                            <button type="submit">Logout</button>

                        </form>
                    </li>

                </ul>

            </header>

            <hr>

            <main>

                <section id="welcome">

                    <h1>Admin Dashboard</h1>

                    <p>Welcome back, Administrator!</p>

                    <p>
                        Manage your bookstore and keep track of its activities.
                    </p>

                </section>

                <hr>

                <section id="summary">

                    <h2>Shop Overview</h2>

                    <hr>

                    <div id="cards">

                        <div class="card">

                            <h3>Total Books</h3>

                            <input type="number"
                                   id="total1"
                                   min="0"
                                   value="<?= e($summary["totalBooks"]) ?>">

                            <a href="inventory.php">
                                View Inventory
                            </a>

                        </div>

                        <div class="card">

                            <h3>Total Customers</h3>

                            <input type="number"
                                   id="total2"
                                   min="0"
                                   value="<?= e($summary["totalCustomers"]) ?>">

                            <a href="users.php">
                                Manage Customers
                            </a>

                        </div>

                        <div class="card">

                            <h3>Total Orders</h3>

                            <input type="number"
                                   id="total3"
                                   min="0"
                                   value="<?= e($summary["totalOrders"]) ?>">

                            <a href="orders.php">
                                Manage Orders
                            </a>

                        </div>

                        <div class="card">

                            <h3>Total Sales</h3>

                            <input type="number"
                                   id="total4"
                                   min="0"
                                   step="0.01"
                                   value="<?= e(number_format((float) $summary["totalSales"], 2, ".", "")) ?>">

                        </div>

                    </div>

                </section>

                <section id="recent">

                    <hr>

                    <h2>Recent Orders</h2>

                    <hr>

                    <table border="1" cellpadding="10">

                        <thead>

                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php if ($recentOrders && $recentOrders->num_rows > 0): ?>

                                <?php while ($order = $recentOrders->fetch_assoc()): ?>

                                    <tr>

                                        <td>
                                            #<?= e($order["order_id"]) ?>
                                        </td>

                                        <td>
                                            <?= e($order["customer_name"]) ?>
                                        </td>

                                        <td>
                                            ৳<?= e(number_format((float) $order["amount"], 2)) ?>
                                        </td>

                                        <td>
                                            <?= e($order["status"]) ?>
                                        </td>

                                    </tr>

                                <?php endwhile; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="4">No orders found.</td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                    <p id="all">
                        <a href="orders.php">View All Orders</a>
                    </p>

                </section>

                <section id="action">

                    <h2>Quick Actions</h2>

                    <a href="users.php">Manage Customers</a>

                    <a href="orders.php">Manage Orders</a>

                    <a href="inventory.php">Review Inventory</a>

                </section>

            </main>

            <hr>

            <footer>

                <p>
                    &copy; 2026 BookNest Admin Panel. All rights reserved.
                </p>

            </footer>

        </div>

    <?php endif; ?>

</body>

</html>




