<!DOCTYPE html>
<html>
<head>
    <title>FoodieRest | Add Food</title>
    <link rel="stylesheet" href="admin-add-food.css">
</head>
<body>

    <div class="admin-layout">

        <?php require "views/sidebar.php"; ?>

        <!-- Main Content -->
        <div class="admin-main">

            <div class="topbar">
                <div>
                    <h1>Add New Food Item</h1>
                    <p>Fill in the details to add a food to the menu</p>
                </div>

                <?php require "views/user-box.php"; ?>
            </div>

            <!-- Food Form -->
            <div class="box form-box">

                <form method="post" action="admin-add-food.php" onsubmit="return validateFoodForm()">

                    <?php require "views/message.php"; ?>

                    <fieldset>
                        <legend>Food Details</legend>

                        <div class="form-group">
                            <label>Food Name</label>
                            <input type="text" id="foodName" name="food_name" placeholder="Enter food name"
                                   value="<?php echo htmlspecialchars($foodName); ?>">
                        </div>

                        <div class="form-row">

                            <div class="form-group">
                                <label>Category</label>
                                <select id="foodCategory" name="category">
                                    <option value="">Select category</option>
                                    <?php foreach ($categories as $c) { ?>
                                        <option value="<?php echo $c; ?>" <?php if ($category == $c) echo "selected"; ?>><?php echo $c; ?></option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Price (Tk)</label>
                                <input type="number" id="price" name="price" placeholder="Enter price"
                                       value="<?php echo htmlspecialchars($price); ?>">
                            </div>

                        </div>

                        <div class="form-group">
                            <label>Description</label>
                            <textarea id="description" name="description" rows="3" placeholder="Enter food description"><?php echo htmlspecialchars($description); ?></textarea>
                        </div>

                    </fieldset>

                    <fieldset>
                        <legend>Image and Availability</legend>

                        <div class="current-image">
                            <img src="images/<?php echo htmlspecialchars($image); ?>" id="imagePreview" alt="Food Image">

                            <div class="form-group">
                                <label>Food Image</label>
                                <select id="foodImage" name="image" onchange="showImagePreview()">
                                    <?php foreach ($images as $file => $label) { ?>
                                        <option value="<?php echo $file; ?>" <?php if ($image == $file) echo "selected"; ?>><?php echo $label; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>

                        <label class="check-label">
                            <input type="checkbox" id="available" name="available" <?php if ($available) echo "checked"; ?>>
                            Available for order
                        </label>

                    </fieldset>

                    <div class="form-buttons">
                        <input type="submit" value="Save Item" class="btn btn-primary">
                        <a href="admin-menu.php" class="btn btn-outline">Cancel</a>
                    </div>

                </form>

            </div>

        </div>

    </div>

    <script src="admin.js"></script>

</body>
</html>
