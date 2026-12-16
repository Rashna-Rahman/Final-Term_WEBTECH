<!DOCTYPE html>
<html>
<head>
    <title>FoodieRest | Admin Dashboard</title>
    <link rel="stylesheet" href="admin-dashboard.css">
</head>
<body>

    <div class="admin-layout">

        <?php require "views/sidebar.php"; ?>

        <!-- Main Content -->
        <div class="admin-main">

            <div class="topbar">
                <div>
                    <h1>Dashboard</h1>
                    <p>Overview of today, <?php echo $today; ?></p>
                </div>

                <?php require "views/user-box.php"; ?>
            </div>

            <!-- Dashboard Cards -->
            <div class="stats">

                <div class="stat-card stat-orange">
                    <div class="stat-icon">🍽️</div>
                    <div>
                        <h2><?php echo $totalMenu; ?></h2>
                        <p>Total Menu Items</p>
                    </div>
                </div>

                <div class="stat-card stat-blue">
                    <div class="stat-icon">🧾</div>
                    <div>
                        <h2><?php echo $todayOrders; ?></h2>
                        <p>Today's Orders</p>
                    </div>
                </div>

                <div class="stat-card stat-yellow">
                    <div class="stat-icon">⏳</div>
                    <div>
                        <h2><?php echo $pendingOrders; ?></h2>
                        <p>Pending Orders</p>
                    </div>
                </div>

                <div class="stat-card stat-green">
                    <div class="stat-icon">✅</div>
                    <div>
                        <h2><?php echo $deliveredToday; ?></h2>
                        <p>Delivered Today</p>
                    </div>
                </div>

            </div>

            <!-- Recent Orders -->
            <div class="table-tools">
                <h2>Recent Orders</h2>
                <a href="admin-orders.php" class="btn">View All Orders</a>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (count($recentOrders) == 0) { ?>
                            <tr><td colspan="5" class="empty-text">No orders yet.</td></tr>
                        <?php } ?>

                        <?php foreach ($recentOrders as $order) { ?>
                            <tr>
                                <td>#<?php echo $order["id"]; ?></td>
                                <td><?php echo htmlspecialchars($order["full_name"] ?? "Deleted customer"); ?></td>
                                <td>
                                    <?php foreach ($order["items"] as $item) { ?>
                                        <?php echo htmlspecialchars($item["food_name"]); ?> x<?php echo $item["qty"]; ?><br>
                                    <?php } ?>
                                </td>
                                <td>Tk <?php echo $order["total_price"]; ?></td>
                                <td>
                                    <span class="badge badge-<?php echo strtolower($order["status"]); ?>">
                                        <?php echo htmlspecialchars($order["status"]); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

        </div>

    </div>

</body>
</html>
