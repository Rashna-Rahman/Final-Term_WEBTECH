<!DOCTYPE html>
<html>
<head>
    <title>FoodieRest | All Orders</title>
    <link rel="stylesheet" href="admin-orders.css">
</head>
<body>

    <div class="admin-layout">

        <?php require "views/sidebar.php"; ?>

        <!-- Main Content -->
        <div class="admin-main">

            <div class="topbar">
                <div>
                    <h1>All Customer Orders</h1>
                    <p>Admin marks an order Delivered after the kitchen marks it Ready</p>
                </div>

                <?php require "views/user-box.php"; ?>
            </div>

            <?php require "views/message.php"; ?>

            <!-- Order Heading and Filter (JavaScript filters the rows below) -->
            <div class="table-tools">
                <h2 id="orderCount">Orders (<?php echo count($orders); ?>)</h2>

                <select id="statusFilter" onchange="filterOrders()">
                    <option value="All">All status</option>
                    <option value="Pending">Pending</option>
                    <option value="Preparing">Preparing</option>
                    <option value="Ready">Ready</option>
                    <option value="Delivered">Delivered</option>
                </select>
            </div>

            <!-- Orders Table -->
            <div class="table-wrap">

                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Date & Time</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (count($orders) == 0) { ?>
                            <tr><td colspan="7" class="empty-text">No orders found.</td></tr>
                        <?php } ?>

                        <?php foreach ($orders as $order) { ?>
                            <tr class="order-row" data-status="<?php echo htmlspecialchars($order["status"]); ?>">
                                <td>#<?php echo $order["id"]; ?></td>
                                <td><?php echo htmlspecialchars($order["full_name"] ?? "Deleted customer"); ?></td>
                                <td>
                                    <?php echo date("j M Y", strtotime($order["order_date"])); ?>
                                    <span class="order-time"><?php echo date("g:i A", strtotime($order["order_time"])); ?></span>
                                </td>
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
                                <td>
                                    <?php if ($order["status"] == "Ready") { ?>
                                        <form method="post" action="admin-orders.php">
                                            <input type="hidden" name="deliver_id" value="<?php echo $order["id"]; ?>">
                                            <button type="submit" class="btn btn-green btn-small">Mark Delivered</button>
                                        </form>
                                    <?php } elseif ($order["status"] == "Delivered") { ?>
                                        <span class="muted-text">Completed</span>
                                    <?php } else { ?>
                                        <span class="muted-text">Waiting for kitchen</span>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>

            </div>

        </div>

    </div>

    <script src="admin.js"></script>

</body>
</html>
