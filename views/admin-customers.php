<!DOCTYPE html>
<html>
<head>
    <title>FoodieRest | Customers</title>
    <link rel="stylesheet" href="admin-customers.css">
</head>
<body>

    <div class="admin-layout">

        <?php require "views/sidebar.php"; ?>

        <!-- Main Content -->
        <div class="admin-main">

            <div class="topbar">
                <div>
                    <h1>Manage Customers</h1>
                    <p>View, edit or delete customer accounts</p>
                </div>

                <?php require "views/user-box.php"; ?>
            </div>

            <?php require "views/message.php"; ?>

            <!-- Customer Table -->
            <div class="table-wrap">

                <table>
                    <caption>Registered Customers (<?php echo count($customers); ?>)</caption>

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>Total Orders</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (count($customers) == 0) { ?>
                            <tr><td colspan="7" class="empty-text">No customers yet.</td></tr>
                        <?php } ?>

                        <?php $number = 1; ?>
                        <?php foreach ($customers as $customer) { ?>
                            <tr>
                                <td><?php echo $number++; ?></td>
                                <td><?php echo htmlspecialchars($customer["full_name"]); ?></td>
                                <td><?php echo htmlspecialchars($customer["email"]); ?></td>
                                <td><?php echo htmlspecialchars($customer["phone"]); ?></td>
                                <td><?php echo htmlspecialchars($customer["address"]); ?></td>
                                <td><?php echo $customer["total_orders"]; ?></td>
                                <td>
                                    <div class="action-btns">
                                        <a href="admin-edit-customer.php?id=<?php echo $customer["id"]; ?>"
                                           class="btn btn-blue btn-small">Edit</a>

                                        <form method="post" action="admin-customers.php" style="display:inline;"
                                              onsubmit="return confirmDelete('customer account')">
                                            <input type="hidden" name="delete_id" value="<?php echo $customer["id"]; ?>">
                                            <button type="submit" class="btn btn-red btn-small">Delete</button>
                                        </form>
                                    </div>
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
