<!DOCTYPE html>
<html>
<head>
    <title>FoodieRest | Manage Menu</title>
    <link rel="stylesheet" href="admin-menu.css">
</head>
<body>

    <div class="admin-layout">

        <?php require "views/sidebar.php"; ?>

        <!-- Main Content -->
        <div class="admin-main">

            <div class="topbar">
                <div>
                    <h1>Manage Food Menu</h1>
                    <p>Add, edit or delete food items and prices</p>
                </div>

                <a href="admin-add-food.php" class="btn btn-primary">
                    + Add New Item
                </a>
            </div>

            <?php require "views/message.php"; ?>

            <!-- Search and Category (JavaScript filters the rows below) -->
            <div class="table-tools">
                <h2 id="foodCount">All Food Items (<?php echo count($foods); ?>)</h2>

                <div class="tool-form">
                    <input type="search" id="searchFood" placeholder="Search food..." onkeyup="filterMenu()">

                    <select id="category" onchange="filterMenu()">
                        <option value="All">All categories</option>
                        <option value="Burger">Burger</option>
                        <option value="Pizza">Pizza</option>
                        <option value="Rice">Rice</option>
                        <option value="Chicken">Chicken</option>
                        <option value="Snacks">Snacks</option>
                        <option value="Drinks">Drinks</option>
                        <option value="Desserts">Desserts</option>
                    </select>
                </div>
            </div>

            <!-- Food Table -->
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Image</th>
                            <th>Food Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Available</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody id="menuRows">
                        <?php if (count($foods) == 0) { ?>
                            <tr><td colspan="7" class="empty-text">No food found.</td></tr>
                        <?php } ?>

                        <?php $number = 1; ?>
                        <?php foreach ($foods as $food) { ?>
                            <tr class="food-row"
                                data-name="<?php echo htmlspecialchars(strtolower($food["food_name"])); ?>"
                                data-category="<?php echo htmlspecialchars($food["category"]); ?>">

                                <td><?php echo $number++; ?></td>
                                <td>
                                    <img src="images/<?php echo htmlspecialchars($food["image"]); ?>"
                                         alt="<?php echo htmlspecialchars($food["food_name"]); ?>" class="thumb">
                                </td>
                                <td><?php echo htmlspecialchars($food["food_name"]); ?></td>
                                <td><?php echo htmlspecialchars($food["category"]); ?></td>
                                <td>Tk <?php echo $food["price"]; ?></td>
                                <td>
                                    <?php if ($food["available"] == 1) { ?>
                                        <span class="badge badge-yes">Yes</span>
                                    <?php } else { ?>
                                        <span class="badge badge-no">No</span>
                                    <?php } ?>
                                </td>
                                <td>
                                    <div class="action-btns">
                                        <a href="admin-edit-food.php?id=<?php echo $food["id"]; ?>"
                                           class="btn btn-blue btn-small">Edit</a>

                                        <form method="post" action="admin-menu.php" style="display:inline;"
                                              onsubmit="return confirmDelete('food item')">
                                            <input type="hidden" name="delete_id" value="<?php echo $food["id"]; ?>">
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
