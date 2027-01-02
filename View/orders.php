<?php
require_once __DIR__ . "/../auth.php";
requireLogin();

require_once __DIR__ . "/../Model/Orders.php";

$orders = getOrders();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <meta name="csrf-token" content="<?= e(csrfToken()) ?>">
    <title>Manage Orders - BookNest</title>
<link rel="stylesheet" href="../assets/orders.css">

    <script src="../assets/orders.js" defer></script>
</head>

<body>

   <header>

    <div id="logo">
        <a href="homepage.html">BookNest</a>
    </div>

    <nav>
        <ul>
            <li><a href="admin.html">Dashboard</a></li>
            <li><a href="users.html">Customers</a></li>
            <li><a href="orders.html">Orders</a></li>
            <li><a href="homepage.html">Visit Shop</a></li>
        </ul>
    </nav>

</header>

    
    <main>

        <h1>Manage Orders</h1>
        
        <section id="summary">

            <h2>Order Summary</h2>

            <div class="cards">

                <div class="card">
                    <h3>Total Orders</h3>
                    <input type="text" id="total" value="0" readonly>
                </div>

                <div class="card">
                    <h3>Pending</h3>
                    <input type="text" id="pend" value="0" readonly>
                </div>

                <div class="card">
                    <h3>Confirmed</h3>
                    <input type="text" id="con" value="0" readonly>
                </div>

                <div class="card">
                    <h3>Shipped</h3>
                    <input type="text" id="shipped" value="0" readonly>
                </div>

                <div class="card">
                    <h3>Delivered</h3>
                    <input type="text" id="del" value="0" readonly>
                </div>

            </div>

        </section>


        <hr>


        <section id="list">

            <h2>Customer Orders</h2>


            
            <div id="searchBox">

                <input type="text"
                       id="searchInput"
                       placeholder="Search Order ID or Customer Name">

                <button type="button" id="searchBtn">
                    Search
                </button>

                <button type="button" id="resetBtn">
                    Reset
                </button>

            </div>

            <p id="searchMessage"></p>


            
            <div id="table">

                <table>

                    <thead>

                        <tr>
                            <th>Order ID</th>
                            <th>Customer Name</th>
                            <th>Order Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Update Status</th>
                        </tr>

                    </thead>

                    <tbody>
    <?php while ($row = $orders->fetch_assoc()) { ?>
        <tr>
            <td><?= e($row["order_id"]) ?></td>

            <td><?= e($row["customer_name"]) ?></td>

            <td>
                <?= date("d M Y", strtotime($row["order_date"])) ?>
            </td>

            <td>৳<?= e(number_format((float)$row["amount"], 2)) ?></td>

            <td id="orderStatus<?= e($row["order_id"]) ?>">
                <?= e($row["status"]) ?>
            </td>

            <td>
                <select
                    id="status<?= e($row["order_id"]) ?>"
                    data-order-id="<?= e($row["order_id"]) ?>"
                >
                    <option value="Pending" <?= $row["status"] === "Pending" ? "selected" : "" ?>>Pending</option>

                    <option value="Confirmed" <?= $row["status"] === "Confirmed" ? "selected" : "" ?>>Confirmed</option>

                    <option value="Shipped" <?= $row["status"] === "Shipped" ? "selected" : "" ?>>Shipped</option>

                    <option value="Delivered" <?= $row["status"] === "Delivered" ? "selected" : "" ?>>Delivered</option>
                </select>
            </td>
        </tr>
    <?php } ?>
</tbody>


                   

                </table>

            </div>

        </section>


       
        <div id="back">

            <a href="admin.html">Back to Dashboard</a>

        </div>

    </main>


    
    <footer>

        <p>&copy; 2026 BookNest. All rights reserved.</p>

    </footer>

</body>

</html>

