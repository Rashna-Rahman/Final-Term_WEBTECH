<!DOCTYPE html>
<html>
<head>
    <title>FoodieRest | Edit Customer</title>
    <link rel="stylesheet" href="admin-edit-customer.css">
</head>
<body>

    <div class="admin-layout">

        <?php require "views/sidebar.php"; ?>

        <!-- Main Content -->
        <div class="admin-main">

            <div class="topbar">
                <div>
                    <h1>Edit Customer</h1>
                    <p>Change the details of <?php echo htmlspecialchars($customer["full_name"]); ?></p>
                </div>

                <?php require "views/user-box.php"; ?>
            </div>

            <!-- Edit Form -->
            <div class="form-box">

                <form method="post" action="admin-edit-customer.php?id=<?php echo $id; ?>" onsubmit="return validateCustomerForm()">

                    <?php require "views/message.php"; ?>

                    <fieldset>
                        <legend>Customer Details</legend>

                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" id="fullName" name="full_name" placeholder="Enter full name"
                                   value="<?php echo htmlspecialchars($fullName); ?>">
                        </div>

                        <div class="form-row">

                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" id="email" value="<?php echo htmlspecialchars($email); ?>" readonly>
                                <p class="hint">Email cannot be changed.</p>
                            </div>

                            <div class="form-group">
                                <label>Phone Number</label>
                                <input type="tel" id="phone" name="phone" placeholder="01XXXXXXXXX"
                                       value="<?php echo htmlspecialchars($phone); ?>">
                            </div>

                        </div>

                        <div class="form-group">
                            <label>Address</label>
                            <textarea id="address" name="address" rows="3" placeholder="Enter address"><?php echo htmlspecialchars($address); ?></textarea>
                        </div>

                    </fieldset>

                    <div class="form-buttons">
                        <input type="submit" value="Update Customer" class="btn">
                        <a href="admin-customers.php" class="cancel">Cancel</a>
                    </div>

                </form>

            </div>

        </div>

    </div>

    <script src="admin.js"></script>

</body>
</html>
