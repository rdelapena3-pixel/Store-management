<?php
include 'includes/db.php';
include 'includes/navbar.php';

/* TOTAL COUNTS */

$totalCustomers = $pdo->query("
    SELECT COUNT(*) 
    FROM customers
")->fetchColumn();

$totalProducts = $pdo->query("
    SELECT COUNT(*) 
    FROM products
")->fetchColumn();

$totalOrders = $pdo->query("
    SELECT COUNT(*) 
    FROM orders
")->fetchColumn();

$totalCategories = $pdo->query("
    SELECT COUNT(*) 
    FROM categories
")->fetchColumn();

?>

<!-- TOPBAR -->

<div class="topbar">

    <div>

        <h3>
            Dashboard
        </h3>

        <p>
            Welcome to Store Management System
        </p>

    </div>

    <div>

        <span class="text-secondary">
            <?= date("F d, Y"); ?>
        </span>

    </div>

</div>

<!-- CARDS -->

<div class="row g-4 mb-4">

    <!-- CUSTOMERS -->

    <div class="col-md-3">

        <a href="customers/index.php"
           style="text-decoration:none; color:inherit;">

            <div class="dashboard-card">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h5>
                            Total Customers
                        </h5>

                        <h2>
                            <?= $totalCustomers; ?>
                        </h2>

                    </div>

                    <div class="dashboard-icon">
                        👥
                    </div>

                </div>

            </div>

        </a>

    </div>

    <!-- PRODUCTS -->

    <div class="col-md-3">

        <a href="products/index.php"
           style="text-decoration:none; color:inherit;">

            <div class="dashboard-card">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h5>
                            Total Products
                        </h5>

                        <h2>
                            <?= $totalProducts; ?>
                        </h2>

                    </div>

                    <div class="dashboard-icon">
                        🛒
                    </div>

                </div>

            </div>

        </a>

    </div>

    <!-- ORDERS -->

    <div class="col-md-3">

        <a href="orders/index.php"
           style="text-decoration:none; color:inherit;">

            <div class="dashboard-card">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h5>
                            Total Orders
                        </h5>

                        <h2>
                            <?= $totalOrders; ?>
                        </h2>

                    </div>

                    <div class="dashboard-icon">
                        📦
                    </div>

                </div>

            </div>

        </a>

    </div>

    <!-- CATEGORIES -->

    <div class="col-md-3">

        <a href="categories/index.php"
           style="text-decoration:none; color:inherit;">

            <div class="dashboard-card">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h5>
                            Total Categories
                        </h5>

                        <h2>
                            <?= $totalCategories; ?>
                        </h2>

                    </div>

                    <div class="dashboard-icon">
                        📂
                    </div>

                </div>

            </div>

        </a>

    </div>

</div>

<!-- TABLE -->

<div class="table-container">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h4 style="color:#3b5d87;">
            Recent Products
        </h4>

        <a href="products/index.php"
           class="btn btn-blue">

           View Products

        </a>

    </div>

    <table class="table align-middle">

        <thead>

            <tr>

                <th>ID</th>
                <th>Product Name</th>
                <th>Unit</th>
                <th>Price</th>

            </tr>

        </thead>

        <tbody>

        <?php

        $products = $pdo->query("
            SELECT * 
            FROM products
            ORDER BY ProductID DESC
            LIMIT 5
        ");

        foreach($products as $row):

        ?>

            <tr>

                <td>
                    <?= $row['ProductID']; ?>
                </td>

                <td>
                    <?= $row['ProductName']; ?>
                </td>

                <td>
                    <?= $row['Unit']; ?>
                </td>

                <td>
                    ₱<?= number_format($row['Price'],2); ?>
                </td>

            </tr>

        <?php endforeach; ?>

        </tbody>

    </table>

</div>

<!-- RECENT ORDERS -->

<div class="table-container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h4 style="color:#3b5d87;">
            Recent Orders
        </h4>

        <a href="orders/index.php"
           class="btn btn-blue">

           View Orders

        </a>

    </div>

    <table class="table align-middle">

        <thead>

            <tr>

                <th>Order ID</th>
                <th>Customer</th>
                <th>Order Date</th>

            </tr>

        </thead>

        <tbody>

        <?php

        $recentOrders = $pdo->query("
            SELECT 
                orders.OrderID,
                customers.CustomerName,
                orders.OrderDate
            FROM orders
            INNER JOIN customers
            ON orders.CustomerID = customers.CustomerID
            ORDER BY orders.OrderID DESC
            LIMIT 5
        ");

        foreach($recentOrders as $order):

        ?>

            <tr>

                <td>
                    #<?= $order['OrderID']; ?>
                </td>

                <td>
                    <?= $order['CustomerName']; ?>
                </td>

                <td>
                    <?= $order['OrderDate']; ?>
                </td>

            </tr>

        <?php endforeach; ?>

        </tbody>

    </table>

</div>

<?php include 'includes/footer.php'; ?>